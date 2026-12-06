<?php
/**
 * Title: Section — how it works
 * Slug: brightwell/section-how
 * Categories: brightwell-page
 * Description: The four steps from enquiry to a cleaned home. Enquiry-only: there is no online booking or payment anywhere in this journey.
 * Inserter: true
 *
 * @package Brightwell
 */

$bw_steps = array(
	array( 'quote',    'Tell us about your home',  'Fill in the quote form, or ring us on 020 7946 0321. We ask how many rooms, how often, and anything we should know — pets, keys, parking.' ),
	array( 'pound',    'We send a fixed price',    'By email, within 1 working day. It says exactly what is included and what it costs. Nothing is agreed until you reply.' ),
	array( 'calendar', 'You pick a day',           'Reply to the email with a day that suits. For regular cleans we try to keep the same cleaner and the same slot each week.' ),
	array( 'sparkle',  'We clean, you check',      'Your cleaner works to the checklist you agreed. You pay the cleaner directly after the visit. If anything is missed, tell us within 24 hours and we return free.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"ground","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxxl","bottom":"var:preset|spacing|xxxl"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-ground-background-color has-background" style="padding-top:var(--wp--preset--spacing--xxxl);padding-bottom:var(--wp--preset--spacing--xxxl)">

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"bw-eyebrow"} -->
		<p class="bw-eyebrow">How it works</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2,"fontSize":"heading-lg"} -->
		<h2 class="wp-block-heading has-heading-lg-font-size">Four steps, no surprises</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"textColor":"muted","fontSize":"body-large"} -->
		<p class="has-muted-color has-text-color has-body-large-font-size">You never pay anything online and you are never tied into a contract. Everything is agreed by email first.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:html -->
	<ol class="bw-steps">
		<?php foreach ( $bw_steps as $bw_i => $bw_step ) : ?>
			<li class="bw-steps__item">
				<span class="bw-steps__number" aria-hidden="true"><?php echo esc_html( (string) ( $bw_i + 1 ) ); ?></span>
				<span class="bw-steps__icon"><?php echo brightwell_icon( $bw_step[0] ); // phpcs:ignore ?></span>
				<h3 class="bw-steps__title"><?php echo esc_html( $bw_step[1] ); ?></h3>
				<p class="bw-steps__text"><?php echo esc_html( $bw_step[2] ); ?></p>
			</li>
		<?php endforeach; ?>
	</ol>
	<!-- /wp:html -->

</section>
<!-- /wp:group -->
