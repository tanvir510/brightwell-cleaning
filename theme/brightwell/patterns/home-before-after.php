<?php
/**
 * Title: Home — before and after
 * Slug: brightwell/home-before-after
 * Categories: brightwell-page
 * Description: A single before-and-after pair with a slider, beside a short piece about what a deep clean actually changes.
 * Inserter: true
 *
 * @package Brightwell
 */

// The slider shows both images at the same size, so one rendition each
// is enough; 1200 covers every layout it appears in.
$bw_before = brightwell_image_url( 'before', 1200 );
$bw_after  = brightwell_image_url( 'after', 1200 );
$bw_ba     = brightwell_image_data( 'before' );
$bw_ba_w   = (int) ( $bw_ba['width'] ?? 1200 );
$bw_ba_h   = (int) ( $bw_ba['height'] ?? 800 );
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxxl","bottom":"var:preset|spacing|xxxl"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxxl);padding-bottom:var(--wp--preset--spacing--xxxl)">

	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|xl","left":"var:preset|spacing|xxl"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">

		<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
			<!-- wp:paragraph {"className":"bw-eyebrow"} -->
			<p class="bw-eyebrow">See the difference</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2,"fontSize":"heading-lg"} -->
			<h2 class="wp-block-heading has-heading-lg-font-size">A deep clean, start to finish</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"body-large"} -->
			<p class="has-muted-color has-text-color has-body-large-font-size">Drag the slider to see the same kitchen before and after a one-off deep clean. Three hours, two cleaners, and the oven done by hand.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p>Deep cleans go where a weekly visit does not: inside the oven and the extractor, behind the fridge and the washing machine, the tops of doors, the skirtings and the window frames.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/?service=Deep%20and%20one-off%20cleaning">Ask for a deep clean quote</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:brightwell/before-after {"beforeUrl":"<?php echo esc_url( $bw_before ); ?>","beforeAlt":"A kitchen before cleaning: a greasy hob, crumbs on the worktop and marked cupboard doors","afterUrl":"<?php echo esc_url( $bw_after ); ?>","afterAlt":"The same kitchen after a deep clean: a clear hob, wiped worktops and clean cupboard fronts","imageWidth":<?php echo (int) $bw_ba_w; ?>,"imageHeight":<?php echo (int) $bw_ba_h; ?>,"startAt":50} /-->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</section>
<!-- /wp:group -->
