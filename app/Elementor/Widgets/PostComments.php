<?php
/**
 * Post Comments widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\PostSourceTrait;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PostComments
 *
 * The comment thread and the reply form for a post — either the theme's own
 * comment template, or this widget's layout with controls over it.
 *
 * @see \RawAddons\Helper\PostCommentsFns for why both go through
 * `comments_template()`, and \RawAddons\Helper\CommentScope for the globals
 * that function writes and this widget puts back.
 *
 * **Almost every style selector here targets a class this plugin did not
 * invent.** `comment-body`, `comment-author`, `comment-metadata`,
 * `comment-content`, `reply` and `children` are `Walker_Comment`'s, and
 * `comment-form`, `comment-reply-title` and `form-submit` are
 * `comment_form()`'s. That is the point of rendering core's markup, and it is
 * why the bundled template pins `format => 'html5'` — core would otherwise
 * choose between two different sets of them based on the theme.
 */
class PostComments extends ElementorBase {

	use PostSourceTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Post Comments', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-post-comments';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-message-square';
	}

	public function get_keywords() {
		return [ 'comments', 'post comments', 'discussion', 'replies', 'comment form', 'single', 'theme builder', 'dynamic' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->elements_section();
		$this->style_title_section();
		$this->style_list_section();
		$this->style_author_section();
		$this->style_meta_section();
		$this->style_text_section();
		$this->style_reply_section();
		$this->style_form_section();
		$this->style_button_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function content_section() {
		$this->start_controls_section(
			'sec_comments',
			[
				'label' => esc_html__( 'Comments', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->post_source_controls( __( 'The comments shown are the ones on that post.', 'raw-addons' ) );

		$this->add_control(
			'comments_source',
			[
				'label'     => esc_html__( 'Template', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'default',
				'options'   => [
					'default' => esc_html__( 'This Widget\'s Layout', 'raw-addons' ),
					'theme'   => esc_html__( 'The Theme\'s Comment Template', 'raw-addons' ),
				],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'comments_source_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'The theme\'s template ignores every setting below, but is what comment plugins such as Jetpack Comments or wpDiscuz replace — choose it if one of those is installed.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
				'condition'       => [ 'comments_source' => 'theme' ],
			]
		);

		$this->end_controls_section();
	}

	protected function elements_section() {
		$this->start_controls_section(
			'sec_elements',
			[
				'label'     => esc_html__( 'Elements', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => [ 'comments_source' => 'default' ],
			]
		);

		$this->add_control(
			'show_title',
			[
				'label'        => esc_html__( 'Heading', 'raw-addons' ),
				'description'  => esc_html__( 'Shown only when the post has comments — a heading saying "0 Comments" is noise.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'     => esc_html__( 'Heading Tag', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h3',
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
				'condition' => [ 'show_title' => 'yes' ],
			]
		);

		$this->add_control(
			'title_label',
			[
				'label'       => esc_html__( 'Heading Wording', 'raw-addons' ),
				'description' => esc_html__( 'Use %s for the number. Leave it empty for "3 Comments".', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'condition'   => [ 'show_title' => 'yes' ],
			]
		);

		$this->add_control(
			'avatar_size',
			[
				'label'       => esc_html__( 'Avatar Size', 'raw-addons' ),
				'description' => esc_html__( 'Pixels. Set it to 0 for no avatars. Nothing shows either way if avatars are switched off under Settings → Discussion.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 200,
				'step'        => 4,
				'default'     => 48,
				'separator'   => 'before',
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-post-comments' => '--rpcm-avatar-size: {{VALUE}}px;',
				],
			]
		);

		$this->add_control(
			'comment_type',
			[
				'label'       => esc_html__( 'Show', 'raw-addons' ),
				'description' => esc_html__( 'Pingbacks and trackbacks are other sites linking to this post.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'all',
				'options'     => [
					'all'     => esc_html__( 'Comments and pingbacks', 'raw-addons' ),
					'comment' => esc_html__( 'Comments only', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'show_pagination',
			[
				'label'        => esc_html__( 'Pagination', 'raw-addons' ),
				'description'  => esc_html__( 'Only ever appears when Settings → Discussion breaks comments into pages, and only on a single post.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'show_closed',
			[
				'label'        => esc_html__( 'Closed Notice', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'closed_text',
			[
				'label'     => esc_html__( 'Closed Wording', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Comments are closed.', 'raw-addons' ),
				'condition' => [ 'show_closed' => 'yes' ],
			]
		);

		$this->add_control(
			'show_form',
			[
				'label'        => esc_html__( 'Reply Form', 'raw-addons' ),
				'description'  => esc_html__( 'The form shows nothing of its own when the post is not accepting comments.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'form_title',
			[
				'label'       => esc_html__( 'Form Heading', 'raw-addons' ),
				'description' => esc_html__( 'Leave it empty for WordPress\'s own wording, which changes to "Leave a Reply to …" when someone clicks Reply.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'condition'   => [ 'show_form' => 'yes' ],
			]
		);

		$this->add_control(
			'form_submit',
			[
				'label'     => esc_html__( 'Submit Button', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '',
				'condition' => [ 'show_form' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_title_section() {
		$this->start_controls_section(
			'sec_style_title',
			[
				'label'     => esc_html__( 'Heading', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'comments_source' => 'default',
					'show_title'      => 'yes',
				],
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rpcm-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'selector' => '{{WRAPPER}} .rpcm-title',
			]
		);

		$this->add_responsive_control(
			'title_spacing',
			[
				'label'      => esc_html__( 'Spacing Below', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 80 ],
					'em' => [ 'min' => 0, 'max' => 5, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-comments' => '--rpcm-title-spacing: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_list_section() {
		$this->start_controls_section(
			'sec_style_list',
			[
				'label'     => esc_html__( 'Comments', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'comments_source' => 'default' ],
			]
		);

		$this->add_responsive_control(
			'item_gap',
			[
				'label'      => esc_html__( 'Gap Between Comments', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 100 ],
					'em' => [ 'min' => 0, 'max' => 6, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-comments' => '--rpcm-item-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'indent',
			[
				'label'       => esc_html__( 'Reply Indent', 'raw-addons' ),
				'description' => esc_html__( 'How far a threaded reply sits in from its parent.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', 'em', 'rem', '%' ],
				'range'       => [
					'px' => [ 'min' => 0, 'max' => 120 ],
					'em' => [ 'min' => 0, 'max' => 8, 'step' => 0.1 ],
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-post-comments' => '--rpcm-indent: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'item_background',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .comment-body' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'item_border',
				'selector' => '{{WRAPPER}} .comment-body',
			]
		);

		$this->add_responsive_control(
			'item_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .comment-body' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'item_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .comment-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_author_section() {
		$this->start_controls_section(
			'sec_style_author',
			[
				'label'     => esc_html__( 'Author & Avatar', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'comments_source' => 'default' ],
			]
		);

		$this->add_control(
			'author_color',
			[
				'label'     => esc_html__( 'Name Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					// Core wraps the name in `b.fn`, and links it through
					// `get_comment_author_link()` when the commenter left a URL
					// — so the anchor has to be named as well as the element
					// around it, or a theme's `a:link` colour wins.
					'{{WRAPPER}} .comment-author .fn, {{WRAPPER}} .comment-author .fn a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'author_typo',
				'selector' => '{{WRAPPER}} .comment-author .fn',
			]
		);

		$this->add_responsive_control(
			'avatar_radius',
			[
				'label'      => esc_html__( 'Avatar Radius', 'raw-addons' ),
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
					'{{WRAPPER}} .comment-author img.avatar' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'avatar_gap',
			[
				'label'      => esc_html__( 'Avatar Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 60 ],
					'em' => [ 'min' => 0, 'max' => 4, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-comments' => '--rpcm-avatar-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_meta_section() {
		$this->start_controls_section(
			'sec_style_meta',
			[
				'label'     => esc_html__( 'Date & Edit Link', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'comments_source' => 'default' ],
			]
		);

		$this->add_control(
			'meta_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .comment-metadata, {{WRAPPER}} .comment-metadata a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'meta_typo',
				'selector' => '{{WRAPPER}} .comment-metadata',
			]
		);

		$this->end_controls_section();
	}

	protected function style_text_section() {
		$this->start_controls_section(
			'sec_style_text',
			[
				'label'     => esc_html__( 'Comment Text', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'comments_source' => 'default' ],
			]
		);

		$this->add_control(
			'text_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .comment-content' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'text_typo',
				'selector' => '{{WRAPPER}} .comment-content',
			]
		);

		$this->end_controls_section();
	}

	protected function style_reply_section() {
		$this->start_controls_section(
			'sec_style_reply',
			[
				'label'     => esc_html__( 'Reply Link', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'comments_source' => 'default' ],
			]
		);

		$this->add_control(
			'reply_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .reply a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'reply_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .reply a:hover, {{WRAPPER}} .reply a:focus' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'reply_typo',
				'selector' => '{{WRAPPER}} .reply a',
			]
		);

		$this->end_controls_section();
	}

	protected function style_form_section() {
		$this->start_controls_section(
			'sec_style_form',
			[
				'label'     => esc_html__( 'Form', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'comments_source' => 'default',
					'show_form'       => 'yes',
				],
			]
		);

		$this->add_control(
			'form_title_color',
			[
				'label'     => esc_html__( 'Heading Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .comment-reply-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'form_title_typo',
				'selector' => '{{WRAPPER}} .comment-reply-title',
			]
		);

		$this->add_control(
			'field_color',
			[
				'label'     => esc_html__( 'Field Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .comment-form input[type="text"], {{WRAPPER}} .comment-form input[type="email"], {{WRAPPER}} .comment-form input[type="url"], {{WRAPPER}} .comment-form textarea' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'field_background',
			[
				'label'     => esc_html__( 'Field Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .comment-form input[type="text"], {{WRAPPER}} .comment-form input[type="email"], {{WRAPPER}} .comment-form input[type="url"], {{WRAPPER}} .comment-form textarea' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'field_border',
				'selector' => '{{WRAPPER}} .comment-form input[type="text"], {{WRAPPER}} .comment-form input[type="email"], {{WRAPPER}} .comment-form input[type="url"], {{WRAPPER}} .comment-form textarea',
			]
		);

		$this->add_responsive_control(
			'field_radius',
			[
				'label'      => esc_html__( 'Field Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .comment-form input[type="text"], {{WRAPPER}} .comment-form input[type="email"], {{WRAPPER}} .comment-form input[type="url"], {{WRAPPER}} .comment-form textarea' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'form_spacing',
			[
				'label'      => esc_html__( 'Spacing Above', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 120 ],
					'em' => [ 'min' => 0, 'max' => 8, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-comments' => '--rpcm-form-spacing: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_button_section() {
		$this->start_controls_section(
			'sec_style_button',
			[
				'label'     => esc_html__( 'Submit Button', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'comments_source' => 'default',
					'show_form'       => 'yes',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_button' );

		$this->start_controls_tab(
			'tab_button_normal',
			[ 'label' => esc_html__( 'Normal', 'raw-addons' ) ]
		);

		$this->add_control(
			'button_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rpcm-submit' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'button_background',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rpcm-submit' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_button_hover',
			[ 'label' => esc_html__( 'Hover', 'raw-addons' ) ]
		);

		$this->add_control(
			'button_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rpcm-submit:hover, {{WRAPPER}} .rpcm-submit:focus' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'button_background_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rpcm-submit:hover, {{WRAPPER}} .rpcm-submit:focus' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'button_typo',
				'selector' => '{{WRAPPER}} .rpcm-submit',
			]
		);

		$this->add_responsive_control(
			'button_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .rpcm-submit' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'button_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem' ],
				'selectors'  => [
					'{{WRAPPER}} .rpcm-submit' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		// For display: the heading wording, the closed notice and the two form
		// strings accept dynamic tags.
		Fns::get_template( 'elementor/post-comments/default', $this->get_settings_for_display() );
	}
}
