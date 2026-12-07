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
	// A configured Complianz has a banner and needs its stylesheet; an
	// unconfigured one does not. Checked by option rather than by sniffing
	// for one of the plugin's functions: the first version of this guarded on
	// function_exists( 'cmplz_get_cookiebanner_id' ), a name that does not
	// exist, so it returned early every time and the stylesheet kept loading.
	// Lighthouse found it — 301ms of render-blocking for a banner that is
	// never shown.
	if ( get_option( 'cmplz_wizard_completed_once' ) ) {
		return;
	}

	wp_dequeue_style( 'cmplz-general' );
	wp_deregister_style( 'cmplz-general' );
}
add_action( 'wp_enqueue_scripts', 'brightwell_drop_orphan_consent_css', 100 );

/**
 * Only the image that is actually the hero loads eagerly.
 *
 * WordPress leaves the first N images un-lazy on the theory that they are
 * probably above the fold, N being this threshold. The theory needs help here
 * because the two kinds of page put their hero in different places:
 *
 *   - The home page draws its hero in a pattern, as hard-coded markup reading
 *     the theme's built/ folder. WordPress does not count that image, so the
 *     threshold was being spent on the first blog-card thumbnail — most of a
 *     screen below the fold — which then fetched immediately and competed
 *     with the hero for a narrow mobile connection. LCP went out by seconds.
 *     The hero is only 33KB; what delayed it was never its own weight.
 *
 *   - Service pages and posts draw their hero from the featured image, which
 *     IS counted. There the first image is the hero, and a threshold of 0
 *     would lazy-load the very thing the page is waiting to paint.
 *
 * So: nothing eager on the front page, where the hero does not need the
 * allowance, and the usual single allowance everywhere else.
 *
 * @return int
 */
function brightwell_lazy_after_the_hero(): int {
	return is_front_page() ? 0 : 1;
}
add_filter( 'wp_omit_loading_attr_threshold', 'brightwell_lazy_after_the_hero' );

/**
 * Load flatpickr's stylesheet without blocking the first paint.
 *
 * One form on the site has a date field, so the date picker has to work — but
 * its CSS styles a calendar that only appears once somebody clicks into the
 * field, which is many seconds after the page has painted. As a blocking
 * stylesheet in <head> it cost 301ms on every page carrying any form,
 * including the home page, whose form has no date field at all.
 *
 * The media="print" swap is the standard trick: the browser fetches a print
 * stylesheet at low priority without blocking rendering, and the onload
 * handler then promotes it to all media. The <noscript> copy keeps it working
 * with JavaScript off, where a native date input is used anyway.
 *
 * @param string $html   The <link> tag.
 * @param string $handle Style handle.
 * @return string
 */
function brightwell_defer_datepicker_css( string $html, string $handle ): string {
	if ( 'flatpickr' !== $handle || is_admin() ) {
		return $html;
	}

	$deferred = str_replace(
		"media='all'",
		"media='print' onload=\"this.media='all';this.onload=null;\"",
		$html
	);

	// If the markup was not what we expected, leave it alone rather than
	// ship a stylesheet that never loads.
	if ( $deferred === $html ) {
		return $html;
	}

	return $deferred . '<noscript>' . $html . '</noscript>';
}
add_filter( 'style_loader_tag', 'brightwell_defer_datepicker_css', 10, 2 );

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
