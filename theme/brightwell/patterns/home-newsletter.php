<?php
/**
 * Title: Home — newsletter
 * Slug: brightwell/home-newsletter
 * Categories: brightwell-form
 * Description: Email sign-up with a separate, unticked consent box. Phase 5 replaces the form with Fluent Forms form 3, which only stores the address — no mail service is connected.
 * Inserter: true
 *
 * @package Brightwell
 */

?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"ground","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-ground-background-color has-background" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl)">

	<!-- wp:html -->
	<?php
	/*
	 * PHASE 5 replaces this form with Fluent Forms form #3. The consent box is
	 * separate from the sign-up and unticked by default, which is what UK PECR
	 * requires — consent cannot be bundled or pre-ticked. That tick lives in
	 * the Fluent Forms form itself, so it cannot be lost by editing this page.
	 */
	?>
	<div class="bw-newsletter">
		<div class="bw-newsletter__copy">
			<h2 class="bw-newsletter__title">Cleaning tips, about once a month</h2>
			<p class="bw-newsletter__text">Short, practical and never more than one email a month. No offers you did not ask for, and you can stop at any time.</p>
		</div>

		<div class="bw-newsletter__form">
			<?php echo do_shortcode( '[brightwell_form key="newsletter"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
	<!-- /wp:html -->

</section>
<!-- /wp:group -->
