<?php
/**
 * Title: Section — all services
 * Slug: brightwell/section-service-links
 * Categories: brightwell-page
 * Description: Links to all eight services. Used on area pages and anywhere a visitor needs to get back to the service list.
 * Inserter: true
 *
 * @package Brightwell
 */

$bw_services = array(
	array( 'regular-cleaning', 'Regular cleaning', 'Weekly or fortnightly, the same cleaner each time.', 'sparkle' ),
	array( 'deep-cleaning', 'Deep and one-off cleaning', 'A top-to-bottom clean when the house has got away from you.', 'spray' ),
	array( 'end-of-tenancy-cleaning', 'End of tenancy cleaning', 'Built around what letting agents actually check.', 'key' ),
	array( 'carpet-upholstery-cleaning', 'Carpet and upholstery', 'Hot water extraction for carpets, rugs and sofas.', 'carpet' ),
	array( 'after-builders-cleaning', 'After builders cleaning', 'Fine dust gets everywhere. This gets it back out.', 'hammer' ),
	array( 'ironing', 'Ironing', 'By the hour, in your home or collected.', 'iron' ),
	array( 'window-cleaning', 'Window cleaning', 'Inside and out, including frames and sills.', 'window' ),
	array( 'gardening', 'Gardening', 'Lawns, hedges, weeding and a general tidy up.', 'garden' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl)">

	<!-- wp:paragraph {"fontSize":"eyebrow","textColor":"accent","className":"bw-eyebrow"} -->
	<p class="bw-eyebrow has-accent-color has-text-color has-eyebrow-font-size">WHAT WE CLEAN</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|lg"}}},"fontSize":"heading-lg"} -->
	<h2 class="wp-block-heading has-heading-lg-font-size" style="margin-bottom:var(--wp--preset--spacing--lg)">Every service we offer</h2>
	<!-- /wp:heading -->

	<!-- wp:html -->
	<ul class="bw-linklist">
		<?php foreach ( $bw_services as $bw_service ) : ?>
			<li class="bw-linklist__item">
				<a class="bw-linklist__link" href="/services/<?php echo esc_attr( $bw_service[0] ); ?>/">
					<span class="bw-linklist__icon" aria-hidden="true"><?php echo brightwell_icon( $bw_service[3] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span>
						<span class="bw-linklist__title"><?php echo esc_html( $bw_service[1] ); ?></span>
						<span class="bw-linklist__note"><?php echo esc_html( $bw_service[2] ); ?></span>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<!-- /wp:html -->

</div>
<!-- /wp:group -->
