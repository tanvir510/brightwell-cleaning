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

$bw_cards = brightwell_rate_cards();
$bw_table = brightwell_price_rows();
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxxl","bottom":"var:preset|spacing|xxxl"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxxl);padding-bottom:var(--wp--preset--spacing--xxxl)">

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
	<div class="wp-block-group">
		<?php
		/*
		 * The /prices/ page reuses this whole section and already says
		 * "PRICES" in its own page header, so the eyebrow would appear
		 * twice on the one page. The heading below still earns its place.
		 */
		if ( ! is_page( 'prices' ) ) :
			?>
			<!-- wp:paragraph {"className":"bw-eyebrow"} -->
			<p class="bw-eyebrow">Prices</p>
			<!-- /wp:paragraph -->
			<?php
		endif;
		?>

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
							<a href="/contact/?service=<?php echo rawurlencode( $bw_row[2] ); ?>"><?php echo esc_html( brightwell_quote_link_text( $bw_row[0] ) ); ?></a>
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
