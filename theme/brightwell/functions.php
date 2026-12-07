<?php
/**
 * Brightwell theme bootstrap.
 *
 * Design tokens are declared in theme.json, not here. This file registers
 * theme supports, the local font loader and the pattern categories.
 *
 * @package Brightwell
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BRIGHTWELL_VERSION', '0.1.0' );
define( 'BRIGHTWELL_DIR', __DIR__ );

require_once __DIR__ . '/inc/icons.php';
require_once __DIR__ . '/inc/business.php';
require_once __DIR__ . '/inc/prices.php';
require_once __DIR__ . '/inc/images.php';
require_once __DIR__ . '/inc/breadcrumbs.php';
require_once __DIR__ . '/inc/schema.php';
require_once __DIR__ . '/inc/performance.php';

/**
 * Theme supports. Most block-theme supports are implied by theme.json;
 * these are the ones that still need declaring in PHP.
 */
function brightwell_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-logo', array(
		'height'      => 48,
		'width'       => 180,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	load_theme_textdomain( 'brightwell', BRIGHTWELL_DIR . '/languages' );

	// The same stylesheet in the editor, so what the client sees is what ships.
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'brightwell_setup' );

/**
 * Front-end styles. Fonts are registered in theme.json and served from
 * /assets/fonts, never from Google's servers (UK GDPR).
 */
function brightwell_enqueue_assets(): void {
	wp_enqueue_style(
		'brightwell-style',
		get_stylesheet_uri(),
		array(),
		BRIGHTWELL_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'brightwell_enqueue_assets' );

/**
 * Pattern categories used by the section patterns in /patterns.
 */
function brightwell_register_pattern_categories(): void {
	register_block_pattern_category( 'brightwell-page', array(
		'label'       => __( 'Brightwell: page sections', 'brightwell' ),
		'description' => __( 'Full-width sections used to build the Brightwell pages.', 'brightwell' ),
	) );
	register_block_pattern_category( 'brightwell-form', array(
		'label'       => __( 'Brightwell: enquiry forms', 'brightwell' ),
		'description' => __( 'Quote and enquiry form sections. The site is enquiry-only.', 'brightwell' ),
	) );
}
add_action( 'init', 'brightwell_register_pattern_categories' );

/**
 * No emoji script and no oEmbed discovery on the front end — both cost
 * requests we do not need and work against the Lighthouse targets.
 */
function brightwell_trim_head(): void {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'init', 'brightwell_trim_head' );

/**
 * The sticky mobile bar is fixed to the bottom of the viewport, so the page
 * needs matching bottom padding or the bar covers the end of the footer.
 * The class is added here rather than hard-coded so the padding only applies
 * when the bar is actually on the page.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function brightwell_body_class( array $classes ): array {
	if ( ! is_admin() ) {
		$classes[] = 'bw-has-sticky-bar';
	}
	return $classes;
}
add_filter( 'body_class', 'brightwell_body_class' );

/**
 * Preload the two font files that are always used above the fold, so the
 * first paint is not held up by a font request. Only the latin subsets are
 * preloaded; latin-ext loads on demand.
 */
function brightwell_preload_fonts(): void {
	$fonts = array(
		'/assets/fonts/space-grotesk-700-latin.woff2',
		'/assets/fonts/inter-400-latin.woff2',
	);

	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( $font ) )
		);
	}
}
add_action( 'wp_head', 'brightwell_preload_fonts', 1 );
