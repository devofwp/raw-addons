<?php
/**
 * WordPress Login Form widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Ajax\LoginAjax;
use RawAddons\Elementor\FieldsTraits\AuthFormTrait;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class LoginForm
 *
 * A styleable WordPress login form, with or without ajax.
 *
 * **It does not call `wp_login_form()`**, because that function's markup is
 * fixed — `<p class="login-username">` wrappers, labels only, no placeholders,
 * no hook points of ours. A styler needs the markup. What it *does* keep is the
 * part that matters to everybody else: the field names WordPress expects
 * (`log`, `pwd`, `rememberme`, `redirect_to`), the same action URL, and all
 * three `login_form_top` / `login_form_middle` / `login_form_bottom` filters —
 * which is where reCAPTCHA and two-factor plugins inject their fields. Dropping
 * those would quietly disable every one of them.
 *
 * @see LoginAjax for the endpoint, and for why the default error message does
 *      not say whether an account exists.
 */
class LoginForm extends ElementorBase {

	use AuthFormTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Login Form', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-login-form';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-log-in';
	}

	public function get_keywords() {
		return [ 'login', 'log in', 'sign in', 'user', 'account', 'form', 'member' ];
	}

	protected function register_controls() {
		$this->form_section();
		$this->text_section();
		// Shared with every other account form — same controls, same ids.
		$this->auth_logged_in_section();

		$this->auth_style_sections();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function form_section() {
		$this->start_controls_section(
			'sec_form',
			[
				'label' => esc_html__( 'Form', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'form_layout',
			[
				'label'       => esc_html__( 'Layout', 'raw-addons' ),
				'description' => esc_html__( 'Stacked puts fields under each other; inline puts them in one row.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'stacked',
				'options'     => [
					'stacked' => esc_html__( 'Stacked', 'raw-addons' ),
					'inline'  => esc_html__( 'Inline — one row', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'show_labels',
			[
				'label'        => esc_html__( 'Labels', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Turning labels off keeps them for screen readers — they are hidden visually, not removed.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_placeholders',
			[
				'label'        => esc_html__( 'Placeholders', 'raw-addons' ),
				'description'  => esc_html__( 'Repeats each field’s label as hint text inside the field.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_remember',
			[
				'label'        => esc_html__( '"Remember me"', 'raw-addons' ),
				'description'  => esc_html__( 'Adds a checkbox that keeps the visitor signed in longer.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_lost_password',
			[
				'label'        => esc_html__( '"Lost your password?" Link', 'raw-addons' ),
				'description'  => esc_html__( 'Adds a link to the WordPress password reset page.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_register',
			[
				'label'        => esc_html__( '"Register" Link', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Only appears when registration is open in Settings → General.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'use_ajax',
			[
				'label'        => esc_html__( 'Sign In Without Reloading', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'With this off the form posts to wp-login.php, and a wrong password takes the visitor to the WordPress login screen rather than back here.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'redirect_type',
			[
				'label'       => esc_html__( 'After Signing In', 'raw-addons' ),
				'description' => esc_html__( 'Where visitors land after a successful sign-in.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'same',
				'options'     => [
					'same'    => esc_html__( 'Reload this page', 'raw-addons' ),
					'home'    => esc_html__( 'Go to the home page', 'raw-addons' ),
					'account' => esc_html__( 'Go to the profile page', 'raw-addons' ),
					'custom'  => esc_html__( 'Go to a custom URL', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'redirect_url',
			[
				'label'       => esc_html__( 'Custom URL', 'raw-addons' ),
				'type'        => Controls_Manager::URL,
				'options'     => false,
				'placeholder' => home_url( '/members/' ),
				'description' => esc_html__( 'Must be on this site — an off-site URL is ignored, or the form would be an open redirect.', 'raw-addons' ),
				'condition'   => [ 'redirect_type' => 'custom' ],
			]
		);

		$this->add_control(
			'show_wp_errors',
			[
				'label'        => esc_html__( 'Use WordPress\'s Error Wording', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'WordPress says "that username is not registered" and "the password is incorrect" as separate errors, which together tell an attacker which accounts exist. Off by default: both become one message.', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	protected function text_section() {
		$this->start_controls_section(
			'sec_text',
			[
				'label' => esc_html__( 'Text', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'label_username',
			[
				'label'   => esc_html__( 'Username Label', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Username or Email', 'raw-addons' ),
			]
		);

		$this->add_control(
			'label_password',
			[
				'label'   => esc_html__( 'Password Label', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Password', 'raw-addons' ),
			]
		);

		$this->add_control(
			'label_remember',
			[
				'label'     => esc_html__( '"Remember me" Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Remember me', 'raw-addons' ),
				'condition' => [ 'show_remember' => 'yes' ],
			]
		);

		$this->add_control(
			'label_submit',
			[
				'label'   => esc_html__( 'Button Text', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Log In', 'raw-addons' ),
			]
		);

		$this->add_control(
			'label_lost_password',
			[
				'label'     => esc_html__( '"Lost your password?" Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Lost your password?', 'raw-addons' ),
				'condition' => [ 'show_lost_password' => 'yes' ],
			]
		);

		$this->add_control(
			'label_register',
			[
				'label'     => esc_html__( '"Register" Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Create an account', 'raw-addons' ),
				'condition' => [ 'show_register' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	//
	// All of them come from AuthFormTrait — the form box, the fields, the
	// button, the links and the messages are identical across the account
	// forms, so there is nothing login-specific left to register here.
	// -------------------------------------------------------------------------

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		$settings = $this->get_settings_for_display();

		$logged_in = is_user_logged_in();
		$action    = $settings['logged_in_action'] ?? 'message';

		if ( $logged_in && 'hide' === $action ) {
			return;
		}

		// Elementor's own element id: stable across renders and unique per widget
		// on the page. uniqid() would churn the markup and every id built from it
		// on every render.
		$settings['_uid']       = 'raf-' . $this->get_id();
		$settings['_logged_in'] = $logged_in;
		$settings['_show_form'] = ! $logged_in || 'form' === $action;
		$settings['_redirect']  = $this->redirect_url( $settings );
		$settings['_ajax']      = [
			'url'    => admin_url( 'admin-ajax.php' ),
			'action' => LoginAjax::ACTION,
			'nonce'  => wp_create_nonce( RawAddons()->nonceText ),
		];

		// The snapshot the shared signed-in partial is forwarded. Never
		// get_defined_vars() — get_template() extract()s into a scope that
		// already holds $template_name, and the include would recurse.
		$settings['_settings'] = $settings;

		Fns::get_template( 'elementor/login-form/default', $settings );
	}

	/**
	 * Where to send the visitor after a successful sign-in.
	 *
	 * Validated here as well as in the endpoint. Here it stops a mistyped URL
	 * being baked into the page at all; there it stops a tampered one being
	 * honoured — the form field is editable in the browser, so the server-side
	 * check is the one that counts.
	 *
	 * @param array $s Widget settings.
	 */
	private function redirect_url( array $s ): string {
		$home = home_url( '/' );

		switch ( $s['redirect_type'] ?? 'same' ) {
			case 'home':
				return $home;

			case 'account':
				// The profile screen, which is where a site with no membership
				// plugin sends people.
				return admin_url( 'profile.php' );

			case 'custom':
				$url = $s['redirect_url']['url'] ?? '';

				return $url ? wp_validate_redirect( $url, $home ) : $home;

			default:
				// Back to whatever page the form is on. get_permalink() is
				// wrong here — the widget can sit in a header on an archive,
				// where there is no permalink to return to.
				global $wp;

				$current = home_url( add_query_arg( [], $wp->request ?? '' ) );

				return $current ? $current : $home;
		}
	}
}
