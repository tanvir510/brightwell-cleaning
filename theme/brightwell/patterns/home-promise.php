<?php
/**
 * Title: Home — promise strip
 * Slug: brightwell/home-promise
 * Categories: brightwell-page
 * Description: Four short promises with icons, directly under the hero.
 * Inserter: true
 *
 * @package Brightwell
 */

$bw_promises = array(
	array( 'shield', 'Vetted and insured', 'Every cleaner is interviewed in person, reference-checked and covered by our public liability insurance.' ),
	array( 'pound',  'A fixed price first', 'You get the price by email before anything is booked in. No hourly surprises at the door.' ),
	array( 'users',  'The same cleaner',    'Regular customers keep the same cleaner, so nobody has to explain the house twice.' ),
	array( 'leaf',   'Eco kit on request',  'Plant-based products and reusable cloths for £5 a visit, if you would rather we used them.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"bw-section--tight","backgroundColor":"ground","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bw-section--tight has-ground-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">

	<!-- wp:html -->
	<ul class="bw-promise">
		<?php foreach ( $bw_promises as $bw_item ) : ?>
			<li class="bw-promise__item">
				<span class="bw-promise__icon"><?php echo brightwell_icon( $bw_item[0] ); // phpcs:ignore ?></span>
				<span class="bw-promise__text">
					<strong><?php echo esc_html( $bw_item[1] ); ?></strong>
					<span><?php echo esc_html( $bw_item[2] ); ?></span>
				</span>
			</li>
		<?php endforeach; ?>
	</ul>
	<!-- /wp:html -->

</section>
<!-- /wp:group -->
