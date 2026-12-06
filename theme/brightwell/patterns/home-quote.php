<?php
/**
 * Title: Home — quote section
 * Slug: brightwell/home-quote
 * Categories: brightwell-form
 * Description: The full quote form section. Phase 5 drops Fluent Forms form 2 into the marked container; until then the section explains the process and sends people to the contact page.
 * Inserter: true
 *
 * @package Brightwell
 */

$bw_next = array(
	array( 'mail',     'A written price',     'We read every enquiry ourselves and reply by email within 1 working day. The price in that email is the price you pay.' ),
	array( 'calendar', 'A day that suits',    'Reply to agree a day. Nothing is held, booked or charged until you have said yes.' ),
	array( 'key',      'Getting in',          'Tell us how you would like us to get in — you let us in, a key safe, or a key held by us and signed out each time.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"accent-tint","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxxl","bottom":"var:preset|spacing|xxxl"}}},"layout":{"type":"constrained"},"anchor":"quote"} -->
<section class="wp-block-group alignfull has-accent-tint-background-color has-background" id="quote" style="padding-top:var(--wp--preset--spacing--xxxl);padding-bottom:var(--wp--preset--spacing--xxxl)">

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|xl","left":"var:preset|spacing|xxl"}}}} -->
	<div class="wp-block-columns">

		<!-- wp:column {"width":"44%"} -->
		<div class="wp-block-column" style="flex-basis:44%">
			<!-- wp:paragraph {"className":"bw-eyebrow"} -->
			<p class="bw-eyebrow">Get a quote</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2,"fontSize":"heading-lg"} -->
			<h2 class="wp-block-heading has-heading-lg-font-size">Tell us about your home</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"body-large"} -->
			<p class="has-muted-color has-text-color has-body-large-font-size">It takes a couple of minutes. The more you tell us, the closer the price will be to the final one.</p>
			<!-- /wp:paragraph -->

			<!-- wp:html -->
			<ul class="bw-nextsteps">
				<?php foreach ( $bw_next as $bw_item ) : ?>
					<li>
						<span class="bw-nextsteps__icon"><?php echo brightwell_icon( $bw_item[0] ); // phpcs:ignore ?></span>
						<span>
							<strong><?php echo esc_html( $bw_item[1] ); ?></strong>
							<span><?php echo esc_html( $bw_item[2] ); ?></span>
						</span>
					</li>
				<?php endforeach; ?>
			</ul>

			<p class="bw-nextsteps__phone">
				<?php echo brightwell_icon( 'phone' ); // phpcs:ignore ?>
				Would rather talk? Ring <a href="tel:+442079460321">020 7946 0321</a>, Monday to Friday, 8am to 6pm.
			</p>
			<!-- /wp:html -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:html -->
			<?php
			/*
			 * The full quote form, referenced by key rather than id so that
			 * rebuilding the forms cannot leave a blank space on the home page.
			 */
			?>
			<div class="bw-quote-card bw-quote-card--wide">
				<h3 class="bw-quote-card__title">The quote form</h3>
				<p class="bw-quote-card__note">It takes a couple of minutes, and nothing is agreed until you say so.</p>
				<?php echo do_shortcode( '[brightwell_form key="quote-full"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<!-- /wp:html -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</section>
<!-- /wp:group -->
