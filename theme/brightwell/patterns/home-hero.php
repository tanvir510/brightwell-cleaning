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

/*
 * The cover block stores the image URL in its own attribute as well as on the
 * <img>, so both come from the same call. The <img> is written out by hand
 * rather than by brightwell_image(), because a cover block needs its own
 * class and object-fit attribute — but it carries the same srcset, and it is
 * the one image on the page marked high priority, since it is the Largest
 * Contentful Paint.
 */
$bw_hero_url    = brightwell_image_url( 'hero', 2000 );
$bw_hero_data   = brightwell_image_data( 'hero' );
$bw_hero_alt    = $bw_hero_data['alt'] ?? '';
$bw_hero_srcset = array();
foreach ( $bw_hero_data['renditions'] ?? array() as $bw_r ) {
	$bw_hero_srcset[] = esc_url( get_theme_file_uri( '/assets/img/' . $bw_r['file'] ) ) . ' ' . (int) $bw_r['w'] . 'w';
}
$bw_hero_srcset = implode( ', ', $bw_hero_srcset );
$bw_hero_w      = (int) ( $bw_hero_data['width'] ?? 1600 );
$bw_hero_h      = (int) ( $bw_hero_data['height'] ?? 1200 );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $bw_hero_url ); ?>","alt":"<?php echo esc_attr( $bw_hero_alt ); ?>","dimRatio":100,"gradient":"hero-scrim-side","isDark":true,"minHeight":620,"align":"full","className":"bw-hero","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}}} -->
<div class="wp-block-cover alignfull bw-hero" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl);min-height:620px">
	<span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 wp-block-cover__gradient-background has-background-gradient has-hero-scrim-side-gradient-background"></span>
	<img class="wp-block-cover__image-background" alt="<?php echo esc_attr( $bw_hero_alt ); ?>" src="<?php echo esc_url( $bw_hero_url ); ?>" srcset="<?php echo esc_attr( $bw_hero_srcset ); ?>" sizes="100vw" width="<?php echo esc_attr( (string) $bw_hero_w ); ?>" height="<?php echo esc_attr( (string) $bw_hero_h ); ?>" fetchpriority="high" decoding="sync" data-object-fit="cover"/>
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

				<!-- wp:pattern {"slug":"brightwell/quote-card-short"} /-->

			</div>
			<!-- /wp:column -->

		</div>
		<!-- /wp:columns -->

	</div>
</div>
<!-- /wp:cover -->
