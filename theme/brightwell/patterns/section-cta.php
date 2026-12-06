<?php
/**
 * Title: Section — closing call to action
 * Slug: brightwell/section-cta
 * Categories: brightwell-page
 * Description: The last thing on the page: one line, the phone number and the quote button.
 * Inserter: true
 *
 * @package Brightwell
 */

?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"accent","textColor":"surface","className":"bw-on-dark bw-cta","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bw-on-dark bw-cta has-surface-color has-accent-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl)">

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|md"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group">

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xxs"}},"layout":{"type":"constrained","contentSize":"620px","justifyContent":"left"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":2,"textColor":"surface","fontSize":"heading-lg"} -->
			<h2 class="wp-block-heading has-surface-color has-text-color has-heading-lg-font-size">Ready for a cleaner home?</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"on-accent-muted","fontSize":"body-large"} -->
			<p class="has-on-accent-muted-color has-text-color has-body-large-font-size">Send us a few details and we will reply with a fixed price within 1 working day. No obligation, and no one will ring you unless you ask.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"backgroundColor":"surface","textColor":"accent"} -->
			<div class="wp-block-button"><a class="wp-block-button__link has-accent-color has-surface-background-color has-text-color has-background wp-element-button" href="/contact/">Get a free quote</a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-outline bw-button--onAccent"} -->
			<div class="wp-block-button is-style-outline bw-button--onAccent"><a class="wp-block-button__link wp-element-button" href="tel:+442079460321">020 7946 0321</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

	</div>
	<!-- /wp:group -->

</section>
<!-- /wp:group -->
