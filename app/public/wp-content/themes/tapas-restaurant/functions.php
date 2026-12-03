<?php
/**
 * Tapas Restaurant functions.
 *
 * @package Tapas_Restaurant
 */

defined( 'ABSPATH' ) || exit;

define( 'TAPAS_RESTAURANT_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme setup.
 */
function tapas_restaurant_setup() {
	load_theme_textdomain( 'tapas-restaurant', get_template_directory() . '/languages' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'tapas_restaurant_setup' );

/**
 * Front-end styles. The slider script is only registered here.
 */
function tapas_restaurant_assets() {
	wp_enqueue_style( 'tapas-restaurant', get_stylesheet_uri(), array(), TAPAS_RESTAURANT_VERSION . '.' . filemtime( get_stylesheet_directory() . '/style.css' ) );
	wp_register_script( 'tapas-restaurant-slider', get_theme_file_uri( 'assets/js/slider.js' ), array(), TAPAS_RESTAURANT_VERSION . '.' . filemtime( get_theme_file_path( 'assets/js/slider.js' ) ), array( 'strategy' => 'defer' ) );
	wp_localize_script(
		'tapas-restaurant-slider',
		'tapasRestaurantSlider',
		array(
			'slide' => __( 'Slide', 'tapas-restaurant' ),
			'prev'  => __( 'Previous slide', 'tapas-restaurant' ),
			'next'  => __( 'Next slide', 'tapas-restaurant' ),
			'pause' => __( 'Pause slideshow', 'tapas-restaurant' ),
			'play'  => __( 'Play slideshow', 'tapas-restaurant' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'tapas_restaurant_assets' );

/**
 * Loads the slider script only when a page actually renders the slider.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function tapas_restaurant_slider_script( $block_content, $block ) {
	if ( ! empty( $block['attrs']['className'] ) && preg_match( '/(^|\s)tr-slider(\s|$)/', $block['attrs']['className'] ) ) {
		wp_enqueue_script( 'tapas-restaurant-slider' );
	}
	return $block_content;
}
add_filter( 'render_block_core/group', 'tapas_restaurant_slider_script', 10, 2 );

/**
 * A price with its currency, formatted for the site language.
 *
 * @param float $amount Price.
 * @return string
 */
function tapas_restaurant_price( $amount ) {
	$decimals = ( floor( $amount ) === (float) $amount ) ? 0 : 2;
	/* translators: %s: price amount. Translators can change the currency symbol and where it goes. */
	return sprintf( __( '%s €', 'tapas-restaurant' ), number_format_i18n( $amount, $decimals ) );
}

/**
 * Sample phone number shown in the patterns.
 *
 * @return string
 */
function tapas_restaurant_phone() {
	/* translators: Sample phone number shown in the footer and the "Visit us" section. */
	return __( '+34 600 000 000', 'tapas-restaurant' );
}

/**
 * Pattern category.
 */
function tapas_restaurant_pattern_category() {
	register_block_pattern_category( 'tapas-restaurant', array( 'label' => __( 'Tapas Restaurant', 'tapas-restaurant' ) ) );
}
add_action( 'init', 'tapas_restaurant_pattern_category' );

/**
 * URL of an image shipped with the theme.
 *
 * @param string $file Path inside assets/images.
 * @return string
 */
function tapas_restaurant_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

require get_theme_file_path( 'inc/about.php' );
