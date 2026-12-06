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
	 * requires — consent cannot be bundled or pre-ticked. Until Phase 5 the
	 * form hands over to the contact page rather than sitting there dead.
	 */
	?>
	<div class="bw-newsletter" data-bw-form-slot="fluentform-3">
		<div class="bw-newsletter__copy">
			<h2 class="bw-newsletter__title">Cleaning tips, about once a month</h2>
			<p class="bw-newsletter__text">Short, practical and never more than one email a month. No offers you did not ask for, and you can stop at any time.</p>
		</div>

		<form class="bw-newsletter__form" action="/contact/" method="get">
			<input type="hidden" name="interest" value="newsletter">

			<div class="bw-newsletter__row">
				<div>
					<label class="bw-label" for="bw-news-name">First name</label>
					<input class="bw-field" id="bw-news-name" name="name" type="text" autocomplete="given-name">
				</div>
				<div>
					<label class="bw-label" for="bw-news-email">Email address</label>
					<input class="bw-field" id="bw-news-email" name="email" type="email" autocomplete="email" required>
				</div>
			</div>

			<label class="bw-check" for="bw-news-consent">
				<input type="checkbox" id="bw-news-consent" name="consent" value="yes" required>
				<span>Yes, email me cleaning tips. I can unsubscribe at any time. <strong>(required to sign up)</strong></span>
			</label>

			<button class="wp-element-button" type="submit">Sign me up</button>

			<p class="bw-newsletter__small">We store your address and nothing else. See our <a href="/privacy-policy/">privacy policy</a>.</p>
		</form>
	</div>
	<!-- /wp:html -->

</section>
<!-- /wp:group -->
