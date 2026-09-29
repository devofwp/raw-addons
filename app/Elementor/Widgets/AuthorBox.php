<?php
/**
 * Author Box widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\AuthorFns;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class AuthorBox
 *
 * Who wrote this: avatar, name, biographical info, post count, website and
 * however many profile links the site's user fields carry.
 *
 * @see \RawAddons\Helper\AuthorFns for which user, why the post count is
 * counted with `$public_only`, and why an arbitrary profile field key is a
 * password hash waiting to be printed.
 */
class AuthorBox extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Author Box', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-author-box';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-user-round';
	}

	public function get_keywords() {
		return [ 'author', 'author box', 'about the author', 'bio', 'avatar', 'profile', 'byline', 'single', 'theme builder', 'dynamic' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->elements_section();
		$this->profiles_section();
		$this->layout_section();
		$this->style_box_section();
		$this->style_avatar_section();
		$this->style_name_section();
		$this->style_bio_section();
		$this->style_meta_section();
		$this->style_profiles_section();
	}

	/**
	 * A sentence naming the contact methods this site has registered.
	 *
	 * Read at control-registration time, which only happens in the editor,
	 * where every plugin that adds one through `user_contactmethods` is
	 * loaded. Current WordPress registers none of its own, so on a plain site
	 * this says so rather than offering an empty list — which is why the key
	 * is a text field and not a select.
	 */
	protected function contact_methods_note(): string {
		$methods = AuthorFns::contact_methods();

		if ( ! $methods ) {
			return esc_html__( 'This site has no extra profile fields registered, so the only fields a user has are the ones on their profile screen. Plugins and themes add more through the user_contactmethods filter.', 'raw-addons' );
		}

		return sprintf(
			/* translators: %s: comma-separated list of user field keys. */
			esc_html__( 'Profile fields on this site: %s.', 'raw-addons' ),
			esc_html( implode( ', ', array_keys( $methods ) ) )
		);
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function content_section() {
		$this->start_controls_section(
			'sec_author',
			[
				'label' => esc_html__( 'Author', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'author_source',
			[
				'label'   => esc_html__( 'Source', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'post',
				'options' => [
					'post'    => esc_html__( 'Author of the Current Post', 'raw-addons' ),
					'archive' => esc_html__( 'Author of the Archive', 'raw-addons' ),
					'manual'  => esc_html__( 'Choose a User', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'author_post_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'The author of the post, page or loop item being displayed. Shows nothing where there is none, such as an archive header.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
				'condition'       => [ 'author_source' => 'post' ],
			]
		);

		$this->add_control(
			'author_archive_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'The author an author archive is about. There is no author archive in the editor, so this stays empty here and fills in on the live archive.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
				'condition'       => [ 'author_source' => 'archive' ],
			]
		);

		$this->add_control(
			'author_id',
			[
				'type'                 => 'raw-select2',
				'label'                => esc_html__( 'Select User', 'raw-addons' ),
				'source_name'          => 'user',
				'source_type'          => 'any',
				'multiple'             => false,
				'label_block'          => true,
				'minimum_input_length' => 2,
				'condition'            => [ 'author_source' => 'manual' ],
			]
		);

		$this->end_controls_section();
	}

	protected function elements_section() {
		$this->start_controls_section(
			'sec_elements',
			[
				'label' => esc_html__( 'Elements', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_avatar',
			[
				'label'        => esc_html__( 'Avatar', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'avatar_size',
			[
				'label'       => esc_html__( 'Avatar Size', 'raw-addons' ),
				'description' => esc_html__( 'Pixels. This is the size asked of the avatar service as well as the size on the page, so the picture is never scaled up.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 16,
				'max'         => 512,
				'step'        => 8,
				'default'     => 96,
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-author-box' => '--rab-avatar-size: {{VALUE}}px;',
				],
				'condition'   => [ 'show_avatar' => 'yes' ],
			]
		);

		$this->add_control(
			'avatar_link',
			[
				'label'        => esc_html__( 'Link Avatar to Archive', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'show_avatar' => 'yes' ],
			]
		);

		$this->add_control(
			'show_name',
			[
				'label'        => esc_html__( 'Name', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'name_tag',
			[
				'label'     => esc_html__( 'Name Tag', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h4',
				'options'   => [
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'p'    => 'p',
					'div'  => 'div',
					'span' => 'span',
				],
				'condition' => [ 'show_name' => 'yes' ],
			]
		);

		$this->add_control(
			'name_link',
			[
				'label'        => esc_html__( 'Link Name to Archive', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'show_name' => 'yes' ],
			]
		);

		$this->add_control(
			'show_bio',
			[
				'label'        => esc_html__( 'Biographical Info', 'raw-addons' ),
				'description'  => esc_html__( 'From the user\'s profile screen. Nothing shows if they have not written one.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'show_count',
			[
				'label'        => esc_html__( 'Post Count', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'count_label',
			[
				'label'       => esc_html__( 'Post Count Wording', 'raw-addons' ),
				'description' => esc_html__( 'Use %s for the number. Leave it empty for "12 Posts".', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'condition'   => [ 'show_count' => 'yes' ],
			]
		);

		$this->add_control(
			'count_link',
			[
				'label'        => esc_html__( 'Link Count to Archive', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'show_count' => 'yes' ],
			]
		);

		$this->add_control(
			'show_website',
			[
				'label'        => esc_html__( 'Website', 'raw-addons' ),
				'description'  => esc_html__( 'The Website field on the user\'s profile screen.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'website_label',
			[
				'label'       => esc_html__( 'Website Wording', 'raw-addons' ),
				'description' => esc_html__( 'Leave it empty to show the address itself.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Website', 'raw-addons' ),
				'condition'   => [ 'show_website' => 'yes' ],
			]
		);

		$this->add_control(
			'new_tab',
			[
				'label'        => esc_html__( 'Open Links in a New Tab', 'raw-addons' ),
				'description'  => esc_html__( 'Applies to the website and the profile links, not to the author archive — that one stays on this site.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->end_controls_section();
	}

	protected function profiles_section() {
		$this->start_controls_section(
			'sec_profiles',
			[
				'label' => esc_html__( 'Profile Links', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'profiles_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => $this->contact_methods_note(),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'field_key',
			[
				'label'       => esc_html__( 'Field Key', 'raw-addons' ),
				'description' => esc_html__( 'The user field to read, such as twitter or linkedin. Fields WordPress hides, and the ones holding a password or an email address, are never shown.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
			]
		);

		$repeater->add_control(
			'url_pattern',
			[
				'label'       => esc_html__( 'URL Pattern', 'raw-addons' ),
				'description' => esc_html__( 'Only used when the field holds a username rather than a full address. Put %s where the username goes, such as https://example.com/%s.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
			]
		);

		$repeater->add_control(
			'item_icon',
			[
				'label'     => esc_html__( 'Icon', 'raw-addons' ),
				'type'      => Controls_Manager::ICONS,
				'separator' => 'before',
			]
		);

		$repeater->add_control(
			'item_label',
			[
				'label'       => esc_html__( 'Label', 'raw-addons' ),
				'description' => esc_html__( 'Names the link for screen readers, and is shown beside the icon when Show Label is on. The field key is used if this is empty.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
			]
		);

		$repeater->add_control(
			'show_label',
			[
				'label'        => esc_html__( 'Show Label', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'profile_links',
			[
				'label'       => esc_html__( 'Links', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ item_label || field_key }}}',
				'separator'   => 'before',
				'default'     => [],
			]
		);

		$this->end_controls_section();
	}

	protected function layout_section() {
		$this->start_controls_section(
			'sec_layout',
			[
				'label' => esc_html__( 'Layout', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_responsive_control(
			'layout',
			[
				'label'                => esc_html__( 'Avatar Position', 'raw-addons' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => 'start',
				'options'              => [
					'start' => esc_html__( 'Beside, at the start', 'raw-addons' ),
					'end'   => esc_html__( 'Beside, at the end', 'raw-addons' ),
					'top'   => esc_html__( 'Above', 'raw-addons' ),
				],
				// Two properties from one control: stacking the avatar above
				// the text also decides which way the box's own alignment
				// reads, and no rule can select on the *value* of
				// --rab-direction to work that out for itself. Same shape as
				// the Post Meta widget's layout control.
				'selectors_dictionary' => [
					'start' => '--rab-direction: row; --rab-avatar-align: flex-start;',
					'end'   => '--rab-direction: row-reverse; --rab-avatar-align: flex-start;',
					'top'   => '--rab-direction: column; --rab-avatar-align: var(--rab-align);',
				],
				'selectors'            => [
					'{{WRAPPER}} .raw-addons-author-box' => '{{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'                => esc_html__( 'Text Alignment', 'raw-addons' ),
				'type'                 => Controls_Manager::CHOOSE,
				'options'              => [
					'start'  => [
						'title' => esc_html__( 'Start', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'end'    => [
						'title' => esc_html__( 'End', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				// The flex-* spellings, because one value has to serve both
				// align-items and text-align; the logical `start` / `end` pair
				// is what keeps an RTL site right, and flex-start/flex-end are
				// direction-relative in exactly the same way.
				'selectors_dictionary' => [
					'start'  => '--rab-align: flex-start; --rab-text-align: start;',
					'center' => '--rab-align: center; --rab-text-align: center;',
					'end'    => '--rab-align: flex-end; --rab-text-align: end;',
				],
				'selectors'            => [
					'{{WRAPPER}} .raw-addons-author-box' => '{{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'gap',
			[
				'label'      => esc_html__( 'Avatar Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 120 ],
					'em' => [ 'min' => 0, 'max' => 8, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-author-box' => '--rab-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_gap',
			[
				'label'      => esc_html__( 'Content Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 60 ],
					'em' => [ 'min' => 0, 'max' => 4, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-author-box' => '--rab-content-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_box_section() {
		$this->start_controls_section(
			'sec_style_box',
			[
				'label' => esc_html__( 'Box', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'box_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-author-box',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'box_border',
				'selector' => '{{WRAPPER}} .raw-addons-author-box',
			]
		);

		$this->add_responsive_control(
			'box_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-author-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'box_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-author-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow',
				'selector' => '{{WRAPPER}} .raw-addons-author-box',
			]
		);

		$this->end_controls_section();
	}

	protected function style_avatar_section() {
		$this->start_controls_section(
			'sec_style_avatar',
			[
				'label'     => esc_html__( 'Avatar', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_avatar' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'avatar_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default'    => [
					'top'      => 50,
					'right'    => 50,
					'bottom'   => 50,
					'left'     => 50,
					'unit'     => '%',
					'isLinked' => true,
				],
				'selectors'  => [
					// On the frame, not the image: the frame is what clips, and
					// a radius on the image alone leaves a cover-fitted picture
					// spilling past the corners.
					'{{WRAPPER}} .rab-avatar' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'avatar_border',
				'selector' => '{{WRAPPER}} .rab-avatar',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'avatar_shadow',
				'selector' => '{{WRAPPER}} .rab-avatar',
			]
		);

		$this->end_controls_section();
	}

	protected function style_name_section() {
		$this->start_controls_section(
			'sec_style_name',
			[
				'label'     => esc_html__( 'Name', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_name' => 'yes' ],
			]
		);

		$this->add_control(
			'name_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					// The link as well as the heading: themes colour `a:link`
					// directly, which beats a colour inherited from a wrapper.
					'{{WRAPPER}} .rab-name, {{WRAPPER}} .rab-name-link' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'name_color_hover',
			[
				'label'     => esc_html__( 'Link Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rab-name-link:hover, {{WRAPPER}} .rab-name-link:focus' => 'color: {{VALUE}};',
				],
				'condition' => [ 'name_link' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'name_typo',
				'selector' => '{{WRAPPER}} .rab-name',
			]
		);

		$this->add_responsive_control(
			'name_spacing',
			[
				'label'      => esc_html__( 'Spacing Below', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 60 ],
					'em' => [ 'min' => 0, 'max' => 4, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-author-box' => '--rab-name-spacing: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_bio_section() {
		$this->start_controls_section(
			'sec_style_bio',
			[
				'label'     => esc_html__( 'Biographical Info', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_bio' => 'yes' ],
			]
		);

		$this->add_control(
			'bio_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rab-bio' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'bio_typo',
				'selector' => '{{WRAPPER}} .rab-bio',
			]
		);

		$this->end_controls_section();
	}

	protected function style_meta_section() {
		$this->start_controls_section(
			'sec_style_meta',
			[
				'label' => esc_html__( 'Post Count & Website', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'meta_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rab-meta, {{WRAPPER}} .rab-meta-link' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'meta_color_hover',
			[
				'label'     => esc_html__( 'Link Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rab-meta-link:hover, {{WRAPPER}} .rab-meta-link:focus' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'meta_typo',
				'selector' => '{{WRAPPER}} .rab-meta',
			]
		);

		$this->add_responsive_control(
			'meta_gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 60 ],
					'em' => [ 'min' => 0, 'max' => 4, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-author-box' => '--rab-meta-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_profiles_section() {
		$this->start_controls_section(
			'sec_style_profiles',
			[
				'label' => esc_html__( 'Profile Links', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'profiles_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					// The fill as well: an SVG icon inherits colour only if it
					// was drawn with currentColor, which not all of them are.
					'{{WRAPPER}} .rab-profile'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .rab-profile svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'profiles_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rab-profile:hover, {{WRAPPER}} .rab-profile:focus'         => 'color: {{VALUE}};',
					'{{WRAPPER}} .rab-profile:hover svg, {{WRAPPER}} .rab-profile:focus svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'profiles_size',
			[
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 8, 'max' => 60 ],
					'em' => [ 'min' => 0.5, 'max' => 4, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .rab-profile' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'profiles_gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 60 ],
					'em' => [ 'min' => 0, 'max' => 4, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-author-box' => '--rab-profiles-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'profiles_spacing',
			[
				'label'      => esc_html__( 'Spacing Above', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 60 ],
					'em' => [ 'min' => 0, 'max' => 4, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-author-box' => '--rab-profiles-spacing: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		// For display: the count wording, the website wording, the profile
		// labels and the field keys all accept dynamic tags.
		Fns::get_template( 'elementor/author-box/default', $this->get_settings_for_display() );
	}
}
