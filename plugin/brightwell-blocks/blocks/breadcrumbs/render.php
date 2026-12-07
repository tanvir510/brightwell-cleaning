<?php
/**
 * The breadcrumb trail.
 *
 * A dynamic block rather than a pattern. A pattern looked tidier and was
 * wrong: WordPress executes a pattern's PHP file when it registers patterns,
 * which happens on every request whether the pattern is used or not. A block
 * renders only where it is placed.
 *
 * The trail is built in this plugin's inc/breadcrumbs.php, loaded from the
 * plugin bootstrap. It used to live in the theme, which meant this block
 * depended on whichever theme happened to be active — switch the theme and
 * the block quietly rendered nothing. Both halves are in the plugin now, so
 * the only thing a theme decides about breadcrumbs is how they look.
 *
 * @package BrightwellBlocks
 */

$bw_trail = brightwell_breadcrumbs_html();

if ( '' === $bw_trail ) {
	return;
}

// Escaped in brightwell_breadcrumbs_html(): the names go through esc_html and
// the URLs through esc_url.
echo $bw_trail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
