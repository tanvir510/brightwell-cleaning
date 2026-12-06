<?php
/**
 * Title: Home — frequently asked questions
 * Slug: brightwell/home-faq
 * Categories: brightwell-page
 * Description: Six common questions as a core details accordion, so it works with the keyboard and without JavaScript.
 * Inserter: true
 *
 * @package Brightwell
 */

$bw_faqs = array(
	array(
		'Do I need to be home while you clean?',
		'No, and most of our customers are not. You can leave a key with us, fit a key safe, or let the cleaner in and go out. Keys are tagged with a code rather than your address, and signed in and out.',
	),
	array(
		'Do you bring your own products and equipment?',
		'Yes. Cloths, sprays, a mop and a vacuum come with us as standard. If you would rather we used your machine or your products, just say — plenty of people do, especially with wooden floors.',
	),
	array(
		'What if I am not happy with the clean?',
		'Tell us within 24 hours and we will come back and put it right at no charge. We would far rather fix it than have you quietly stop using us.',
	),
	array(
		'How do I pay?',
		'You pay your cleaner directly after each visit, by bank transfer or cash, whichever suits you both. There is nothing to pay on this website and we never ask for card details.',
	),
	array(
		'Am I tied into a contract?',
		'No. Regular cleans carry on until you tell us to stop. We ask for a week&#8217;s notice to cancel a visit so the cleaner does not lose the work at no notice.',
	),
	array(
		'Are you insured?',
		'Yes, we carry public liability insurance and every cleaner is covered by it. We can send the certificate if you would like to see it.',
	),
);
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxxl","bottom":"var:preset|spacing|xxxl"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxxl);padding-bottom:var(--wp--preset--spacing--xxxl)">

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"bw-eyebrow"} -->
		<p class="bw-eyebrow">Questions</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2,"fontSize":"heading-lg"} -->
		<h2 class="wp-block-heading has-heading-lg-font-size">The things people ask first</h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"bw-faq","style":{"spacing":{"blockGap":"var:preset|spacing|xs","margin":{"top":"var:preset|spacing|lg"}}},"layout":{"type":"constrained","contentSize":"860px"}} -->
	<div class="wp-block-group bw-faq" style="margin-top:var(--wp--preset--spacing--lg)">
		<?php foreach ( $bw_faqs as $bw_faq ) : ?>
			<!-- wp:details {"summary":"<?php echo esc_attr( $bw_faq[0] ); ?>"} -->
			<details class="wp-block-details"><summary><?php echo esc_html( $bw_faq[0] ); ?></summary>
				<!-- wp:paragraph -->
				<p><?php echo wp_kses_post( $bw_faq[1] ); ?></p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|lg"}}}} -->
	<p class="has-text-align-center" style="margin-top:var(--wp--preset--spacing--lg)">More questions? <a href="/faq/">Read the full FAQ</a> or <a href="/contact/">ask us directly</a>.</p>
	<!-- /wp:paragraph -->

</section>
<!-- /wp:group -->
