<?php
/**
 * Title: Section — reviews
 * Slug: brightwell/section-reviews
 * Categories: brightwell-page
 * Description: A grid of customer reviews. The reviews shipped here are SAMPLES from the design and must be replaced with real Google reviews before launch.
 * Inserter: true
 *
 * @package Brightwell
 */

/*
 * SAMPLE REVIEWS. Under the Digital Markets, Competition and Consumers Act
 * 2024 it is illegal to publish fake reviews in the UK. These three came with
 * the design as placeholders. They must be replaced with real Google reviews,
 * or removed, before this site goes live. No new reviews have been invented.
 */
$bw_reviews = array(
	array( 5, 'They turn up when they say they will, and the kitchen has never looked better. Having the same cleaner every week makes all the difference.', 'Sample name', 'Surbiton' ),
	array( 5, 'We used Brightwell for an end of tenancy clean and got the full deposit back with no argument from the agent. The quote was the price we paid.', 'Sample name', 'New Malden' ),
	array( 5, 'Straightforward to deal with. I asked for the eco kit because of the baby and they just sorted it, no fuss and no upsell.', 'Sample name', 'Teddington' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"accent-tint","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxxl","bottom":"var:preset|spacing|xxxl"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-accent-tint-background-color has-background" style="padding-top:var(--wp--preset--spacing--xxxl);padding-bottom:var(--wp--preset--spacing--xxxl)">

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"bw-eyebrow"} -->
		<p class="bw-eyebrow">Reviews</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2,"fontSize":"heading-lg"} -->
		<h2 class="wp-block-heading has-heading-lg-font-size">What customers say</h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:html -->
	<!-- SAMPLE REVIEWS – replace with Google reviews before launch -->
	<ul class="bw-cardgrid bw-cardgrid--3">
		<?php foreach ( $bw_reviews as $bw_r ) : ?>
			<li class="bw-card bw-review">
				<div class="bw-card__body">
					<?php echo brightwell_stars( (float) $bw_r[0], 312 ); // phpcs:ignore ?>
					<blockquote class="bw-review__quote"><p><?php echo esc_html( $bw_r[1] ); ?></p></blockquote>
					<p class="bw-review__who"><?php echo esc_html( $bw_r[2] ); ?> · <?php echo esc_html( $bw_r[3] ); ?></p>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
	<p class="bw-review__notice">These three reviews are placeholders that came with the design. They are replaced with real Google reviews before this site goes live.</p>
	<!-- /wp:html -->

	<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|lg"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--lg)">
		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/reviews/">Read more reviews</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

</section>
<!-- /wp:group -->
