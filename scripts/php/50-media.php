<?php
/**
 * Phase 7 — put the built images into the media library.
 *
 * Run through WP-CLI:
 *   wp eval-file /var/www/html/wp-content/brightwell-cli/50-media.php
 *
 * Every featured image on the site is set here, and only here. It used to be
 * done in two other scripts, each importing SVGs of its own, which meant the
 * answer to "where did this image come from?" depended on which script ran
 * last.
 *
 * Idempotent: an attachment is matched on the meta key below, so running it
 * again updates the alt text and re-links the featured image rather than
 * filling the library with copies.
 *
 * @package Brightwell
 */

/*
 * No `declare( strict_types = 1 )` here: wp eval-file wraps the file in its
 * own scope, so the declaration is no longer the first statement and PHP
 * refuses it. The other scripts/php files leave it out for the same reason.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}

require_once ABSPATH . 'wp-admin/includes/image.php';

const BW_MEDIA_KEY = '_brightwell_image_slot';

$theme_dir = get_theme_file_path();
$manifest  = $theme_dir . '/assets/img/manifest.json';

if ( ! file_exists( $manifest ) ) {
	WP_CLI::error( 'No manifest. Run: node scripts/make-images.mjs' );
}

$data   = json_decode( (string) file_get_contents( $manifest ), true ); // phpcs:ignore
$images = $data['images'] ?? array();

if ( ! $images ) {
	WP_CLI::error( 'The manifest has no images in it.' );
}

/**
 * Import one slot's largest rendition, or update the one already there.
 *
 * @param string              $slot  The manifest key.
 * @param array<string,mixed> $entry Its manifest entry.
 * @param string              $dir   The theme directory.
 * @return int The attachment id, or 0 on failure.
 */
function bw_media_attachment( string $slot, array $entry, string $dir ): int {
	$existing = get_posts( array(
		'post_type'      => 'attachment',
		'post_status'    => 'any',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_key'       => BW_MEDIA_KEY,   // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => $slot,          // phpcs:ignore WordPress.DB.SlowDBQuery
	) );

	$alt   = (string) ( $entry['alt'] ?? '' );
	$title = ucfirst( str_replace( '-', ' ', $slot ) );

	if ( $existing ) {
		$id = (int) $existing[0];
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		return $id;
	}

	$renditions = $entry['renditions'] ?? array();
	if ( ! $renditions ) {
		return 0;
	}

	$largest = end( $renditions );
	$source  = $dir . '/assets/img/' . $largest['file'];

	if ( ! file_exists( $source ) ) {
		WP_CLI::warning( "missing file for {$slot}: {$source}" );
		return 0;
	}

	// Copy into uploads rather than attaching the theme file in place: the
	// library must keep working if the theme is ever replaced, and WordPress
	// writes its generated sizes next to the original.
	$uploads = wp_upload_dir();
	$name    = wp_unique_filename( $uploads['path'], $slot . '.webp' );
	$dest    = $uploads['path'] . '/' . $name;

	if ( ! copy( $source, $dest ) ) {
		WP_CLI::warning( "could not copy {$source}" );
		return 0;
	}

	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/webp',
			'post_title'     => $title,
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$dest
	);

	if ( is_wp_error( $id ) || ! $id ) {
		WP_CLI::warning( "could not attach {$slot}" );
		return 0;
	}

	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $dest ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, BW_MEDIA_KEY, $slot );

	return (int) $id;
}

WP_CLI::log( '' );

$ids      = array();
$imported = 0;

foreach ( $images as $slot => $entry ) {
	$id = bw_media_attachment( (string) $slot, $entry, $theme_dir );
	if ( $id ) {
		$ids[ $slot ] = $id;
		++$imported;
	}
}

WP_CLI::log( sprintf( '  %d images in the library', $imported ) );

/*
 * Featured images.
 *
 * The service hero is what the service template's cover block renders, so a
 * service page without one gets a flat colour block and no picture at all.
 */
$service_heroes = array(
	'regular-cleaning'           => 'regular-hero',
	'deep-cleaning'              => 'deep-hero',
	'end-of-tenancy-cleaning'    => 'end-of-tenancy-hero',
	'carpet-upholstery-cleaning' => 'carpet-hero',
	'after-builders-cleaning'    => 'after-builders-hero',
	'ironing'                    => 'ironing-hero',
	'window-cleaning'            => 'windows-hero',
	'gardening'                  => 'garden-hero',
);

$linked  = 0;
$skipped = array();

foreach ( $service_heroes as $slug => $slot ) {
	$page = get_page_by_path( 'services/' . $slug );
	if ( ! $page ) {
		$page = get_page_by_path( $slug );
	}
	if ( ! $page || empty( $ids[ $slot ] ) ) {
		$skipped[] = $slug;
		continue;
	}
	set_post_thumbnail( $page->ID, $ids[ $slot ] );
	++$linked;
}

/*
 * Posts. Every post needs one: the listing at /blog/, the home page's latest
 * posts, the archives and the related-posts row all render the featured image,
 * and a post without one leaves a hole in the grid rather than a smaller card.
 * The single-post template uses it as the banner across the top.
 */
$post_images = array(
	'limescale-kingston-hard-water'             => 'deep',
	'how-often-should-you-have-a-cleaner'       => 'regular',
	// A card wants a card image. The -hero variants are the dark, subdued
	// treatment meant to sit under a scrim at the top of a page, and one of
	// them in a light grid looks like a mistake.
	'oven-cleaning-what-works'                  => 'after',
	'end-of-tenancy-what-inventory-clerks-check' => 'end-of-tenancy',
	'giving-your-cleaner-access'                => 'team',
	'pet-hair-what-actually-works'              => 'carpet',
	'cleaning-a-victorian-house'                => 'windows',
	'after-builders-dust-comes-back'            => 'after-builders',
	'what-a-deep-clean-includes'                => 'before',
	'less-plastic-cleaning-cupboard'            => 'garden',
);

foreach ( $post_images as $slug => $slot ) {
	$post = get_page_by_path( $slug, OBJECT, 'post' );
	if ( ! $post || empty( $ids[ $slot ] ) ) {
		$skipped[] = $slug;
		continue;
	}
	set_post_thumbnail( $post->ID, $ids[ $slot ] );
	++$linked;
}

WP_CLI::log( sprintf( '  %d featured images set', $linked ) );

if ( $skipped ) {
	WP_CLI::warning( 'no image or no page for: ' . implode( ', ', $skipped ) );
}

/*
 * Clear out the SVG attachments the earlier phases imported. They are no
 * longer referenced by anything, and leaving them in the library would mean
 * the client picking one by mistake.
 */
$old = get_posts( array(
	'post_type'      => 'attachment',
	'post_status'    => 'any',
	'post_mime_type' => 'image/svg+xml',
	'posts_per_page' => -1,
	'fields'         => 'ids',
) );

foreach ( $old as $old_id ) {
	wp_delete_attachment( (int) $old_id, true );
}

if ( $old ) {
	WP_CLI::log( sprintf( '  %d superseded SVG attachments removed', count( $old ) ) );
}

WP_CLI::success( 'Media imported.' );
