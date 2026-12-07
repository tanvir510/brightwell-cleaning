<?php
/**
 * The price list, in one place.
 *
 * The home page's price section and the /prices/ page both read this. They
 * used to each carry their own copy, and they had already drifted: a
 * three-seat sofa was £70 in one and £65 in the other. One array means the
 * two pages cannot disagree again, and the client changes a price once.
 *
 * Every price here is a SAMPLE. Real prices come from the client before
 * launch — see TODO-before-launch.md.
 *
 * @package Brightwell
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The three regular-cleaning rate cards.
 *
 * 'service' must match a service page title exactly: it becomes
 * /contact/?service=… and the quote form preselects on the label.
 *
 * @return array<int,array<string,mixed>>
 */
function brightwell_rate_cards(): array {
	return array(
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
}

/**
 * Everything priced per job rather than per hour.
 *
 * Each row is [ label, prices, service page title ].
 *
 * @return array<int,array<int,string>>
 */
function brightwell_price_rows(): array {
	return array(
		array( 'End of tenancy', 'Studio £160 · 1 bed £200 · 2 bed £260 · 3 bed £330 · 4 bed £410', 'End of tenancy cleaning' ),
		array( 'Carpets', 'Bedroom £35 · Living room £45 · Stairs £45 · Rug from £30 (minimum £70)', 'Carpet and upholstery cleaning' ),
		array( 'Upholstery', '2-seater £45 · 3-seater £65 · Corner £95 · Armchair £35 · Dining chair £12 (minimum £60)', 'Carpet and upholstery cleaning' ),
		array( 'Window cleaning', 'Terraced house £18–£25 outside · £35–£45 inside and out, priced per property', 'Window cleaning' ),
		array( 'After builders', '£30 an hour, usually a team of two over two passes', 'After builders cleaning' ),
		array( 'Ironing', '£22 an hour, on its own or added to a regular visit', 'Ironing' ),
		array( 'Gardening', '£28 an hour, clippings taken away', 'Gardening' ),
		array( 'Eco cleaning kit', 'Add £5 a visit for plant-based products and reusable cloths', 'Regular cleaning' ),
	);
}

/**
 * "Ask for an end of tenancy quote", not "a end of tenancy quote".
 *
 * Only the sound matters, and every label in the price list starts with an
 * ordinary letter, so the five vowels are the whole rule here.
 *
 * @param string $label A row label from brightwell_price_rows().
 * @return string The link text.
 */
function brightwell_quote_link_text( string $label ): string {
	$label   = strtolower( $label );
	$article = in_array( $label[0] ?? '', array( 'a', 'e', 'i', 'o', 'u' ), true ) ? 'an' : 'a';

	/* translators: 1: a/an, 2: the service, lower case. */
	return sprintf( __( 'Ask for %1$s %2$s quote', 'brightwell' ), $article, $label );
}
