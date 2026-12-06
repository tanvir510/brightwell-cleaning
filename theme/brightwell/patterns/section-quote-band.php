<?php
/**
 * Title: Section — quote band
 * Slug: brightwell/section-quote-band
 * Categories: brightwell-form
 * Description: A slim band carrying the short quote card. Used at the foot of blog posts and anywhere a full call-to-action section would be too heavy.
 * Inserter: true
 *
 * @package Brightwell
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}},"backgroundColor":"accent-tint","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-accent-tint-background-color has-background" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl)">

	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|xl","left":"var:preset|spacing|xxl"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:heading {"level":2,"fontSize":"heading-lg"} -->
			<h2 class="wp-block-heading has-heading-lg-font-size">Want us to do it instead?</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"body-large"} -->
			<p class="has-muted-color has-text-color has-body-large-font-size">Tell us about your home and we will send a fixed price by email within 1 working day. No obligation, no payment online and no card details — you pay your cleaner directly once the work is done.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"440px"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:440px">
			<!-- wp:pattern {"slug":"brightwell/quote-card-short"} /-->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
