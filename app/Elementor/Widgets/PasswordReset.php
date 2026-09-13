<?php
/**
 * WordPress Password Reset Form widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Ajax\PasswordResetAjax;
use RawAddons\Elementor\FieldsTraits\AuthFormTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\PasswordResetFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PasswordReset
 *
 * The third widget of the account-form family, and the first with two states.
 *
 * A password reset is two page loads separated by an email, so this widget is
 * two forms and decides between them at render time:
 *
 * - **request** — "what is your username or email?", which asks WordPress to
 *   send the link. What a visitor arriving from a Login Form's "Lost your
 *   password?" sees.
 * - **reset** — "choose a new password", shown when the request carries a reset
 *   key that `check_password_reset_key()` accepts. What the link in the email
 *   leads to.
 *
 * A widget that only did the first half would email a link that takes the
 * visitor to wp-login.php, which is the screen the site was presumably trying
 * to keep them off.
 *
 * @see PasswordResetAjax  for the two endpoints.
 * @see PasswordResetFns   for how the key gets out of the URL and into a cookie.
 */
class PasswordReset extends ElementorBase {

	use AuthFormTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Password Reset Form', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-password-reset';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-key-round';
	}

	public function get_keywords() {
		return [ 'password', 'reset', 'lost password', 'forgot', 'user', 'account', 'form', 'member' ];
	}

	protected function register_controls() {
		$this->form_section();
		$this->text_section();
		// Resetting your own password while signed in is perfectly ordinary, so
		// unlike the login and registration forms this one defaults to showing
		// the form.
		$this->auth_logged_in_section( '', 'form' );

		$this->auth_style_sections();
		$this->style_intro_section();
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
			'states_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'This widget is two forms. Visitors normally see the "request a link" form; anyone arriving from the link in the reset email sees the "choose a new password" form instead. The editor shows whichever you pick below.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->add_control(
			'editor_state',
			[
				'label'       => esc_html__( 'Show While Editing', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'request',
				'options'     => [
					'request' => esc_html__( 'The "request a link" form', 'raw-addons' ),
					'reset'   => esc_html__( 'The "choose a new password" form', 'raw-addons' ),
				],
				'description' => esc_html__( 'Editing only. It changes nothing a visitor sees — which form they get depends on whether they followed a reset link.', 'raw-addons' ),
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
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_intro',
			[
				'label'        => esc_html__( 'Explanatory Text', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'link_target',
			[
				'label'       => esc_html__( 'The Link in the Email Points At', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'this',
				'options'     => [
					'this'   => esc_html__( 'This page', 'raw-addons' ),
					'custom' => esc_html__( 'Another page', 'raw-addons' ),
					'wp'     => esc_html__( 'The WordPress login screen', 'raw-addons' ),
				],
				'separator'   => 'before',
				'description' => esc_html__( 'Whichever page you choose has to carry this widget, or the link will have nowhere to land.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'link_url',
			[
				'label'       => esc_html__( 'Page URL', 'raw-addons' ),
				'type'        => Controls_Manager::URL,
				'options'     => false,
				'placeholder' => home_url( '/account/' ),
				'description' => esc_html__( 'Must be on this site — an off-site URL is ignored and WordPress\'s own link is used instead.', 'raw-addons' ),
				'condition'   => [ 'link_target' => 'custom' ],
			]
		);

		$this->add_control(
			'show_login_link',
			[
				'label'        => esc_html__( '"Back to sign in" Link', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'login_url',
			[
				'label'       => esc_html__( 'Login Page', 'raw-addons' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => wp_login_url(),
				'description' => esc_html__( 'Leave empty for the WordPress login screen. Point it at a page carrying the Login Form widget to keep visitors on the site.', 'raw-addons' ),
				'condition'   => [ 'show_login_link' => 'yes' ],
			]
		);

		$this->add_control(
			'use_ajax',
			[
				'label'        => esc_html__( 'Submit Without Reloading', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'With this off both forms post to wp-login.php, which takes the visitor away from this page — and the emailed link will point at the WordPress screen whatever is set above.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_wp_errors',
			[
				'label'        => esc_html__( 'Say When No Account Matches', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'description'  => esc_html__( 'WordPress answers "there is no account with that username or email address", which tells anyone who asks which accounts exist. Off by default: every request gets the same "check your email" answer.', 'raw-addons' ),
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
			'request_heading',
			[
				'label'     => esc_html__( 'Request a Link', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'intro_request',
			[
				'label'     => esc_html__( 'Explanatory Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXTAREA,
				'rows'      => 3,
				'default'   => esc_html__( 'Enter your username or email address and we will send you a link to choose a new password.', 'raw-addons' ),
				'condition' => [ 'show_intro' => 'yes' ],
			]
		);

		$this->add_control(
			'label_user',
			[
				'label'   => esc_html__( 'Username or Email Label', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Username or Email Address', 'raw-addons' ),
			]
		);

		$this->add_control(
			'label_request_submit',
			[
				'label'   => esc_html__( 'Button Text', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Send Reset Link', 'raw-addons' ),
			]
		);

		$this->add_control(
			'reset_heading',
			[
				'label'     => esc_html__( 'Choose a New Password', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'intro_reset',
			[
				'label'     => esc_html__( 'Explanatory Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXTAREA,
				'rows'      => 3,
				'default'   => esc_html__( 'Choose a new password for your account.', 'raw-addons' ),
				'condition' => [ 'show_intro' => 'yes' ],
			]
		);

		$this->add_control(
			'label_password',
			[
				'label'   => esc_html__( 'New Password Label', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'New Password', 'raw-addons' ),
			]
		);

		$this->add_control(
			'label_password_confirm',
			[
				'label'   => esc_html__( 'Confirm Password Label', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Confirm New Password', 'raw-addons' ),
			]
		);

		$this->add_control(
			'label_reset_submit',
			[
				'label'   => esc_html__( 'Button Text', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Save New Password', 'raw-addons' ),
			]
		);

		$this->add_control(
			'label_login_link',
			[
				'label'     => esc_html__( '"Back to sign in" Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Back to sign in', 'raw-addons' ),
				'condition' => [ 'show_login_link' => 'yes' ],
				'separator' => 'before',
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	//
	// The shared five from AuthFormTrait, plus the one part only this form has:
	// a sentence of explanation above the fields.
	// -------------------------------------------------------------------------

	protected function style_intro_section() {
		$this->start_controls_section(
			'sec_style_intro',
			[
				'label'     => esc_html__( 'Explanatory Text', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_intro' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'intro_typo',
				'selector' => $this->auth_sel( '.raf-intro' ),
			]
		);

		$this->add_control(
			'intro_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_sel( '.raf-intro' ) => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		$settings = $this->get_settings_for_display();

		$logged_in = is_user_logged_in();
		$action    = $settings['logged_in_action'] ?? 'form';

		if ( $logged_in && 'hide' === $action ) {
			return;
		}

		$edit_mode = \Elementor\Plugin::$instance->editor->is_edit_mode();

		$settings['_uid']       = 'rpw-' . $this->get_id();
		$settings['_logged_in'] = $logged_in;
		$settings['_show_form'] = ! $logged_in || 'form' === $action;
		$settings['_edit_mode'] = $edit_mode;

		// Which of the two forms this is. In the editor the control decides, so
		// both can be styled; on the frontend only a key that actually verifies
		// does — a widget that showed the reset form on the strength of an
		// unchecked query argument would be offering a password box to anybody.
		$state = 'request';
		$key   = null;

		if ( $edit_mode ) {
			$state = $settings['editor_state'] ?? 'request';
		} else {
			$pending = PasswordResetFns::pending();

			if ( $pending ) {
				$user = check_password_reset_key( $pending['key'], $pending['login'] );

				if ( ! is_wp_error( $user ) ) {
					$state = 'reset';
					$key   = $pending['key'];
				} else {
					// A dead key leaves the visitor on the request form with an
					// explanation, which is exactly where they need to be —
					// matching wp-login.php's `?error=expiredkey` behaviour.
					$settings['_key_error'] = 'expired_key' === $user->get_error_code()
						? __( 'That reset link has expired. Request a new one below.', 'raw-addons' )
						: __( 'That reset link is not valid. Request a new one below.', 'raw-addons' );
				}
			}
		}

		$settings['_state'] = $state;
		// The posted half of wp-login.php's two-sided key check. Never rendered
		// in the editor, where there is no real key and the form is a mock-up.
		$settings['_rp_key']     = $edit_mode ? '' : (string) $key;
		$settings['_link_target'] = $this->link_target( $settings );
		$settings['_ajax']        = [
			'url'     => admin_url( 'admin-ajax.php' ),
			'request' => PasswordResetAjax::ACTION_REQUEST,
			'reset'   => PasswordResetAjax::ACTION_RESET,
			'nonce'   => wp_create_nonce( RawAddons()->nonceText ),
		];

		// The snapshot the shared partials are forwarded. Never
		// get_defined_vars() — get_template() extract()s into a scope that
		// already holds $template_name, and the include would recurse.
		$settings['_settings'] = $settings;

		Fns::get_template( 'elementor/password-reset/default', $settings );
	}

	/**
	 * The page the emailed link should come back to.
	 *
	 * An empty string means "leave WordPress's own wp-login.php link alone",
	 * which is both the explicit third option and what an unusable custom URL
	 * falls back to. Validated here so a mistyped URL never reaches the page,
	 * and again in the endpoint because the hidden field is editable.
	 *
	 * @param array $s Widget settings.
	 */
	private function link_target( array $s ): string {
		switch ( $s['link_target'] ?? 'this' ) {
			case 'wp':
				return '';

			case 'custom':
				$url = $s['link_url']['url'] ?? '';

				return $url ? (string) wp_validate_redirect( $url, '' ) : '';

			default:
				// This page. get_permalink() is wrong — the widget can sit in a
				// header on an archive, where there is no permalink to return
				// to. Query arguments are dropped deliberately: the reset link
				// adds its own, and carrying a stale `?key=` into the email
				// would be worse than useless.
				global $wp;

				$path = $wp->request ?? '';

				return home_url( $path ? $path : '/' );
		}
	}
}
