<?php
/**
 * Plugin Name:       Breadcrux
 * Plugin URI:        https://github.com/awaissadiq99/breadcrux
 * Description:       A lightweight breadcrumb trail (Home > Category > Post) for posts, pages, and custom post types. Works as both an Elementor widget and a Gutenberg block, with color and separator controls.
 * Version:           1.2.2
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Author:            Web Crucials
 * Author URI:        https://www.webcrucials.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       breadcrux
 *
 * @package Breadcrux
 *
 * Breadcrux is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by the Free
 * Software Foundation, either version 2 of the License, or (at your option) any
 * later version.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY
 * WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A
 * PARTICULAR PURPOSE. See the GNU General Public License for more details.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Block direct access.
}

define( 'BCRUX_VERSION', '1.2.2' );
define( 'BCRUX_PATH', plugin_dir_path( __FILE__ ) );
define( 'BCRUX_URL', plugin_dir_url( __FILE__ ) );

// Shared breadcrumb engine (used by both Elementor and Gutenberg).
require_once BCRUX_PATH . 'includes/class-bcrux-breadcrumb.php';

/**
 * Register the front-end / shared stylesheet and the block editor script.
 */
function bcrux_register_assets() {
	wp_register_style(
		'bcrux-breadcrumbs',
		BCRUX_URL . 'assets/breadcrumb.css',
		array(),
		BCRUX_VERSION
	);

	wp_register_script(
		'bcrux-breadcrumbs-editor',
		BCRUX_URL . 'blocks/breadcrumbs/block.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ),
		BCRUX_VERSION,
		true
	);
}
add_action( 'init', 'bcrux_register_assets', 5 );
add_action( 'wp_enqueue_scripts', 'bcrux_register_assets', 5 );

/**
 * Register the Gutenberg block (dynamic, rendered in PHP).
 */
function bcrux_register_block() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return; // Classic WordPress without blocks.
	}

	register_block_type(
		BCRUX_PATH . 'blocks/breadcrumbs',
		array(
			'render_callback' => 'bcrux_render_block',
		)
	);
}
add_action( 'init', 'bcrux_register_block', 10 );

/**
 * Render callback for the Gutenberg block.
 *
 * @param array $attributes Block attributes.
 * @return string Rendered HTML.
 */
function bcrux_render_block( $attributes ) {
	$attributes = wp_parse_args(
		(array) $attributes,
		array(
			'homeText'     => __( 'Home', 'breadcrux' ),
			'showHome'     => true,
			'showPostType' => true,
			'showCategory' => true,
			'taxonomySlug' => '',
			'separator'    => '›',
		)
	);

	$separator = sanitize_text_field( $attributes['separator'] );

	$html = BCRUX_Breadcrumb::render(
		array(
			'home_text'      => sanitize_text_field( $attributes['homeText'] ),
			'show_home'      => (bool) $attributes['showHome'],
			'show_post_type' => (bool) $attributes['showPostType'],
			'show_category'  => (bool) $attributes['showCategory'],
			'taxonomy_slug'  => sanitize_key( $attributes['taxonomySlug'] ),
			'separator_html' => '<span class="bcrux-separator">' . esc_html( $separator ) . '</span>',
		)
	);

	if ( '' === $html ) {
		return '';
	}

	// get_block_wrapper_attributes() applies the block's color/align/typography supports.
	$wrapper = function_exists( 'get_block_wrapper_attributes' ) ? get_block_wrapper_attributes() : '';

	return '<div ' . $wrapper . '>' . wp_kses( $html, BCRUX_Breadcrumb::allowed_html() ) . '</div>';
}

/**
 * Register the Elementor widget (works on new and old Elementor).
 *
 * @param mixed $widgets_manager Elementor widgets manager.
 */
function bcrux_register_elementor_widget( $widgets_manager ) {
	$file = BCRUX_PATH . 'widgets/class-bcrux-elementor-widget.php';
	if ( ! file_exists( $file ) ) {
		return;
	}
	require_once $file;

	if ( ! class_exists( 'BCRUX_Elementor_Widget' ) ) {
		return;
	}

	$widget = new \BCRUX_Elementor_Widget();

	if ( method_exists( $widgets_manager, 'register' ) ) {
		$widgets_manager->register( $widget );             // Elementor 3.5+
	} elseif ( method_exists( $widgets_manager, 'register_widget_type' ) ) {
		$widgets_manager->register_widget_type( $widget );  // Older Elementor
	}
}
add_action( 'elementor/widgets/register', 'bcrux_register_elementor_widget' );
add_action( 'elementor/widgets/widgets_registered', 'bcrux_register_elementor_widget' );
