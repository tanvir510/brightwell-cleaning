<?php
/**
 * Title: Home — services grid
 * Slug: brightwell/home-services
 * Categories: brightwell-page
 * Description: The eight services as cards, each with a photograph, a short description, a guide price and a link.
 * Inserter: true
 *
 * @package Brightwell
 */

$bw_services = array(
	array( 'regular-cleaning',           'regular',        'Regular cleaning',             'Weekly or fortnightly, with a checklist you set. Kitchen, bathrooms, floors, dusting and beds changed if you leave the linen out.', 'from £24/hr' ),
	array( 'deep-cleaning',              'deep',           'Deep and one-off cleaning',    'A top-to-bottom clean for when the house has got away from you: inside the oven, behind appliances, skirtings, doors and frames.', 'from £30/hr' ),
	array( 'end-of-tenancy-cleaning',    'end-of-tenancy', 'End of tenancy cleaning',      'A full inventory-standard clean to help you get the deposit back. Fixed price by property size, not by the hour.', 'from £160' ),
	array( 'carpet-upholstery-cleaning', 'carpet',         'Carpet and upholstery',        'Hot water extraction for carpets, rugs and sofas. Most rooms are dry enough to walk on within a few hours.', 'from £35' ),
	array( 'after-builders-cleaning',    'after-builders', 'After builders cleaning',      'Fine dust gets everywhere after work finishes. We clear it room by room, including paint marks and window frames.', 'from £30/hr' ),
	array( 'ironing',                    'ironing',        'Ironing',                      'Add ironing to a regular visit, or book it on its own. Shirts, bedding and school uniforms, hung or folded as you prefer.', 'from £22/hr' ),
	array( 'window-cleaning',            'windows',        'Window cleaning',              'Inside and out, including frames and sills. Pure water poles for anything above the ground floor.', 'ask for a price' ),
	array( 'gardening',                  'garden',         'Gardening',                    'Lawns, hedges, weeding and a general tidy-up. Regular visits through the growing season or a one-off blitz.', 'from £28/hr' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxxl","bottom":"var:preset|spacing|xxxl"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxxl);padding-bottom:var(--wp--preset--spacing--xxxl)">

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":2,"fontSize":"heading-lg"} -->
		<h2 class="wp-block-heading has-heading-lg-font-size">What we clean</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"textColor":"muted","fontSize":"body-large"} -->
		<p class="has-muted-color has-text-color has-body-large-font-size">Eight services, all run by the same small team. Every price below is a guide, includes VAT, and is confirmed in writing before we start.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:html -->
	<ul class="bw-cardgrid bw-cardgrid--4">
		<?php foreach ( $bw_services as $bw_s ) : ?>
			<?php list( $bw_slug, $bw_img, $bw_title, $bw_text, $bw_price ) = $bw_s; ?>
			<li class="bw-card bw-card--hover">
				<a class="bw-card__media" href="/services/<?php echo esc_attr( $bw_slug ); ?>/" tabindex="-1" aria-hidden="true">
					<?php
					/*
					 * alt is empty on purpose: the card's heading is the link
					 * text right below, so a screen reader announcing the
					 * picture too would say the same thing twice. The card is
					 * at most a third of a 1200px container, and full width
					 * below 600px, which is what `sizes` says.
					 */
					echo brightwell_image( $bw_img, array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						'alt'   => '',
						'sizes' => '(max-width: 599px) 100vw, (max-width: 1023px) 50vw, 380px',
						'max'   => 800,
					) );
					?>
				</a>
				<div class="bw-card__body">
					<h3 class="bw-card__title">
						<a href="/services/<?php echo esc_attr( $bw_slug ); ?>/"><?php echo esc_html( $bw_title ); ?></a>
					</h3>
					<p class="bw-card__text"><?php echo esc_html( $bw_text ); ?></p>
					<p class="bw-card__price"><?php echo esc_html( $bw_price ); ?></p>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
	<!-- /wp:html -->

	<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|xl"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--xl)">
		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/services/">Compare all eight services</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

</section>
<!-- /wp:group -->
