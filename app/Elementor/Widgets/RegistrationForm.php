<?php
/**
 * WordPress Registration Form widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Ajax\RegisterAjax;
use RawAddons\Helper\AuthFns;
use RawAddons\Elementor\FieldsTraits\AuthFormTrait;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class RegistrationForm
 *
 * A styleable WordPress registration form, with or without ajax.
 *
 * The second widget of the account-form family, and built the same way as the
 * first: the markup is this plugin's, the *contract* is WordPress's. It keeps
 * the field names wp-login.php's register form uses (`user_login`,
 * `user_email`, `redirect_to`), the same action URL, the `register_form` action
 * — which is where a captcha plugin injects its field — and the
 * `registration_redirect` filter. The account itself is created by
 * `register_new_user()` and nothing else.
 *
 * @see RegisterAjax for the endpoint, and for the four things
 *      `register_new_user()` leaves to its caller.
 */
class RegistrationForm extends ElementorBase {

	use AuthFormTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Registration Form', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-registration-form';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-user-plus';
	}

	public function get_keywords() {
		return [ 'register', 'registration', 'sign up', 'signup', 'user', 'account', 'form', 'member' ];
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
				'label'   => esc_html__( 'Layout', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'stacked',
				'options' => [
					'stacked'    => esc_html__( 'Stacked', 'raw-addons' ),
					'two-column' => esc_html__( 'Two columns', 'raw-addons' ),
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
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'fields_heading',
			[
				'label'     => esc_html__( 'Fields', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'fields_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Username and email are always asked for — WordPress needs both to create an account.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->add_control(
			'show_first_name',
			[
				'label'        => esc_html__( 'First Name', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_last_name',
			[
				'label'        => esc_html__( 'Last Name', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_password',
			[
				'label'        => esc_html__( 'Let Visitors Choose a Password', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'With this off, WordPress emails a link to set a password instead — which is its own default.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'notify_user',
			[
				'label'        => esc_html__( 'Send the New-Account Email Anyway', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'description'  => esc_html__( 'WordPress\'s new-account email is a link to set a password, which is confusing for somebody who has just chosen one — so it is skipped. Turn this on to send it regardless. The site admin is notified either way.', 'raw-addons' ),
				'condition'    => [ 'show_password' => 'yes' ],
			]
		);

		$this->add_control(
			'auto_login',
			[
				'label'        => esc_html__( 'Sign In After Registering', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Only possible when the visitor chose a password — there is nothing to sign in with otherwise.', 'raw-addons' ),
				'condition'    => [ 'show_password' => 'yes' ],
			]
		);

		$this->add_control(
			'show_terms',
			[
				'label'        => esc_html__( 'Terms Checkbox', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'terms_url',
			[
				'label'       => esc_html__( 'Terms Page', 'raw-addons' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => home_url( '/terms/' ),
				'condition'   => [ 'show_terms' => 'yes' ],
			]
		);

		$this->add_control(
			'show_login_link',
			[
				'label'        => esc_html__( '"Already have an account?" Link', 'raw-addons' ),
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
				'label'        => esc_html__( 'Register Without Reloading', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'With this off the form posts to wp-login.php, which cannot take a password or the extra fields — so those are dropped and WordPress emails a link instead.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'redirect_type',
			[
				'label'       => esc_html__( 'After Signing In', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'same',
				'options'     => [
					'same'    => esc_html__( 'Reload this page', 'raw-addons' ),
					'home'    => esc_html__( 'Go to the home page', 'raw-addons' ),
					'account' => esc_html__( 'Go to the profile page', 'raw-addons' ),
					'custom'  => esc_html__( 'Go to a custom URL', 'raw-addons' ),
				],
				'description' => esc_html__( 'Only used when the visitor is signed in as part of registering. Anyone who still has to read an email stays on the page with the message.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'redirect_url',
			[
				'label'       => esc_html__( 'Custom URL', 'raw-addons' ),
				'type'        => Controls_Manager::URL,
				'options'     => false,
				'placeholder' => home_url( '/welcome/' ),
				'description' => esc_html__( 'Must be on this site — an off-site URL is ignored, or the form would be an open redirect.', 'raw-addons' ),
				'condition'   => [ 'redirect_type' => 'custom' ],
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
				'default' => esc_html__( 'Username', 'raw-addons' ),
			]
		);

		$this->add_control(
			'label_email',
			[
				'label'   => esc_html__( 'Email Label', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Email', 'raw-addons' ),
			]
		);

		$this->add_control(
			'label_first_name',
			[
				'label'     => esc_html__( 'First Name Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'First Name', 'raw-addons' ),
				'condition' => [ 'show_first_name' => 'yes' ],
			]
		);

		$this->add_control(
			'label_last_name',
			[
				'label'     => esc_html__( 'Last Name Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Last Name', 'raw-addons' ),
				'condition' => [ 'show_last_name' => 'yes' ],
			]
		);

		$this->add_control(
			'label_password',
			[
				'label'     => esc_html__( 'Password Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Password', 'raw-addons' ),
				'condition' => [ 'show_password' => 'yes' ],
			]
		);

		$this->add_control(
			'label_password_confirm',
			[
				'label'     => esc_html__( 'Confirm Password Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Confirm Password', 'raw-addons' ),
				'condition' => [ 'show_password' => 'yes' ],
			]
		);

		$this->add_control(
			'label_terms',
			[
				'label'       => esc_html__( 'Terms Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'I agree to the %s.', 'raw-addons' ),
				'description' => esc_html__( '%s becomes the link to the terms page. Without it the whole sentence is the label and the link is added after it.', 'raw-addons' ),
				'condition'   => [ 'show_terms' => 'yes' ],
			]
		);

		$this->add_control(
			'label_terms_link',
			[
				'label'     => esc_html__( 'Terms Link Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'terms and conditions', 'raw-addons' ),
				'condition' => [ 'show_terms' => 'yes' ],
			]
		);

		$this->add_control(
			'label_submit',
			[
				'label'   => esc_html__( 'Button Text', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Create Account', 'raw-addons' ),
			]
		);

		$this->add_control(
			'label_login_link',
			[
				'label'     => esc_html__( '"Already have an account?" Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Already have an account? Sign in', 'raw-addons' ),
				'condition' => [ 'show_login_link' => 'yes' ],
			]
		);

		$this->add_control(
			'label_closed',
			[
				'label'       => esc_html__( 'Registration Closed Message', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Registration is not open on this site.', 'raw-addons' ),
				'description' => esc_html__( 'Shown instead of the form when "Anyone can register" is off in Settings → General. While editing, the form is shown underneath it so it can still be styled.', 'raw-addons' ),
				'separator'   => 'before',
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	//
	// All of them come from AuthFormTrait, except the one thing only this form
	// has: enough fields to be worth putting side by side.
	// -------------------------------------------------------------------------

	/**
	 * The trait's five sections, with this widget's own one slotted in next to
	 * the fields it is about rather than appended after the messages. Listed
	 * out instead of calling `auth_style_sections()` for that one reason.
	 */
	protected function auth_style_sections() {
		$this->style_auth_box_section();
		$this->style_auth_fields_section();
		$this->style_column_gap_section();
		$this->style_auth_button_section();
		$this->style_auth_links_section();
		$this->style_auth_message_section();
	}

	protected function style_column_gap_section() {
		$this->start_controls_section(
			'sec_style_columns',
			[
				'label'     => esc_html__( 'Columns', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'form_layout' => 'two-column' ],
			]
		);

		$this->add_responsive_control(
			'field_column_gap',
			[
				'label'      => esc_html__( 'Space Between Columns', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 16 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-registration-form' => '--rrf-col-gap: {{SIZE}}{{UNIT}};',
				],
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
		$action    = $settings['logged_in_action'] ?? 'message';

		if ( $logged_in && 'hide' === $action ) {
			return;
		}

		$edit_mode = \Elementor\Plugin::$instance->editor->is_edit_mode();
		$open      = ! is_multisite() && (bool) get_option( 'users_can_register' );

		// Elementor's own element id: stable across renders and unique per
		// widget on the page. uniqid() would churn the markup and every id
		// built from it on every render.
		$settings['_uid']       = 'rrf-' . $this->get_id();
		$settings['_logged_in'] = $logged_in;
		$settings['_edit_mode'] = $edit_mode;
		$settings['_open']      = $open;
		// Registration closed is a frontend refusal, not an editing one: the
		// designer still has to be able to style the form. (The same
		// editor-only accommodation the Checkout widget makes for an empty
		// cart.)
		$settings['_show_form'] = ( ! $logged_in || 'form' === $action ) && ( $open || $edit_mode );
		$settings['_redirect']  = $this->redirect_url( $settings );
		$settings['_ajax']      = [
			'url'    => admin_url( 'admin-ajax.php' ),
			'action' => RegisterAjax::ACTION,
			'nonce'  => wp_create_nonce( RawAddons()->nonceText ),
		];

		// The snapshot the shared signed-in partial is forwarded. Never
		// get_defined_vars() — get_template() extract()s into a scope that
		// already holds $template_name, and the include would recurse.
		$settings['_settings'] = $settings;

		Fns::get_template( 'elementor/registration-form/default', $settings );
	}

	/**
	 * Where to send a visitor who was signed in as part of registering.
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
