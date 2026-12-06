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

$bw_map = get_theme_file_uri( '/assets/img/placeholder-map.svg' );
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
				<img src="<?php echo esc_url( $bw_map ); ?>" alt="A map of the area Brightwell covers, from Richmond and Twickenham in the north to Esher and Surbiton in the south, centred on Kingston upon Thames" style="border-radius:24px" width="1200" height="900" loading="lazy" decoding="async"/>
			</figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</section>
<!-- /wp:group -->
