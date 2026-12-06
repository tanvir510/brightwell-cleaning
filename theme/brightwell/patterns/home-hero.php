<?php
/**
 * Title: Home — hero with quote card
 * Slug: brightwell/home-hero
 * Categories: brightwell-page
 * Description: Full-width hero: photograph with a dark scrim, rating chip, headline, intro and two buttons, beside a white short-quote card.
 * Inserter: true
 *
 * @package Brightwell
 */

$bw_hero = get_theme_file_uri( '/assets/img/placeholder-hero.svg' );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $bw_hero ); ?>","alt":"A Brightwell cleaner finishing a bright, tidy living room in Kingston upon Thames","dimRatio":100,"gradient":"hero-scrim-side","isDark":true,"minHeight":620,"align":"full","className":"bw-hero","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}}} -->
<div class="wp-block-cover alignfull bw-hero" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl);min-height:620px">
	<span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 wp-block-cover__gradient-background has-background-gradient has-hero-scrim-side-gradient-background"></span>
	<img class="wp-block-cover__image-background" alt="A Brightwell cleaner finishing a bright, tidy living room in Kingston upon Thames" src="<?php echo esc_url( $bw_hero ); ?>" data-object-fit="cover"/>
	<div class="wp-block-cover__inner-container is-layout-constrained wp-block-cover-is-layout-constrained">

		<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|xl","left":"var:preset|spacing|xl"}}}} -->
		<div class="wp-block-columns are-vertically-aligned-center">

			<!-- wp:column {"verticalAlignment":"center","width":"56%","className":"bw-on-dark"} -->
			<div class="wp-block-column is-vertically-aligned-center bw-on-dark" style="flex-basis:56%">

				<!-- wp:html -->
				<p class="bw-chip bw-chip--onDark">
					<?php echo brightwell_stars( 4.9, 312 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>4.9 from 312 reviews</span>
				</p>
				<!-- /wp:html -->

				<!-- wp:heading {"level":1,"textColor":"surface","fontSize":"display"} -->
				<h1 class="wp-block-heading has-surface-color has-text-color has-display-font-size">A cleaner home, without the chasing</h1>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"textColor":"dark-muted","fontSize":"body-large"} -->
				<p class="has-dark-muted-color has-text-color has-body-large-font-size">Family-run since 2014, cleaning homes across south-west London and north Surrey. Tell us about your home and we will send a fixed price by email within 1 working day. No call centre, no pressure.</p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
				<div class="wp-block-buttons">
					<!-- wp:button -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">Get a free quote</a></div>
					<!-- /wp:button -->
					<!-- wp:button {"className":"is-style-outline bw-button--onDark"} -->
					<div class="wp-block-button is-style-outline bw-button--onDark"><a class="wp-block-button__link wp-element-button" href="/prices/">See our prices</a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->

				<!-- wp:html -->
				<ul class="bw-hero__points">
					<li><?php echo brightwell_icon( 'check-circle' ); // phpcs:ignore ?><span>Vetted, insured cleaners</span></li>
					<li><?php echo brightwell_icon( 'check-circle' ); // phpcs:ignore ?><span>The same cleaner each visit</span></li>
					<li><?php echo brightwell_icon( 'check-circle' ); // phpcs:ignore ?><span>No contract, cancel any time</span></li>
				</ul>
				<!-- /wp:html -->

			</div>
			<!-- /wp:column -->

			<!-- wp:column {"verticalAlignment":"center","width":"44%"} -->
			<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%">

				<!-- wp:html -->
				<?php
				/*
				 * PHASE 5 replaces the inner markup of this card with Fluent Forms
				 * form #1 (the short quote). Until then it is a real GET form that
				 * carries the answers over to the full quote form on /contact/, so
				 * nothing on the page is a dead control.
				 */
				?>
				<div class="bw-quote-card">
					<h2 class="bw-quote-card__title">Get a free quote</h2>
					<p class="bw-quote-card__note">Six questions. A fixed price by email within 1 working day.</p>

					<form class="bw-quote-card__form" action="/contact/" method="get">
						<div class="bw-quote-card__row">
							<div>
								<label class="bw-label" for="bw-hero-postcode">Postcode</label>
								<input class="bw-field" id="bw-hero-postcode" name="postcode" type="text" autocomplete="postal-code" placeholder="KT1 2AB" required>
							</div>
							<div>
								<label class="bw-label" for="bw-hero-service">Service</label>
								<select class="bw-field bw-field--select" id="bw-hero-service" name="service">
									<option value="regular-cleaning">Regular cleaning</option>
									<option value="deep-cleaning">Deep or one-off cleaning</option>
									<option value="end-of-tenancy-cleaning">End of tenancy cleaning</option>
									<option value="carpet-upholstery-cleaning">Carpet and upholstery</option>
									<option value="after-builders-cleaning">After builders cleaning</option>
									<option value="ironing">Ironing</option>
									<option value="window-cleaning">Window cleaning</option>
									<option value="gardening">Gardening</option>
								</select>
							</div>
						</div>

						<div class="bw-quote-card__row">
							<div>
								<label class="bw-label" for="bw-hero-bedrooms">Bedrooms</label>
								<select class="bw-field bw-field--select" id="bw-hero-bedrooms" name="bedrooms">
									<option>Studio</option><option>1</option><option>2</option>
									<option>3</option><option>4</option><option>5 or more</option>
								</select>
							</div>
							<div>
								<label class="bw-label" for="bw-hero-bathrooms">Bathrooms</label>
								<select class="bw-field bw-field--select" id="bw-hero-bathrooms" name="bathrooms">
									<option>1</option><option>2</option><option>3</option><option>4 or more</option>
								</select>
							</div>
						</div>

						<div>
							<label class="bw-label" for="bw-hero-email">Email address</label>
							<input class="bw-field" id="bw-hero-email" name="email" type="email" autocomplete="email" placeholder="you@example.co.uk" required>
						</div>

						<div>
							<label class="bw-label" for="bw-hero-phone">Phone number</label>
							<input class="bw-field" id="bw-hero-phone" name="phone" type="tel" autocomplete="tel" placeholder="07700 900123">
						</div>

						<button class="wp-element-button bw-quote-card__submit" type="submit">Get my quote</button>

						<p class="bw-quote-card__small">We only use your details to answer your enquiry. See our <a href="/privacy-policy/">privacy policy</a>.</p>
					</form>
				</div>
				<!-- /wp:html -->

			</div>
			<!-- /wp:column -->

		</div>
		<!-- /wp:columns -->

	</div>
</div>
<!-- /wp:cover -->
