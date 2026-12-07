<?php
/**
 * The breadcrumb trail.
 *
 * A dynamic block rather than a pattern. A pattern looked tidier and was
 * wrong: WordPress executes a pattern's PHP file when it registers patterns,
 * which happens on every request whether the pattern is used or not. A block
 * renders only where it is placed.
 *
 * The trail itself lives in the theme, because the structured data needs the
 * same function and that is the theme's job. If the theme is ever swapped the
 * block renders nothing rather than fataling.
 *
 * @package BrightwellBlocks
 */

if ( ! function_exists( 'brightwell_breadcrumbs_html' ) ) {
	return;
}

$bw_trail = brightwell_breadcrumbs_html();

if ( '' === $bw_trail ) {
	return;
}

echo $bw_trail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the theme.
