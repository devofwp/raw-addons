#!/usr/bin/env python3
"""
The account-form family's contracts with WordPress, checked statically.

Login, Registration and Password Reset all own markup that WordPress normally
owns. That buys the styling and costs a contract: the same field names, the same
action URLs, and the same extension points — the `login_form_*` filters, the
`register_form` and `lostpassword_form` actions — which is where captcha,
two-factor and anti-spam plugins inject their fields. Drop one and you silently
disable somebody else's plugin, on somebody else's site, with nothing to report
it.

The endpoints have the mirror-image obligation: create, authenticate and reset
through WordPress's own routines, never by hand, or every one of those plugins
is bypassed at the check rather than at the field.

None of that can be seen by looking at the widget. All of it can be greped for.

    python3 features/new-widgets/check-auth-forms.py [--wp <path>]

`dev.sh checks` runs it.
"""
import os
import re
import sys

# .../<plugin>/features/new-widgets/check-auth-forms.py -> .../<plugin>
PLUGIN = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
# Registration and Password Reset moved to the pro plugin; their widget and template live there.
PRO = os.path.join(os.path.dirname(PLUGIN), 'raw-addons-pro')


def find_wp(argv):
    if '--wp' in argv:
        return argv[argv.index('--wp') + 1]
    # .../wp-content/plugins/<plugin>
    wp = os.path.normpath(os.path.join(PLUGIN, '..', '..', '..'))
    return wp


WP = find_wp(sys.argv)

problems = []
passed = 0


def check(ok, msg):
    global passed
    if ok:
        passed += 1
    else:
        problems.append(msg)


def read(path, root=PLUGIN):
    with open(os.path.join(root, path), encoding='utf-8') as fh:
        return fh.read()


def strip_php_comments(src):
    """Comments are documentation, not behaviour.

    A check here once reported an endpoint as calling `wp_check_password()` when
    the phrase only appeared in a docblock explaining why it does not. Anything
    asserting the *absence* of a call has to read code only.
    """
    src = re.sub(r'/\*.*?\*/', '', src, flags=re.S)
    src = re.sub(r'^[ \t]*//.*$', '', src, flags=re.M)
    return src


def field_names(template):
    """Field names reach the markup two ways: written out on an `<input>`, or
    handed to a field helper as `'name' => '...'`. Both are literal strings, but
    only one of them is what a naive grep looks for."""
    names = set(re.findall(r'name="([a-z_0-9-]+)"', template))
    names |= set(re.findall(r"'name'\s*=>\s*'([a-z_0-9]+)'", template))
    return names


# -----------------------------------------------------------------------------
# The three widgets
# -----------------------------------------------------------------------------

FORMS = {
    'login': {
        'template': 'templates/elementor/login-form/default.php',
        'endpoint': 'app/Ajax/LoginAjax.php',
        # wp-login.php's own form emits these; ours must too.
        'fields': ['log', 'pwd', 'rememberme', 'redirect_to'],
        'hooks': ["login_form_top", "login_form_middle", "login_form_bottom"],
        'delegates': ['wp_signon('],
    },
    'registration': {
        'template': 'templates/elementor/registration-form/default.php',
        'root': PRO,
        'endpoint': 'app/Ajax/RegisterAjax.php',
        'fields': ['user_login', 'user_email', 'redirect_to'],
        'hooks': ["register_form", "registration_redirect"],
        'delegates': ['register_new_user('],
    },
    'password reset': {
        'template': 'templates/elementor/password-reset/default.php',
        'root': PRO,
        'endpoint': 'app/Ajax/PasswordResetAjax.php',
        'fields': ['user_login', 'pass1', 'pass2', 'rp_key'],
        'hooks': ["lostpassword_form", "validate_password_reset"],
        'delegates': ['retrieve_password(', 'check_password_reset_key(', 'reset_password('],
    },
}

# Anything on this list means the endpoint stopped delegating and started doing
# WordPress's job itself — which is exactly how a two-factor plugin, a password
# policy or a brute-force blocker gets bypassed without a word.
FORBIDDEN = [
    'wp_insert_user(',
    'wp_create_user(',
    'wp_hash_password(',
    'wp_set_auth_cookie(',
    'wp_check_password(',
]

wp_login = read('wp-login.php', WP)
# Where core's account-form hooks are actually declared. `login_form_top` and
# friends live in wp_login_form(), which is in general-template.php — not in
# wp-login.php, which never calls that function.
core_hook_sources = (
    wp_login
    + read('wp-includes/user.php', WP)
    + read('wp-includes/general-template.php', WP)
)

for label, form in FORMS.items():
    tpl = read(form['template'], form.get('root', PLUGIN))
    raw = read(form['endpoint'])
    code = strip_php_comments(raw)
    names = field_names(tpl)

    for field in form['fields']:
        check(field in names, "%s: field '%s' is not emitted by the template" % (label, field))
        check('name="%s"' % field in wp_login,
              "%s: field '%s' is not one wp-login.php uses — check the contract" % (label, field))

    for hook in form['hooks']:
        check("'%s'" % hook in tpl or "'%s'" % hook in code,
              "%s: the %s extension point is not used" % (label, hook))
        check("'%s'" % hook in core_hook_sources,
              "%s: %s is not a hook the installed WordPress declares" % (label, hook))

    for fn in form['delegates']:
        check(fn in code, "%s: the endpoint does not call %s" % (label, fn))

    for fn in FORBIDDEN:
        # reset_password() is WordPress's own wrapper and is allowed to exist in
        # the reset endpoint; what is banned is doing its job by hand.
        check(fn not in code, "%s: the endpoint calls %s itself instead of delegating" % (label, fn))

    check('check_ajax_referer(' in code, "%s: the endpoint does not check a nonce" % label)
    check(code.index('check_ajax_referer(') < code.index('$_POST'),
          "%s: input is read before the nonce is checked" % label)

    # A password is compared against, or turned into, a hash of exactly the
    # bytes the visitor typed. The one exception is the reset form, which trims
    # a *new* password because wp-login.php does — a policy plugin reading
    # $_POST['pass1'] has to see the value that is about to be stored.
    for line in code.splitlines():
        if re.search(r"\$_POST\[\s*'(pwd|pass1|pass2|user_password)'", line):
            for bad in ('sanitize_text_field', 'esc_', 'wp_kses'):
                check(bad not in line, "%s: a password is passed through %s — %s"
                      % (label, bad, line.strip()[:70]))

# -----------------------------------------------------------------------------
# The reset link this plugin swaps into the email has to be built exactly the
# way WordPress builds the one it is replacing — it is an exact string
# replacement, and a drift makes it silently do nothing.
# -----------------------------------------------------------------------------

auth_fns = read('app/Helper/AuthFns.php')
core_user = read('wp-includes/user.php', WP)
ours = read('app/Helper/PasswordResetFns.php')

retrieve = core_user[core_user.find('function retrieve_password('):]
retrieve = retrieve[:retrieve.find('\nfunction ', 1)]
LOCALE_IS_USER_LOCALE = re.search(r'\$locale\s*=\s*get_user_locale\(\s*\$user_data\s*\)', retrieve) is not None
check(LOCALE_IS_USER_LOCALE,
      "retrieve_password() no longer sets $locale from get_user_locale( $user_data ) — "
      "the wp_lang the reset link carries may have changed")


def normalise(expr):
    """Whitespace and local variable names differ; the shape must not.

    Core reads the login off the user object and keeps the locale in a local
    `$locale`; this plugin takes both as arguments. Those two substitutions are
    the only ones allowed, and the `$locale` one is only applied after
    confirming core really does assign it from `get_user_locale( $user_data )`
    — otherwise the check would paper over exactly the drift it exists to
    catch.
    """
    expr = re.sub(r'\s+', '', expr)
    expr = expr.replace('$user_data->user_login', '$user_login')
    if LOCALE_IS_USER_LOCALE:
        expr = expr.replace("$locale", 'get_user_locale($user_data)')
    return expr


core_line = ''
for line in core_user.splitlines():
    if 'wp-login.php?login=' in line and 'network_site_url' in line:
        core_line = line
        break

check(bool(core_line), "the reset link could not be found in wp-includes/user.php — "
                       "WordPress may have changed how it builds it")

if core_line:
    core_expr = normalise(core_line.split('$message .=', 1)[-1].rstrip().rstrip(';'))
    core_expr = core_expr.replace('."\\r\\n\\r\\n"', '')

    ours_line = ''
    for block in ours.split('return ')[1:]:
        if 'wp-login.php?login=' in block:
            ours_line = block.split(';')[0]
            break

    check(bool(ours_line), "PasswordResetFns::core_link() no longer builds a wp-login.php URL")

    if ours_line:
        check(normalise(ours_line) == core_expr,
              "PasswordResetFns::core_link() has drifted from wp-includes/user.php.\n"
              "        core: %s\n        ours: %s" % (core_expr, normalise(ours_line)))

# The three query arguments the link carries have to be the three the handler
# looks for, or a visitor following the link lands on a page that does nothing.
check("'action' => self::ACTION" in ours and "'key'" in ours and "'login'" in ours,
      "the built reset link does not carry action/key/login")
check("'key'" in ours and "$_GET['key']" in ours and "$_GET['login']" in ours,
      "stash_key() does not look for the arguments link() emits")

# -----------------------------------------------------------------------------
# Redirects. Every one of these forms puts its destination in a hidden field,
# and a hidden field is editable in devtools — so an endpoint that trusts it is
# an open redirect on every page carrying the widget. All three go through one
# helper, and the helper is the only place allowed to know how.
# -----------------------------------------------------------------------------

check('wp_validate_redirect(' in strip_php_comments(auth_fns),
      "AuthFns::safe_redirect() does not call wp_validate_redirect()")

for label, form in FORMS.items():
    code = strip_php_comments(read(form['endpoint']))

    # An endpoint that answers with a destination must have validated it.
    if "'redirect'" in code:
        check('AuthFns::safe_redirect(' in code,
              "%s: the endpoint returns a redirect it did not put through AuthFns::safe_redirect()" % label)

    # And nothing may hand-roll the check, which is how the three copies drift.
    check('wp_validate_redirect(' not in code,
          "%s: the endpoint validates a redirect itself instead of using AuthFns::safe_redirect()" % label)

# The widgets validate too — not instead of the endpoint, but so a mistyped URL
# never reaches the page in the first place.
for widget, root in (('LoginForm.php', PLUGIN), ('RegistrationForm.php', PRO), ('PasswordReset.php', PRO)):
    src = strip_php_comments(read('app/Elementor/Widgets/' + widget, root))
    if 'redirect_url' in src or 'link_url' in src:
        check('wp_validate_redirect(' in src,
              "%s: a URL control is not validated in the widget" % widget)

# -----------------------------------------------------------------------------
# The honeypot: one constant, both ends.
# -----------------------------------------------------------------------------

honeypot = read('templates/elementor/auth-parts/honeypot.php')

check("const HONEYPOT" in auth_fns, "AuthFns has no HONEYPOT constant")
check("AuthFns::HONEYPOT" in honeypot, "the honeypot partial does not use the constant")
for label in ('registration', 'password reset'):
    code = strip_php_comments(read(FORMS[label]['endpoint']))
    check('honeypot_tripped()' in code, "%s: the endpoint does not check the honeypot" % label)
    tpl = read(FORMS[label]['template'], FORMS[label].get('root', PLUGIN))
    check('auth-parts/honeypot' in tpl, "%s: the template does not render the honeypot" % label)

# -----------------------------------------------------------------------------
# The shared front end: every attribute the module reads is emitted somewhere,
# and every widget in the family carries the scope class the CSS keys on.
# -----------------------------------------------------------------------------

js = read('src/js/elementor-features/modules/auth-form.js')
templates = ''.join(read(f['template'], f.get('root', PLUGIN)) for f in FORMS.values())

for attr in sorted(set(re.findall(r"getAttribute\(\s*'(data-raf-[a-z-]+)'", js))):
    check(attr in templates, "%s is read by the module but no account template emits it" % attr)

for label, form in FORMS.items():
    check('raw-addons-auth-scope' in read(form['template'], form.get('root', PLUGIN)),
          "%s: the wrapper does not carry raw-addons-auth-scope" % label)

registry = read('app/Managers/WidgetRegistry.php')
for widget in ('LoginForm', 'RegistrationForm', 'PasswordReset'):
    check("'%s'" % widget in registry, "%s is not in WidgetRegistry" % widget)
    check(re.search(r"'%s'\s*=>\s*'auth-form'" % widget, registry) is not None,
          "%s does not map to the shared auth-form module" % widget)

# -----------------------------------------------------------------------------

if problems:
    for p in problems:
        print("  %s" % p)
    print("  %d check(s) passed, %d problem(s)" % (passed, len(problems)))
    sys.exit(1)

print("  %d checks passed, 0 problems" % passed)
