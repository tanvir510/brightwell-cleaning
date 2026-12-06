<?php
/**
 * Title: Section — areas we cover (compact)
 * Slug: brightwell/section-areas-compact
 * Categories: brightwell-page
 * Description: A short strip of the towns covered, for service and blog pages where the full map section would be too much.
 * Inserter: true
 *
 * @package Brightwell
 */

$bw_areas = array(
	'Kingston upon Thames' => 'kingston-upon-thames',
	'Surbiton'             => 'surbiton',
	'New Malden'           => 'new-malden',
	'Wimbledon'            => 'wimbledon',
	'Richmond'             => 'richmond',
	'Twickenham'           => 'twickenham',
	'Teddington'           => 'teddington',
	'Esher'                => 'esher',
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}},"backgroundColor":"ground","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-ground-background-color has-background" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl)">

	<!-- wp:paragraph {"fontSize":"eyebrow","textColor":"accent","className":"bw-eyebrow"} -->
	<p class="bw-eyebrow has-accent-color has-text-color has-eyebrow-font-size">WHERE WE WORK</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2,"fontSize":"heading-lg"} -->
	<h2 class="wp-block-heading has-heading-lg-font-size">Towns we cover</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|md"}}},"textColor":"muted"} -->
	<p class="has-muted-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--md)">We work within about half an hour of Kingston upon Thames. If your town is not on this list, send us an enquiry anyway — we often take on work just outside it.</p>
	<!-- /wp:paragraph -->

	<!-- wp:html -->
	<ul class="bw-chips">
		<?php foreach ( $bw_areas as $bw_name => $bw_slug ) : ?>
			<li><a class="bw-chip" href="/areas/<?php echo esc_attr( $bw_slug ); ?>/"><?php echo esc_html( $bw_name ); ?></a></li>
		<?php endforeach; ?>
	</ul>
	<!-- /wp:html -->

</div>
<!-- /wp:group -->
