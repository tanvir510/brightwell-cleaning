<?php
/**
 * Front-end weight.
 *
 * Everything here is measured by scripts/perf.mjs, and every change below was
 * made because that script reported a number, not because it is a thing people
 * generally do. Run it before and after touching this file.
 *
 * @package Brightwell
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * jQuery, out of the <head>.
 *
 * Fluent Forms depends on jQuery, so every page with an enquiry form on it —
 * which is nearly all of them — was loading 92KB of synchronous JavaScript
 * before the browser was allowed to paint anything. Moving it to the footer
 * takes it off the critical path entirely; the forms still work because
 * Fluent Forms' own scripts are footer scripts already and load after it.
 *
 * jquery-migrate goes altogether. It exists to keep code written for jQuery 1.x
 * working, this site has none, and it was 10KB of the same blocking request.
 */
function brightwell_scripts_to_footer(): void {
	if ( is_admin() ) {
		return;
	}

	wp_scripts()->add_data( 'jquery', 'group', 1 );
	wp_scripts()->add_data( 'jquery-core', 'group', 1 );
	wp_scripts()->add_data( 'jquery-migrate', 'group', 1 );

	wp_deregister_script( 'jquery-migrate' );

	/*
	 * jquery is a dependency-only handle: it pulls in jquery-core and
	 * jquery-migrate. With migrate deregistered the handle has to be
	 * re-declared, or every script that depends on "jquery" silently refuses
	 * to load — which is the kind of fix that looks faster because the forms
	 * have stopped working.
	 */
	wp_deregister_script( 'jquery' );
	wp_register_script( 'jquery', false, array( 'jquery-core' ), null, true );
}
add_action( 'wp_enqueue_scripts', 'brightwell_scripts_to_footer', 100 );

/**
 * Complianz's stylesheet, while there is no banner to style.
 *
 * The plugin ships a render-blocking stylesheet on every page from the moment
 * it is activated. This site sets no cookies and loads nothing from a third
 * party, so no banner is shown and the stylesheet styles nothing.
 *
 * The check is deliberately a live one rather than a flat removal: the day
 * somebody adds analytics and configures the plugin properly, the banner needs
 * its CSS and this stops getting in the way.
 */
function brightwell_drop_orphan_consent_css(): void {
	if ( ! function_exists( 'cmplz_get_cookiebanner_id' ) ) {
		return;
	}

	// A configured Complianz has a banner; an unconfigured one does not.
	if ( get_option( 'cmplz_wizard_completed_once' ) ) {
		return;
	}

	wp_dequeue_style( 'cmplz-general' );
}
add_action( 'wp_enqueue_scripts', 'brightwell_drop_orphan_consent_css', 100 );

/**
 * Core emoji support.
 *
 * WordPress loads a script on every page to replace emoji with images for
 * browsers that have not needed it in a decade. It also adds a DNS prefetch to
 * s.w.org, which is a third-party request this site must not make.
 */
function brightwell_disable_emoji(): void {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'brightwell_disable_emoji' );

/**
 * Drop the resource hints WordPress adds to third-party hosts.
 *
 * s.w.org for emoji is the usual one. The site must make no third-party
 * request at all — scripts/audit.mjs fails the build if it does — and a DNS
 * prefetch is a request.
 *
 * @param string[] $hints Hint URLs.
 * @param string   $type  Relation type.
 * @return string[]
 */
function brightwell_trim_resource_hints( array $hints, string $type ): array {
	if ( 'dns-prefetch' !== $type ) {
		return $hints;
	}

	$home = wp_parse_url( home_url(), PHP_URL_HOST );

	return array_values(
		array_filter(
			$hints,
			static function ( $hint ) use ( $home ) {
				$url = is_array( $hint ) ? ( $hint['href'] ?? '' ) : $hint;
				$host = wp_parse_url( (string) $url, PHP_URL_HOST );

				return ! $host || $host === $home;
			}
		)
	);
}
add_filter( 'wp_resource_hints', 'brightwell_trim_resource_hints', 10, 2 );
