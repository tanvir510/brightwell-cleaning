<?php
/**
 * Structured data: one @graph per page.
 *
 * Rank Math's schema module is switched off (see scripts/php/70-seo.php) and
 * this file emits everything instead. Two reasons. A plugin UI cannot keep the
 * markup in step with the things this site already holds in one place — the
 * prices in inc/prices.php, the coverage in inc/business.php, the trail in
 * inc/breadcrumbs.php — so with the module on, those facts would exist twice
 * and drift. And leaving both on is worse than either: two @graphs describing
 * the same page with different ids is the most common way a site ends up with
 * invalid markup nobody notices.
 *
 * What is deliberately NOT here: aggregateRating and review. The only reviews
 * on this site are the three samples that came with the design, and emitting
 * sample reviews as structured data would be publishing fake reviews in a form
 * built for machines to believe. Under the UK DMCC Act 2024 that is illegal,
 * and a star rating in a search result is exactly the kind of claim the Act is
 * about. They go in only when the client supplies real ones.
 *
 * @package Brightwell
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the schema is rendering content off-screen right now.
 *
 * @param bool|null $set Pass a boolean to change it.
 */
function brightwell_schema_extracting( ?bool $set = null ): bool {
	static $busy = false;

	if ( null !== $set ) {
		$busy = $set;
	}

	return $busy;
}

/**
 * The id of the business node, used as a reference from everything else.
 */
function brightwell_business_id(): string {
	return home_url( '/' ) . '#business';
}

/**
 * The business itself.
 *
 * HouseCleaning is a subtype of LocalBusiness, so one @type covers both.
 *
 * @return array<string, mixed>
 */
function brightwell_schema_business(): array {
	$b     = brightwell_business();
	$areas = brightwell_areas_served();

	$node = array(
		'@type'       => 'HouseCleaning',
		'@id'         => brightwell_business_id(),
		'name'        => $b['name'],
		'description' => $b['description'],
		'url'         => home_url( '/' ),
		'telephone'   => $b['phone'],
		'email'       => $b['email'],
		'foundingDate' => $b['founded'],
		'currenciesAccepted' => $b['currency'],
		/*
		 * The customer pays the cleaner directly after the visit. Saying so
		 * here is not decoration: this site takes no payment, and the schema
		 * should not imply a checkout that does not exist.
		 */
		'paymentAccepted' => 'Cash, bank transfer — paid directly to your cleaner after each visit',
	);

	/*
	 * An address with no street is still worth emitting — the town and region
	 * are true and they are what a local search uses. Inventing a street to
	 * fill the field would point people at somebody else's house.
	 */
	$address = array(
		'@type'           => 'PostalAddress',
		'addressLocality' => $b['locality'],
		'addressRegion'   => $b['region'],
		'addressCountry'  => $b['country'],
	);

	if ( '' !== $b['street'] ) {
		$address['streetAddress'] = $b['street'];
	}
	if ( '' !== $b['postcode'] ) {
		$address['postalCode'] = $b['postcode'];
	}

	$node['address'] = $address;

	$node['openingHoursSpecification'] = array(
		array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => $b['hours']['days'],
			'opens'     => $b['hours']['opens'],
			'closes'    => $b['hours']['close'],
		),
	);

	$served = array();

	foreach ( $areas['towns'] as $town ) {
		$served[] = array(
			'@type' => 'City',
			'name'  => $town,
		);
	}

	foreach ( $areas['postcodes'] as $prefix ) {
		$served[] = array(
			'@type' => 'PostalCodeRangeSpecification',
			'name'  => $prefix,
		);
	}

	$node['areaServed'] = $served;

	$logo = get_theme_mod( 'custom_logo' ) ? wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'full' ) : '';

	if ( $logo ) {
		$node['logo']  = $logo;
		$node['image'] = $logo;
	}

	return $node;
}

/**
 * The site.
 *
 * @return array<string, mixed>
 */
function brightwell_schema_website(): array {
	return array(
		'@type'     => 'WebSite',
		'@id'       => home_url( '/' ) . '#website',
		'url'       => home_url( '/' ),
		'name'      => brightwell_business()['name'],
		'publisher' => array( '@id' => brightwell_business_id() ),
		'inLanguage' => 'en-GB',
		'potentialAction' => array(
			array(
				'@type'  => 'SearchAction',
				'target' => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => home_url( '/?s={search_term_string}' ),
				),
				'query-input' => 'required name=search_term_string',
			),
		),
	);
}

/**
 * The breadcrumb trail, from the same function that draws it on screen.
 *
 * @return array<string, mixed>|null Null when there is no trail to show.
 */
function brightwell_schema_breadcrumbs(): ?array {
	$trail = brightwell_breadcrumb_trail();

	if ( count( $trail ) < 2 ) {
		return null;
	}

	$items = array();
	$pos   = 1;

	foreach ( $trail as $crumb ) {
		$item = array(
			'@type'    => 'ListItem',
			'position' => $pos,
			'name'     => $crumb['name'],
		);

		// The last crumb is the current page and carries no URL, which is
		// what the specification asks for.
		if ( '' !== $crumb['url'] ) {
			$item['item'] = $crumb['url'];
		}

		$items[] = $item;
		++$pos;
	}

	return array(
		'@type'           => 'BreadcrumbList',
		'@id'             => brightwell_current_url() . '#breadcrumbs',
		'itemListElement' => $items,
	);
}

/**
 * The canonical URL of the current request, without query junk.
 */
function brightwell_current_url(): string {
	if ( is_front_page() ) {
		return home_url( '/' );
	}

	if ( is_singular() ) {
		return (string) get_permalink();
	}

	if ( is_category() || is_tag() ) {
		return (string) get_term_link( get_queried_object_id() );
	}

	if ( is_home() ) {
		return (string) get_permalink( (int) get_option( 'page_for_posts' ) );
	}

	return home_url( add_query_arg( array() ) );
}

/**
 * Questions and answers lifted from the page that is being shown.
 *
 * Read from the rendered content rather than from a list in PHP, because
 * Google requires the answer in the markup to be the answer on the page. If
 * the client edits a question in the block editor the structured data follows,
 * and there is no second copy to forget.
 *
 * @param string $content Rendered post content.
 * @return array<int, array<string, mixed>>
 */
function brightwell_schema_faqs( string $content ): array {
	if ( false === strpos( $content, '<details' ) ) {
		return array();
	}

	$dom = new DOMDocument();
	$ok  = @$dom->loadHTML( '<?xml encoding="utf-8" ?><div>' . $content . '</div>', LIBXML_NOERROR | LIBXML_NOWARNING );

	if ( ! $ok ) {
		return array();
	}

	$faqs = array();

	foreach ( $dom->getElementsByTagName( 'details' ) as $details ) {
		$summaries = $details->getElementsByTagName( 'summary' );

		if ( 0 === $summaries->length ) {
			continue;
		}

		$question = trim( (string) $summaries->item( 0 )->textContent );

		// Everything in the details except the summary is the answer.
		$answer = '';

		foreach ( $details->childNodes as $child ) {
			if ( $child instanceof DOMElement && 'summary' === $child->tagName ) {
				continue;
			}
			$answer .= $dom->saveHTML( $child );
		}

		$answer = trim( wp_strip_all_tags( $answer ) );

		if ( '' === $question || '' === $answer ) {
			continue;
		}

		$faqs[] = array(
			'@type'          => 'Question',
			'name'           => $question,
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $answer,
			),
		);
	}

	return $faqs;
}

/**
 * The whole graph for this request.
 *
 * @return array<string, mixed>
 */
function brightwell_schema_graph(): array {
	$url   = brightwell_current_url();
	$nodes = array( brightwell_schema_business(), brightwell_schema_website() );

	$crumbs = brightwell_schema_breadcrumbs();

	$page = array(
		'@type'      => 'WebPage',
		'@id'        => $url . '#webpage',
		'url'        => $url,
		// wp_get_document_title() returns the title entity-encoded, ready for
		// <title>. JSON-LD is not HTML, so "&#8211;" would reach a search
		// engine literally instead of as a dash.
		'name'       => html_entity_decode( wp_get_document_title(), ENT_QUOTES, 'UTF-8' ),
		'isPartOf'   => array( '@id' => home_url( '/' ) . '#website' ),
		'about'      => array( '@id' => brightwell_business_id() ),
		'inLanguage' => 'en-GB',
	);

	if ( $crumbs ) {
		$page['breadcrumb'] = array( '@id' => $crumbs['@id'] );
		$nodes[]            = $crumbs;
	}

	if ( is_singular() ) {
		$post_id = get_queried_object_id();

		/*
		 * This renders the page content a second time, in wp_head, purely to
		 * read the questions out of it. The flag lets any block that would
		 * rather not run twice sit this one out.
		 */
		brightwell_schema_extracting( true );
		$content = apply_filters( 'the_content', (string) get_post_field( 'post_content', $post_id ) );
		brightwell_schema_extracting( false );

		/*
		 * Only the FAQ page is marked up as an FAQPage. The home page and the
		 * service pages repeat some of the same questions for readers, and
		 * four of the six on the home page are word for word the ones on
		 * /faq/. Marking the same question up twice on one site is duplicate
		 * structured data, and the usual result is that a search engine
		 * trusts neither copy. The answers stay on the page either way: this
		 * decides what is published as machine-readable, not what is said.
		 */
		$faqs = is_page( 'faq' ) ? brightwell_schema_faqs( $content ) : array();

		if ( $faqs ) {
			$nodes[] = array(
				'@type'      => 'FAQPage',
				'@id'        => $url . '#faq',
				'mainEntity' => $faqs,
			);
		}

		if ( has_post_thumbnail( $post_id ) ) {
			$page['primaryImageOfPage'] = array(
				'@type' => 'ImageObject',
				'url'   => (string) get_the_post_thumbnail_url( $post_id, 'full' ),
			);
		}

		if ( is_singular( 'post' ) ) {
			$nodes[] = array(
				'@type'            => 'BlogPosting',
				'@id'              => $url . '#article',
				'headline'         => get_the_title( $post_id ),
				'description'      => get_the_excerpt( $post_id ),
				'datePublished'    => get_the_date( DATE_W3C, $post_id ),
				'dateModified'     => get_the_modified_date( DATE_W3C, $post_id ),
				'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
				'isPartOf'         => array( '@id' => $url . '#webpage' ),
				// The business is the author. Individual cleaners are not
				// bylined on this site and should not be named to a search
				// engine when they are not named to the reader.
				'author'           => array( '@id' => brightwell_business_id() ),
				'publisher'        => array( '@id' => brightwell_business_id() ),
			);
		}

		$service = brightwell_schema_service( $post_id, $url );

		if ( $service ) {
			$nodes[] = $service;
		}
	}

	array_unshift( $nodes, $page );

	return array(
		'@context' => 'https://schema.org',
		'@graph'   => $nodes,
	);
}

/**
 * A Service node, on the pages that are services.
 *
 * A service page is a child of /services/. Its guide price comes from the one
 * price source, so the figure a search engine is told is the figure on the
 * page.
 *
 * @param int    $post_id Current post.
 * @param string $url     Canonical URL.
 * @return array<string, mixed>|null
 */
function brightwell_schema_service( int $post_id, string $url ): ?array {
	$services_page = get_page_by_path( 'services' );

	if ( ! $services_page || (int) get_post_field( 'post_parent', $post_id ) !== $services_page->ID ) {
		return null;
	}

	$areas = brightwell_areas_served();
	$name  = (string) get_the_title( $post_id );

	$node = array(
		'@type'       => 'Service',
		'@id'         => $url . '#service',
		'name'        => $name,
		'description' => wp_strip_all_tags( (string) get_the_excerpt( $post_id ) ),
		'serviceType' => $name,
		'provider'    => array( '@id' => brightwell_business_id() ),
		'areaServed'  => array_map(
			static fn( string $town ): array => array(
				'@type' => 'City',
				'name'  => $town,
			),
			$areas['towns']
		),
	);

	$price = brightwell_schema_service_price( $name );

	if ( null !== $price ) {
		$node['offers'] = array(
			'@type'         => 'Offer',
			'price'         => $price,
			'priceCurrency' => brightwell_business()['currency'],
			'availability'  => 'https://schema.org/InStock',
			'url'           => $url,
			/*
			 * Every price on this site is "from" — the real figure is quoted
			 * per home. A bare `price` would read as a fixed amount, so the
			 * guide figure is published as the lowest of a range with no
			 * upper bound stated.
			 */
			'priceSpecification' => array(
				'@type'         => 'PriceSpecification',
				'minPrice'      => $price,
				'priceCurrency' => brightwell_business()['currency'],
				'valueAddedTaxIncluded' => true,
			),
		);
	}

	return $node;
}

/**
 * The guide price for a service, as a bare number, from the one price source.
 *
 * @param string $name Service page title.
 * @return string|null Null when the service is not priced by a simple figure.
 */
function brightwell_schema_service_price( string $name ): ?string {
	foreach ( brightwell_rate_cards() as $card ) {
		if ( strcasecmp( $card['service'], $name ) === 0 ) {
			return preg_replace( '/[^0-9.]/', '', $card['price'] ) ?: null;
		}
	}

	foreach ( brightwell_price_rows() as $row ) {
		if ( strcasecmp( $row[2], $name ) === 0 ) {
			$figure = preg_replace( '/[^0-9.]/', '', explode( '–', $row[1] )[0] );
			return $figure ?: null;
		}
	}

	return null;
}

/**
 * Print the graph.
 */
function brightwell_print_schema(): void {
	// Nothing useful to say about a search results page or a paginated archive.
	if ( is_search() || is_404() ) {
		return;
	}

	$json = wp_json_encode(
		brightwell_schema_graph(),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
	);

	if ( false === $json ) {
		return;
	}

	echo "\n<script type=\"application/ld+json\">" . $json . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_json_encode output.
}
add_action( 'wp_head', 'brightwell_print_schema', 20 );
