<?php
/**
 * The business, in one place.
 *
 * The phone number, the email, the hours and the area covered appear in the
 * header, the footer, the contact page, the enquiry emails and the structured
 * data. Before this file they were written out at each of those points, which
 * is how a site ends up telling Google one set of opening hours and the reader
 * another.
 *
 * Everything here is a placeholder until the client confirms it. The values
 * that cannot ship as they stand are listed in TODO-before-launch.md, and the
 * two that would actively mislead — the drama phone number and the missing
 * registered address — are marked below.
 *
 * @package Brightwell
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The facts about the business.
 *
 * @return array<string, mixed>
 */
function brightwell_business(): array {
	static $business = null;

	if ( null !== $business ) {
		return $business;
	}

	$business = array(
		'name'        => 'Brightwell Home Cleaning',
		'legal_name'  => 'Brightwell Home Cleaning Ltd',
		'description' => 'Family-run home cleaning in Kingston upon Thames and south-west London. Regular cleaning, deep cleans, end of tenancy and more, with a fixed price agreed before anyone sets foot in your home.',
		'founded'     => '2014',

		// TODO: an Ofcom drama number, reserved for fiction. Replace at launch.
		'phone'       => '020 7946 0321',
		'phone_link'  => '+442079460321',
		'email'       => 'hello@brightwellcleaning.co.uk',

		/*
		 * TODO: the real registered address. A LocalBusiness with no street
		 * address is weaker in search, and the Companies Act requires the
		 * registered address on the site in any case. Until it exists, the
		 * schema below omits streetAddress rather than inventing one: a
		 * plausible-looking fake address is worse than none, because it would
		 * send people to somebody else's front door.
		 */
		'street'      => '',
		'locality'    => 'Kingston upon Thames',
		'region'      => 'Greater London',
		'postcode'    => '',
		'country'     => 'GB',

		// TODO: confirm. Used by the top bar, the footer and the schema.
		'hours'       => array(
			'days'  => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
			'opens' => '08:00',
			'close' => '18:00',
		),
		'hours_text'  => 'Mon–Fri 8am–6pm',

		'currency'    => 'GBP',
	);

	return $business;
}

/**
 * The places we say we cover.
 *
 * The towns are the area pages; the postcode prefixes are what the checker
 * block tests against. Both are claims about where the business works, so the
 * structured data has to agree with the checker — a visitor told "yes we cover
 * TW11" by the checker and a search engine told otherwise is a contradiction
 * nobody would catch by reading the page.
 *
 * @return array{towns: string[], postcodes: string[]}
 */
function brightwell_areas_served(): array {
	return array(
		'towns'     => array(
			'Kingston upon Thames',
			'Surbiton',
			'New Malden',
			'Wimbledon',
			'Richmond',
			'Twickenham',
			'Teddington',
			'Esher',
		),
		/*
		 * These must match the postcode checker block's own default exactly.
		 * They did not: this list was missing KT7, KT8 and KT10, so the
		 * structured data told search engines the business does not cover
		 * Esher — which is KT10, has its own page, and which the checker
		 * happily says yes to. A visitor and a search engine were being told
		 * different things about the same town.
		 *
		 * scripts/check-coverage.mjs now compares the two on every run.
		 *
		 * TODO: confirm this really is the coverage area.
		 */
		'postcodes' => array(
			'KT1', 'KT2', 'KT3', 'KT4', 'KT5', 'KT6', 'KT7', 'KT8', 'KT10',
			'SW19', 'SW20',
			'TW1', 'TW2', 'TW9', 'TW10', 'TW11', 'TW12',
		),
	);
}
