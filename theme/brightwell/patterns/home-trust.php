<?php
/**
 * Title: Home — why Brightwell, with figures
 * Slug: brightwell/home-trust
 * Categories: brightwell-page
 * Description: Four headline figures beside a short piece about how the company works.
 * Inserter: true
 *
 * @package Brightwell
 */

/*
 * SAMPLE FIGURES — these four numbers come from the design, not from the
 * business. They must be replaced with real figures or removed before launch.
 * See TODO-before-launch.md.
 */
$bw_stats = array(
	array( '68%',  'of new customers come from a recommendation' ),
	array( '350+', 'homes cleaned every month' ),
	array( '4.9',  'average review score out of 5' ),
	array( '312',  'reviews from customers' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"ink","textColor":"dark-muted","className":"bw-on-dark","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxxl","bottom":"var:preset|spacing|xxxl"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bw-on-dark has-dark-muted-color has-ink-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--xxxl);padding-bottom:var(--wp--preset--spacing--xxxl)">

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|xl","left":"var:preset|spacing|xxl"}}}} -->
	<div class="wp-block-columns">

		<!-- wp:column {"width":"46%"} -->
		<div class="wp-block-column" style="flex-basis:46%">
			<!-- wp:paragraph {"className":"bw-eyebrow bw-eyebrow--onDark"} -->
			<p class="bw-eyebrow bw-eyebrow--onDark">Why Brightwell</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2,"textColor":"surface","fontSize":"heading-lg"} -->
			<h2 class="wp-block-heading has-surface-color has-text-color has-heading-lg-font-size">A small team that turns up</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>We started in 2014 with two cleaners and a van. We have grown slowly on purpose: everyone who cleans for us is employed, paid above the Real Living Wage, and trained by someone who has done the job themselves.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p>That is the whole trick. Pay people properly, give them the same homes each week, and the cleaning looks after itself. If something is not right, tell us within 24 hours and we will come back and sort it at no charge.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-outline bw-button--onDark"} -->
				<div class="wp-block-button is-style-outline bw-button--onDark"><a class="wp-block-button__link wp-element-button" href="/about/">More about us</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:html -->
			<!-- SAMPLE FIGURES – replace with real numbers before launch -->
			<ul class="bw-stats">
				<?php foreach ( $bw_stats as $bw_stat ) : ?>
					<li class="bw-stats__item">
						<span class="bw-stats__figure"><?php echo esc_html( $bw_stat[0] ); ?></span>
						<span class="bw-stats__label"><?php echo esc_html( $bw_stat[1] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
			<!-- /wp:html -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</section>
<!-- /wp:group -->
