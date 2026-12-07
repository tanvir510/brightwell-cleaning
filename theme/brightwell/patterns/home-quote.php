<?php
/**
 * Title: Home — quote section
 * Slug: brightwell/home-quote
 * Categories: brightwell-form
 * Description: Explains what happens after an enquiry and sends people to the quote form on the contact page.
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
			 * A card that leads to the quote form, not the quote form itself.
			 *
			 * This section used to embed [brightwell_form key="quote-full"]:
			 * all twenty-nine fields of it, 2,856px tall, beside a column of
			 * explanation about 400px tall. It made a quarter of the home page
			 * one enormous form with two thousand pixels of empty gutter
			 * running down the side of it, and it put a second copy of the
			 * whole contact page on the home page for anyone who scrolled.
			 *
			 * The short form in the hero is the home page's capture. Somebody
			 * who has read this far wants the detail, and the detail lives on
			 * /contact/ where it has the width to be laid out properly. The
			 * short form cannot be reused here either: it is already on this
			 * page, and two instances of one form mean duplicate input ids,
			 * which is an accessibility failure before it is anything else.
			 */
			?>
			<div class="bw-quote-card bw-quote-card--cta">
				<h3 class="bw-quote-card__title">Get your fixed price</h3>
				<p class="bw-quote-card__note">Six questions about your home, and a written price by email within 1 working day. Nothing to pay now, and no card details are taken.</p>
				<p class="bw-quote-card__action">
					<a class="wp-element-button" href="/contact/">Get a free quote</a>
				</p>
				<p class="bw-quote-card__small">Already know what you need? <a href="/prices/">See our prices</a>.</p>
			</div>
			<!-- /wp:html -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</section>
<!-- /wp:group -->
