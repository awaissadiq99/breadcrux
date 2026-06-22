<?php
/**
 * Elementor widget for Breadcrux.
 *
 * @package Breadcrux
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
	return;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;

class BCRUX_Elementor_Widget extends Widget_Base {

	public function get_name() {
		return 'breadcrux';
	}

	public function get_title() {
		return esc_html__( 'Breadcrumb', 'breadcrux' );
	}

	public function get_icon() {
		return 'eicon-navigation-horizontal';
	}

	public function get_categories() {
		return array( 'general' );
	}

	public function get_keywords() {
		return array( 'breadcrumb', 'navigation', 'trail', 'path' );
	}

	public function get_style_depends() {
		return array( 'bcrux-breadcrumbs' );
	}

	protected function register_controls() {

		/* ============================ CONTENT TAB ============================ */
		$this->start_controls_section(
			'content_section',
			array(
				'label' => esc_html__( 'Breadcrumb', 'breadcrux' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'home_text',
			array(
				'label'   => esc_html__( 'Home Text', 'breadcrux' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Home', 'breadcrux' ),
			)
		);

		$this->add_control(
			'show_home_icon',
			array(
				'label'   => esc_html__( 'Show Home Icon', 'breadcrux' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => '',
			)
		);

		$this->add_control(
			'home_icon',
			array(
				'label'     => esc_html__( 'Home Icon', 'breadcrux' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => array( 'value' => 'fas fa-home', 'library' => 'fa-solid' ),
				'condition' => array( 'show_home_icon' => 'yes' ),
			)
		);

		$this->add_control(
			'show_post_type',
			array(
				'label'       => esc_html__( 'Show Post Type Name', 'breadcrux' ),
				'type'        => Controls_Manager::SWITCHER,
				'label_on'    => esc_html__( 'Show', 'breadcrux' ),
				'label_off'   => esc_html__( 'Hide', 'breadcrux' ),
				'default'     => 'yes',
				'description' => esc_html__( 'Adds a link to the post type archive (e.g. Products) before the taxonomy term.', 'breadcrux' ),
			)
		);

		$this->add_control(
			'show_category',
			array(
				'label'       => esc_html__( 'Show Category / Taxonomy', 'breadcrux' ),
				'type'        => Controls_Manager::SWITCHER,
				'label_on'    => esc_html__( 'Show', 'breadcrux' ),
				'label_off'   => esc_html__( 'Hide', 'breadcrux' ),
				'default'     => 'yes',
				'description' => esc_html__( 'Show the category / taxonomy term in the trail.', 'breadcrux' ),
			)
		);

		$this->add_control(
			'taxonomy_slug',
			array(
				'label'       => esc_html__( 'Taxonomy Slug (optional)', 'breadcrux' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'auto-detect', 'breadcrux' ),
				'description' => esc_html__( 'Leave empty to auto-detect. Or enter your taxonomy slug to force it.', 'breadcrux' ),
				'condition'   => array( 'show_category' => 'yes' ),
			)
		);

		$this->add_control(
			'separator_icon',
			array(
				'label'   => esc_html__( 'Separator Icon', 'breadcrux' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array( 'value' => 'fas fa-chevron-right', 'library' => 'fa-solid' ),
			)
		);

		$this->end_controls_section();

		/* ============================= STYLE TAB ============================= */
		$this->start_controls_section(
			'style_section',
			array(
				'label' => esc_html__( 'Style', 'breadcrux' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'typography',
				'selector' => '{{WRAPPER}} .bcrux-breadcrumb',
			)
		);

		$this->add_control(
			'link_color',
			array(
				'label'     => esc_html__( 'Link Color', 'breadcrux' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .bcrux-breadcrumb a' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'link_hover_color',
			array(
				'label'     => esc_html__( 'Link Hover Color', 'breadcrux' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .bcrux-breadcrumb a:hover' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'posttype_color',
			array(
				'label'     => esc_html__( 'Post Type Color', 'breadcrux' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .bcrux-breadcrumb .bcrux-posttype a' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'category_color',
			array(
				'label'     => esc_html__( 'Category Color', 'breadcrux' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .bcrux-breadcrumb .bcrux-category a' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'current_color',
			array(
				'label'     => esc_html__( 'Current Text Color', 'breadcrux' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .bcrux-breadcrumb .bcrux-current' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'separator_color',
			array(
				'label'     => esc_html__( 'Separator Color', 'breadcrux' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .bcrux-breadcrumb .bcrux-separator'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .bcrux-breadcrumb .bcrux-separator svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'separator_size',
			array(
				'label'     => esc_html__( 'Separator Size', 'breadcrux' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 6, 'max' => 40 ) ),
				'selectors' => array(
					'{{WRAPPER}} .bcrux-breadcrumb .bcrux-separator'     => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .bcrux-breadcrumb .bcrux-separator svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'item_gap',
			array(
				'label'     => esc_html__( 'Spacing', 'breadcrux' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors' => array( '{{WRAPPER}} .bcrux-breadcrumb' => 'gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'alignment',
			array(
				'label'     => esc_html__( 'Alignment', 'breadcrux' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array( 'title' => esc_html__( 'Left', 'breadcrux' ), 'icon' => 'eicon-text-align-left' ),
					'center'     => array( 'title' => esc_html__( 'Center', 'breadcrux' ), 'icon' => 'eicon-text-align-center' ),
					'flex-end'   => array( 'title' => esc_html__( 'Right', 'breadcrux' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default'   => 'flex-start',
				'selectors' => array( '{{WRAPPER}} .bcrux-breadcrumb' => 'justify-content: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		// Build the separator markup (Elementor escapes the icon).
		ob_start();
		echo '<span class="bcrux-separator">';
		Icons_Manager::render_icon( $s['separator_icon'], array( 'aria-hidden' => 'true' ) );
		echo '</span>';
		$separator_html = ob_get_clean();

		// Optional home icon markup.
		$home_icon_html = '';
		if ( isset( $s['show_home_icon'] ) && 'yes' === $s['show_home_icon'] ) {
			ob_start();
			Icons_Manager::render_icon( $s['home_icon'], array( 'aria-hidden' => 'true', 'class' => 'bcrux-home-icon' ) );
			$home_icon_html = ob_get_clean();
		}

		// Sanitize inputs, then build the render arguments.
		$args = array(
			'home_text'      => sanitize_text_field( $s['home_text'] ),
			'show_home'      => true,
			'show_post_type' => ( 'yes' === $s['show_post_type'] ),
			'show_category'  => ( 'yes' === $s['show_category'] ),
			'taxonomy_slug'  => sanitize_key( $s['taxonomy_slug'] ),
			'separator_html' => $separator_html,
			'home_icon_html' => $home_icon_html,
		);

		echo wp_kses( BCRUX_Breadcrumb::render( $args ), BCRUX_Breadcrumb::allowed_html() );
	}
}
