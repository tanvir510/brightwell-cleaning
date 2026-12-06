<?php
/**
 * Inline SVG icons.
 *
 * Drawn in the Figma icon style: 24x24 box, 2px stroke, round caps and joins,
 * no fill. Inline rather than an icon font so there is no extra request, no
 * flash of missing glyphs, and the icon inherits the surrounding text colour.
 *
 * @package Brightwell
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The icon paths, keyed by name. Everything else is wrapped around these.
 *
 * @return array<string, string>
 */
function brightwell_icon_paths(): array {
	return array(
		'check'       => '<polyline points="20 6 9 17 4 12"/>',
		'check-circle'=> '<circle cx="12" cy="12" r="9"/><polyline points="16 9.5 10.8 15 8 12.3"/>',
		'shield'      => '<path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6z"/><polyline points="9 12 11 14 15 10"/>',
		'clock'       => '<circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/>',
		'leaf'        => '<path d="M5 19c0-7 5-12 14-12 0 9-5 13-10 13a4 4 0 01-4-4z"/><path d="M5 19c3-3 6-5 10-6.5"/>',
		'pound'       => '<path d="M15.5 7.5A3.5 3.5 0 009 9v3.5H7"/><path d="M7 16.5h10"/><path d="M9 12.5h4.5"/><path d="M9 9v5c0 1.4-.8 2.5-2 2.5"/>',
		'calendar'    => '<rect x="3.5" y="5" width="17" height="15" rx="2.5"/><path d="M3.5 10h17"/><path d="M8 3v4M16 3v4"/>',
		'sparkle'     => '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/><path d="M18.5 15.5l.8 2.2 2.2.8-2.2.8-.8 2.2-.8-2.2-2.2-.8 2.2-.8z"/>',
		'home'        => '<path d="M4 10.5L12 4l8 6.5"/><path d="M6 9.5V20h12V9.5"/><path d="M10 20v-5h4v5"/>',
		'star'        => '<path d="M12 3.5l2.6 5.4 5.9.8-4.3 4.1 1 5.9-5.2-2.8-5.2 2.8 1-5.9L3.5 9.7l5.9-.8z"/>',
		'phone'       => '<path d="M5 4h4l2 5-2.5 1.5a12 12 0 005 5L15 13l5 2v4a1 1 0 01-1.1 1A16 16 0 014 5.1 1 1 0 015 4z"/>',
		'mail'        => '<rect x="3" y="5.5" width="18" height="13" rx="2.5"/><polyline points="3.8 7 12 13 20.2 7"/>',
		'map-pin'     => '<path d="M12 21s7-5.6 7-11a7 7 0 10-14 0c0 5.4 7 11 7 11z"/><circle cx="12" cy="10" r="2.6"/>',
		'arrow-right' => '<line x1="4" y1="12" x2="19" y2="12"/><polyline points="13.5 6.5 20 12 13.5 17.5"/>',
		'users'       => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.2A3.2 3.2 0 0118 11"/><path d="M17.5 14.3A6 6 0 0121 20"/>',
		'key'         => '<circle cx="8" cy="15" r="4"/><path d="M11 12l8-8"/><path d="M16.5 6.5l2 2"/><path d="M14.5 8.5l2 2"/>',
		'spray'       => '<path d="M9 8h5a3 3 0 013 3v9a1 1 0 01-1 1h-7a1 1 0 01-1-1v-9a3 3 0 013-3z" transform="translate(-1 0)"/><path d="M8 8V5h4v3"/><path d="M15 4.5h2M15 7.5h2M16.5 3v3"/>',
		'window'      => '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M12 4v16M4 12h16"/>',
		'iron'        => '<path d="M3 16h12a6 6 0 00-6-6H6a3 3 0 00-3 3z"/><path d="M3 19h14"/><path d="M11 7h4a3 3 0 013 3v2"/>',
		'garden'      => '<path d="M12 21v-7"/><path d="M12 14c0-3 2-5 5-5 0 3-2 5-5 5z"/><path d="M12 14c0-3-2-5-5-5 0 3 2 5 5 5z"/><path d="M8 21h8"/>',
		'carpet'      => '<rect x="3" y="6" width="18" height="12" rx="2"/><path d="M6 9h12M6 12h12M6 15h12"/>',
		'hammer'      => '<path d="M14 6l4 4"/><path d="M11.5 3.5l6 6-2.5 2.5-6-6z"/><path d="M9 9l-5.5 5.5a2 2 0 102.8 2.8L12 12"/>',
		'quote'       => '<path d="M9 7H5.5A2.5 2.5 0 003 9.5v2A2.5 2.5 0 005.5 14H7c0 2-1 3-3 3"/><path d="M19 7h-3.5A2.5 2.5 0 0013 9.5v2a2.5 2.5 0 002.5 2.5H17c0 2-1 3-3 3"/>',
	);
}

/**
 * Render an icon as inline SVG.
 *
 * Decorative by default: aria-hidden, so a screen reader does not announce a
 * shape next to the text it merely illustrates. Pass a $label only when the
 * icon carries meaning no nearby text repeats.
 *
 * @param string $name  Icon name from brightwell_icon_paths().
 * @param string $label Accessible name. Empty means decorative.
 * @param string $class Extra classes.
 */
function brightwell_icon( string $name, string $label = '', string $class = '' ): string {
	$paths = brightwell_icon_paths();

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	$classes = trim( 'bw-icon ' . $class );

	return sprintf(
		'<svg class="%1$s" viewBox="0 0 24 24" %2$s>%3$s%4$s</svg>',
		esc_attr( $classes ),
		'' === $label
			? 'aria-hidden="true" focusable="false"'
			: 'role="img" aria-label="' . esc_attr( $label ) . '"',
		'' === $label ? '' : '<title>' . esc_html( $label ) . '</title>',
		$paths[ $name ]
	);
}

/**
 * A rating of filled and empty stars, with the figure read out once.
 *
 * @param float $rating Out of 5.
 * @param int   $count  Number of reviews.
 */
function brightwell_stars( float $rating = 4.9, int $count = 312 ): string {
	// Round rather than floor: 4.9 out of 5 should not show four stars.
	$full = (int) round( $rating );
	$out  = '<span class="bw-stars">';

	for ( $i = 1; $i <= 5; $i++ ) {
		$out .= sprintf(
			'<span class="bw-stars__star%s" aria-hidden="true">%s</span>',
			$i <= $full ? ' is-filled' : '',
			brightwell_icon( 'star' )
		);
	}

	$out .= sprintf(
		'<span class="screen-reader-text">%s</span></span>',
		esc_html(
			sprintf(
				/* translators: 1: rating out of five, 2: number of reviews. */
				__( 'Rated %1$s out of 5 from %2$s reviews.', 'brightwell' ),
				number_format( $rating, 1 ),
				number_format_i18n( $count )
			)
		)
	);

	return $out;
}
