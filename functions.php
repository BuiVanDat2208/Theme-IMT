<?php
/**
 * REE M&E Theme Functions
 *
 * @package reeme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'REEME_VERSION', '1.0.0' );
define( 'REEME_DIR', get_template_directory() );
define( 'REEME_URI', get_template_directory_uri() );

/**
 * Theme setup: title tag, thumbnails, HTML5, nav menus.
 */
function reeme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	register_nav_menus( array(
		'primary_drawer' => __( 'Menu Drawer Chính (01-06)', 'reeme' ),
		'footer_nav'     => __( 'Menu Điều Hướng Footer', 'reeme' ),
	) );
}
add_action( 'after_setup_theme', 'reeme_setup' );

/**
 * Enqueue Google Fonts, Embla Carousel, Theme CSS & Vanilla JS.
 */
function reeme_scripts() {
	// Google Fonts: Plus Jakarta Sans & Noto Serif
	wp_enqueue_style(
		'reeme-fonts',
		'https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap',
		array(),
		null
	);

	// Main stylesheet
	wp_enqueue_style(
		'reeme-style',
		REEME_URI . '/assets/css/theme.css',
		array( 'reeme-fonts' ),
		REEME_VERSION
	);

	// Embla Carousel (MIT License, ~7KB, zero dependencies)
	wp_enqueue_script(
		'embla-carousel',
		'https://unpkg.com/embla-carousel@8.5.2/embla-carousel.umd.js',
		array(),
		'8.5.2',
		true
	);

	// Main Vanilla JS
	wp_enqueue_script(
		'reeme-main',
		REEME_URI . '/assets/js/main.js',
		array( 'embla-carousel' ),
		REEME_VERSION,
		true
	);

	// Pass AJAX URL & Nonce to JS
	wp_localize_script( 'reeme-main', 'reemeData', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'reeme_ajax_nonce' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'reeme_scripts' );

/**
 * Load Custom Post Types, Taxonomies, Meta Boxes & AJAX Filters.
 */
require_once REEME_DIR . '/inc/helpers.php';
require_once REEME_DIR . '/inc/cpt.php';
require_once REEME_DIR . '/inc/ajax-filter.php';
require_once REEME_DIR . '/inc/customizer.php';
