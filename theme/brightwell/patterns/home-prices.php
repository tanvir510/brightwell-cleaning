<?php
/**
 * Title: Home — guide prices
 * Slug: brightwell/home-prices
 * Categories: brightwell-page
 * Description: Three regular-cleaning price cards with the middle one marked most popular, plus a table of the other services.
 * Inserter: true
 *
 * @package Brightwell
 */

$bw_cards = array(
	array(
		'name'    => 'Weekly',
		'price'   => '£24',
		'unit'    => '/hr',
		'popular' => false,
		'blurb'   => 'The usual choice for family homes. The house never gets far enough behind to need a deep clean.',
		'points'  => array( 'Minimum visit 2 hours', 'The same cleaner each week', 'Your own checklist', 'Cancel any time' ),
		'service' => 'Regular cleaning',
		'cta'     => 'Ask for a weekly quote',
	),
	array(
		'name'    => 'Fortnightly',
		'price'   => '£26',
		'unit'    => '/hr',
		'popular' => true,
		'blurb'   => 'Enough to stay on top of a flat or a couple\'s home without paying for a visit you do not need.',
		'points'  => array( 'Minimum visit 2 hours', 'The same cleaner each visit', 'Your own checklist', 'Cancel any time' ),
		'service' => 'Regular cleaning',
		'cta'     => 'Ask for a fortnightly quote',
	),
	array(
		'name'    => 'One-off',
		'price'   => '£30',
		'unit'    => '/hr',
		'popular' => false,
		'blurb'   => 'A single visit, for before a party, after guests, or to see how you get on with us.',
		'points'  => array( 'Minimum visit 3 hours', 'No commitment at all', 'Deep-clean tasks available', 'Same price any weekday' ),
		'service' => 'Deep and one-off cleaning',
		'cta'     => 'Ask for a one-off quote',
	),
);

$bw_table = array(
	array( 'End of tenancy', 'Studio £160 · 1 bed £200 · 2 bed £260 · 3 bed £330 · 4 bed £410', 'End of tenancy cleaning' ),
	array( 'Carpets',        'Bedroom £35 · Living room £45 · Stairs £45 · Rug from £30 (minimum £70)', 'Carpet and upholstery cleaning' ),
	array( 'Upholstery',     '2-seater £55 · 3-seater £70 · Corner £95 · Armchair £35 · Dining chair £12 (minimum £60)', 'Carpet and upholstery cleaning' ),
	array( 'Ironing',        '£22 an hour, on its own or added to a regular visit', 'Ironing' ),
	array( 'Gardening',      '£28 an hour', 'Gardening' ),
	array( 'Eco cleaning kit', 'Add £5 a visit for plant-based products and reusable cloths', 'Regular cleaning' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxxl","bottom":"var:preset|spacing|xxxl"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxxl);padding-bottom:var(--wp--preset--spacing--xxxl)">

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"bw-eyebrow"} -->
		<p class="bw-eyebrow">Prices</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2,"fontSize":"heading-lg"} -->
		<h2 class="wp-block-heading has-heading-lg-font-size">Guide prices, VAT included</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"textColor":"muted","fontSize":"body-large"} -->
		<p class="has-muted-color has-text-color has-body-large-font-size">Every figure below is a starting point. Your own price depends on the size of the home and how much there is to do, and we confirm it in writing before anything is agreed.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:html -->
	<ul class="bw-pricegrid">
		<?php foreach ( $bw_cards as $bw_card ) : ?>
			<li class="bw-card bw-pricecard<?php echo $bw_card['popular'] ? ' is-popular' : ''; ?>">
				<div class="bw-card__body">
					<?php if ( $bw_card['popular'] ) : ?>
						<span class="bw-badge">Most popular</span>
					<?php endif; ?>
					<h3 class="bw-pricecard__name"><?php echo esc_html( $bw_card['name'] ); ?></h3>
					<p class="bw-pricecard__price">
						<span class="bw-pricecard__from">from</span>
						<span class="bw-pricecard__figure"><?php echo esc_html( $bw_card['price'] ); ?></span><span class="bw-pricecard__unit"><?php echo esc_html( $bw_card['unit'] ); ?></span>
					</p>
					<p class="bw-pricecard__blurb"><?php echo esc_html( $bw_card['blurb'] ); ?></p>
					<ul class="bw-ticklist">
						<?php foreach ( $bw_card['points'] as $bw_point ) : ?>
							<li><?php echo brightwell_icon( 'check' ); // phpcs:ignore ?><span><?php echo esc_html( $bw_point ); ?></span></li>
						<?php endforeach; ?>
					</ul>
					<a class="wp-element-button bw-pricecard__cta" href="/contact/?service=<?php echo rawurlencode( $bw_card['service'] ); ?>"><?php echo esc_html( $bw_card['cta'] ); ?></a>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>

	<div class="bw-pricetable-wrap">
		<table class="bw-pricetable">
			<caption>Guide prices for our other services. All prices include VAT.</caption>
			<thead>
				<tr><th scope="col">Service</th><th scope="col">Guide price</th><th scope="col"><span class="screen-reader-text">Ask for a quote</span></th></tr>
			</thead>
			<tbody>
				<?php foreach ( $bw_table as $bw_row ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $bw_row[0] ); ?></th>
						<td><?php echo esc_html( $bw_row[1] ); ?></td>
						<td class="bw-pricetable__action">
							<a href="/contact/?service=<?php echo rawurlencode( $bw_row[2] ); ?>">Ask for a <?php echo esc_html( strtolower( $bw_row[0] ) ); ?> quote</a>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<!-- /wp:html -->

	<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"body-small","style":{"spacing":{"margin":{"top":"var:preset|spacing|md"}}}} -->
	<p class="has-text-align-center has-muted-color has-text-color has-body-small-font-size" style="margin-top:var(--wp--preset--spacing--md)">You pay your cleaner directly after each visit. There is nothing to pay online and no card details are ever taken on this website.</p>
	<!-- /wp:paragraph -->

</section>
<!-- /wp:group -->
