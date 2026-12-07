<?php
/**
 * Title: Home — areas we cover
 * Slug: brightwell/home-areas
 * Categories: brightwell-page
 * Description: The coverage map beside the postcode checker and the town links.
 * Inserter: true
 *
 * @package Brightwell
 */

/*
 * The map's own URL is needed twice, because wp:image stores the src on the
 * element only — but the alt text and the renditions come from the manifest,
 * so there is one place to change either.
 */
$bw_map_data   = brightwell_image_data( 'map' );
$bw_map        = brightwell_image_url( 'map', 1200 );
$bw_map_alt    = $bw_map_data['alt'] ?? '';
$bw_map_srcset = array();
foreach ( $bw_map_data['renditions'] ?? array() as $bw_r ) {
	if ( $bw_r['w'] > 1200 ) {
		continue;
	}
	$bw_map_srcset[] = esc_url( get_theme_file_uri( '/assets/img/' . $bw_r['file'] ) ) . ' ' . (int) $bw_r['w'] . 'w';
}
$bw_map_srcset = implode( ', ', $bw_map_srcset );
?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"ground","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxxl","bottom":"var:preset|spacing|xxxl"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-ground-background-color has-background" style="padding-top:var(--wp--preset--spacing--xxxl);padding-bottom:var(--wp--preset--spacing--xxxl)">

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|xl","left":"var:preset|spacing|xxl"}}}} -->
	<div class="wp-block-columns">

		<!-- wp:column {"width":"48%"} -->
		<div class="wp-block-column" style="flex-basis:48%">
			<!-- wp:paragraph {"className":"bw-eyebrow"} -->
			<p class="bw-eyebrow">Areas we cover</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2,"fontSize":"heading-lg"} -->
			<h2 class="wp-block-heading has-heading-lg-font-size">South-west London and north Surrey</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"body-large"} -->
			<p class="has-muted-color has-text-color has-body-large-font-size">We work within about half an hour of Kingston upon Thames, so cleaners are not stuck in traffic instead of in your home. Check your postcode below.</p>
			<!-- /wp:paragraph -->

			<!-- wp:brightwell/postcode-checker /-->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:image {"sizeSlug":"large","className":"bw-map","style":{"border":{"radius":"24px"}}} -->
			<figure class="wp-block-image size-large has-custom-border bw-map">
				<img src="<?php echo esc_url( $bw_map ); ?>" alt="<?php echo esc_attr( $bw_map_alt ); ?>" srcset="<?php echo esc_attr( $bw_map_srcset ); ?>" sizes="(max-width: 781px) 100vw, 560px" style="border-radius:24px" width="1200" height="900" loading="lazy" decoding="async"/>
			</figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</section>
<!-- /wp:group -->
