<?php
/**
 * Responsive images, from the manifest that scripts/make-images.mjs writes.
 *
 * Every <img> on the site should come from brightwell_image(). It is the only
 * place that knows the widths that exist, and it is what guarantees the three
 * things that are easy to forget and expensive to miss: a srcset so phones do
 * not download a 2000px file, width and height so the page does not jump
 * while images load, and alt text that was written once and deliberately.
 *
 * @package Brightwell
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The manifest, read once per request.
 *
 * @return array<string,mixed>
 */
function brightwell_image_manifest(): array {
	static $manifest = null;

	if ( null !== $manifest ) {
		return $manifest;
	}

	$file = BRIGHTWELL_DIR . '/assets/img/manifest.json';
	if ( ! file_exists( $file ) ) {
		$manifest = array();
		return $manifest;
	}

	$data     = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$manifest = is_array( $data ) && isset( $data['images'] ) ? $data['images'] : array();

	return $manifest;
}

/**
 * One image's manifest entry, or null when it was never built.
 *
 * @param string $name The image slot, e.g. 'hero' or 'regular-hero'.
 * @return array<string,mixed>|null
 */
function brightwell_image_data( string $name ): ?array {
	$images = brightwell_image_manifest();
	return $images[ $name ] ?? null;
}

/**
 * The URL of one rendition, for a CSS background or a cover block.
 *
 * @param string $name  The image slot.
 * @param int    $width The preferred width; the nearest built one is used.
 * @return string The URL, or '' when the image was never built.
 */
function brightwell_image_url( string $name, int $width = 1600 ): string {
	$data = brightwell_image_data( $name );
	if ( ! $data || empty( $data['renditions'] ) ) {
		return '';
	}

	$best = $data['renditions'][0];
	foreach ( $data['renditions'] as $r ) {
		if ( abs( $r['w'] - $width ) < abs( $best['w'] - $width ) ) {
			$best = $r;
		}
	}

	return get_theme_file_uri( '/assets/img/' . $best['file'] );
}

/**
 * Render a responsive <img>.
 *
 * @param string               $name The image slot, from the manifest.
 * @param array<string,mixed>  $args {
 *     @type string $sizes    The sizes attribute. Required in practice: the
 *                            default of 100vw is only right for a full-width
 *                            image, and getting it wrong makes a phone
 *                            download a desktop-sized file.
 *     @type string $alt      Overrides the manifest's alt text. Pass '' for a
 *                            decorative image.
 *     @type string $class    Classes for the img element.
 *     @type bool   $priority True for the one image above the fold that is
 *                            likely to be the Largest Contentful Paint. It
 *                            then loads eagerly with fetchpriority=high.
 *                            Marking several defeats the point.
 *     @type int    $max      Do not offer renditions wider than this.
 * }
 * @return string The <img> markup, or '' when the image was never built.
 */
function brightwell_image( string $name, array $args = array() ): string {
	$data = brightwell_image_data( $name );

	if ( ! $data || empty( $data['renditions'] ) ) {
		// Silent in production: a missing decorative image should not take the
		// page down. Loud for anyone who can fix it.
		if ( current_user_can( 'edit_posts' ) ) {
			return sprintf(
				'<span class="bw-form-missing">%s</span>',
				esc_html( sprintf(
					/* translators: %s: the image name. */
					__( 'Image "%s" has not been built. Run: node scripts/make-images.mjs', 'brightwell' ),
					$name
				) )
			);
		}
		return '';
	}

	$args = array_merge(
		array(
			'sizes'    => '100vw',
			'alt'      => null,
			'class'    => '',
			'priority' => false,
			'max'      => 0,
		),
		$args
	);

	$renditions = $data['renditions'];
	if ( $args['max'] > 0 ) {
		$kept = array_values( array_filter(
			$renditions,
			static fn( $r ) => $r['w'] <= $args['max']
		) );
		// Never end up with nothing: if every rendition is too wide, the
		// narrowest is still better than no image.
		$renditions = $kept ? $kept : array( $renditions[0] );
	}

	$srcset = array();
	foreach ( $renditions as $r ) {
		$srcset[] = esc_url( get_theme_file_uri( '/assets/img/' . $r['file'] ) ) . ' ' . (int) $r['w'] . 'w';
	}

	// The largest offered rendition is the src, for anything that ignores
	// srcset. Its intrinsic size sets the aspect ratio and stops the layout
	// shifting as the image arrives.
	$largest = end( $renditions );

	$alt = null === $args['alt'] ? (string) ( $data['alt'] ?? '' ) : (string) $args['alt'];

	$attrs = array(
		'src'    => esc_url( get_theme_file_uri( '/assets/img/' . $largest['file'] ) ),
		'srcset' => implode( ', ', $srcset ),
		'sizes'  => $args['sizes'],
		'width'  => (string) (int) $largest['w'],
		'height' => (string) (int) $largest['h'],
		'alt'    => $alt,
	);

	if ( $args['class'] ) {
		$attrs['class'] = $args['class'];
	}

	if ( $args['priority'] ) {
		$attrs['loading']       = 'eager';
		$attrs['fetchpriority'] = 'high';
		$attrs['decoding']      = 'sync';
	} else {
		$attrs['loading']  = 'lazy';
		$attrs['decoding'] = 'async';
	}

	$out = '';
	foreach ( $attrs as $k => $v ) {
		$out .= sprintf( ' %s="%s"', $k, esc_attr( $v ) );
	}

	return '<img' . $out . '>';
}

/**
 * Preload the hero image on the pages that have one.
 *
 * The hero is the Largest Contentful Paint on the home page and on every
 * service page. Without a preload the browser does not discover it until the
 * stylesheet has parsed, which costs most of a second on a phone. imagesrcset
 * is given as well, so the preload fetches the same rendition the <img> will
 * choose rather than a second, larger one.
 */
function brightwell_preload_hero(): void {
	$name = '';

	if ( is_front_page() ) {
		$name = 'hero';
	} elseif ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$map  = array(
			'regular-cleaning'           => 'regular-hero',
			'deep-cleaning'              => 'deep-hero',
			'end-of-tenancy-cleaning'    => 'end-of-tenancy-hero',
			'carpet-upholstery-cleaning' => 'carpet-hero',
			'after-builders-cleaning'    => 'after-builders-hero',
			'ironing'                    => 'ironing-hero',
			'window-cleaning'            => 'windows-hero',
			'gardening'                  => 'garden-hero',
		);
		$name = $map[ $slug ] ?? '';
	}

	if ( ! $name ) {
		return;
	}

	/*
	 * A service page draws its hero from the featured image, so the file the
	 * browser will ask for lives in the media library — not in the theme.
	 * Preloading the theme's copy was worse than preloading nothing: the two
	 * URLs differ, so the browser fetched the theme file, threw it away
	 * unused, and then discovered the real one the slow way. On the gardening
	 * page that left 2.9s of load delay in front of a 25ms download.
	 *
	 * The home page is the other case: its hero is hard-coded markup reading
	 * the theme's built/ folder, so for that one the theme URL is correct.
	 */
	if ( ! is_front_page() ) {
		$thumb_id = get_post_thumbnail_id( get_queried_object_id() );
		if ( $thumb_id ) {
			$src    = wp_get_attachment_image_url( $thumb_id, 'full' );
			$srcset = wp_get_attachment_image_srcset( $thumb_id, 'full' );
			if ( $src ) {
				printf(
					'<link rel="preload" as="image" href="%s"%s imagesizes="100vw" fetchpriority="high">' . "\n",
					esc_url( $src ),
					$srcset ? ' imagesrcset="' . esc_attr( $srcset ) . '"' : ''
				);
				return;
			}
		}
	}

	$data = brightwell_image_data( $name );
	if ( ! $data || empty( $data['renditions'] ) ) {
		return;
	}

	$srcset = array();
	foreach ( $data['renditions'] as $r ) {
		$srcset[] = esc_url( get_theme_file_uri( '/assets/img/' . $r['file'] ) ) . ' ' . (int) $r['w'] . 'w';
	}

	printf(
		'<link rel="preload" as="image" href="%s" imagesrcset="%s" imagesizes="100vw" fetchpriority="high">' . "\n",
		esc_url( brightwell_image_url( $name, 1600 ) ),
		esc_attr( implode( ', ', $srcset ) )
	);
}
add_action( 'wp_head', 'brightwell_preload_hero', 1 );

/**
 * Media library uploads.
 *
 * The sizes the brief asks for, and nothing else. WordPress's own medium_large
 * and 1536/2048 sizes are turned off in functions.php, because every extra size
 * is another file written on upload and another candidate in every srcset.
 */
function brightwell_image_sizes(): void {
	add_image_size( 'brightwell-400', 400, 0, false );
	add_image_size( 'brightwell-800', 800, 0, false );
	add_image_size( 'brightwell-1200', 1200, 0, false );
	add_image_size( 'brightwell-1600', 1600, 0, false );
	add_image_size( 'brightwell-2000', 2000, 0, false );
}
add_action( 'after_setup_theme', 'brightwell_image_sizes' );

/**
 * Write WebP when a JPEG is uploaded.
 *
 * The client will upload photographs from a phone or a camera, which means
 * JPEG. Converting the generated sizes to WebP keeps the site's images
 * consistent without asking anybody to convert anything by hand. The original
 * upload is kept as it was.
 *
 * @param array<string,string> $formats Mime type map.
 * @return array<string,string>
 */
function brightwell_webp_uploads( array $formats ): array {
	$formats['image/jpeg'] = 'image/webp';
	$formats['image/png']  = 'image/webp';
	return $formats;
}
add_filter( 'image_editor_output_format', 'brightwell_webp_uploads' );

/**
 * Stop WordPress generating sizes nothing on this site asks for.
 *
 * Core writes medium_large (768), 1536x1536 and 2048x2048 on every upload,
 * on top of the five registered above. That is three extra files per image,
 * and — worse — three extra candidates in every srcset, so a browser can pick
 * a 1536px file for a 384px card.
 *
 * @param array<string,mixed> $sizes Sizes to generate.
 * @return array<string,mixed>
 */
function brightwell_trim_image_sizes( array $sizes ): array {
	unset( $sizes['medium_large'], $sizes['1536x1536'], $sizes['2048x2048'] );
	return $sizes;
}
add_filter( 'intermediate_image_sizes_advanced', 'brightwell_trim_image_sizes' );
add_filter( 'big_image_size_threshold', static fn() => 2000 );

/**
 * Give the featured image block a `sizes` that matches its slot.
 *
 * Core cannot know how wide the image will be drawn, so it falls back to
 * "as wide as the file", which on a listing card means a phone downloading a
 * 1536px file to paint 384 pixels. The layout is known here, because there
 * are only two places a featured image appears.
 *
 * @param string              $html  The rendered block.
 * @param array<string,mixed> $block The parsed block.
 * @return string
 */
function brightwell_featured_image_sizes( string $html, array $block ): string {
	if ( false === strpos( $html, '<img' ) ) {
		return $html;
	}

	// On a post, the featured image is the article's own wide header. Anywhere
	// else it is a card in a grid: three across, two on a tablet, one on a
	// phone.
	$sizes = is_singular( 'post' )
		? '(max-width: 781px) 100vw, 760px'
		: '(max-width: 599px) 100vw, (max-width: 1023px) 50vw, 380px';

	$replaced = preg_replace( '/\ssizes="[^"]*"/', ' sizes="' . esc_attr( $sizes ) . '"', $html, 1 );

	// If core stopped emitting sizes, add one rather than silently doing
	// nothing — this filter existing is the only reason the card is not
	// downloading a desktop image.
	if ( $replaced === $html ) {
		$replaced = preg_replace( '/<img\s/', '<img sizes="' . esc_attr( $sizes ) . '" ', $html, 1 );
	}

	return (string) $replaced;
}
add_filter( 'render_block_core/post-featured-image', 'brightwell_featured_image_sizes', 10, 2 );
