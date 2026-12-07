<?php
/**
 * The breadcrumb trail, once.
 *
 * The trail is read twice: by the brightwell/breadcrumbs block that draws it
 * above the page title, and by the BreadcrumbList in the theme's structured
 * data. Those two must agree — Google treats a BreadcrumbList that does not
 * match the visible trail as misleading markup — so both read this one
 * function, and scripts/check-schema.mjs compares them on every page.
 *
 * It lives in the plugin rather than the theme because the block that renders
 * it does. A theme can be switched off; a page that then shows "this block is
 * unsupported" where its breadcrumbs used to be is a broken page. Keeping the
 * block and the function it needs in the same place means the only thing a
 * theme change can alter is how the trail looks.
 *
 * The dependency therefore runs theme -> plugin, which is the right way round:
 * the theme's schema.php guards with function_exists and emits no
 * BreadcrumbList when the plugin is inactive, so the markup and the page go on
 * agreeing even then.
 *
 * Before any of this, each template carried the trail as hand-written HTML.
 * Every post said "Cleaning tips" whatever category it was in — true of the one
 * post the site had when the markup was written, wrong for seven of the ten it
 * has now. That is the failure mode this file exists to prevent.
 *
 * @package BrightwellBlocks
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The trail for the current request.
 *
 * The current page is the last item and carries no URL: it is where the
 * reader already is, so linking it would be a link to nowhere.
 *
 * @return array<int, array{name: string, url: string}> Ordered, home first.
 */
function brightwell_breadcrumb_trail(): array {
	$trail = array(
		array(
			'name' => 'Home',
			'url'  => home_url( '/' ),
		),
	);

	if ( is_front_page() ) {
		return array();
	}

	if ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		$cat  = $cats ? $cats[0] : null;

		$trail[] = array(
			'name' => 'Blog',
			'url'  => get_permalink( (int) get_option( 'page_for_posts' ) ),
		);

		if ( $cat instanceof WP_Term ) {
			$trail[] = array(
				'name' => $cat->name,
				'url'  => (string) get_category_link( $cat->term_id ),
			);
		}

		$trail[] = array(
			'name' => (string) get_the_title(),
			'url'  => '',
		);

		return $trail;
	}

	if ( is_category() || is_tag() || is_date() || is_author() ) {
		$trail[] = array(
			'name' => 'Blog',
			'url'  => get_permalink( (int) get_option( 'page_for_posts' ) ),
		);
		/*
		 * Not get_the_archive_title(): it builds its prefix inside the
		 * function — "Category: Moving and renting" — and the arguments do
		 * not remove it. A prefix belongs on a heading, not in a breadcrumb,
		 * where the trail already says which part of the site this is.
		 */
		$name = is_category() || is_tag()
			? single_term_title( '', false )
			: wp_strip_all_tags( get_the_archive_title() );

		$trail[] = array(
			'name' => (string) $name,
			'url'  => '',
		);

		return $trail;
	}

	if ( is_search() ) {
		$trail[] = array(
			'name' => 'Search results',
			'url'  => '',
		);

		return $trail;
	}

	if ( is_page() ) {
		/*
		 * Page ancestors give the trail for free, and they are the real
		 * hierarchy: service and area pages are children of /services/ and
		 * /areas/, so the trail follows whatever the client reparents later
		 * rather than whatever was true the day the template was written.
		 */
		$id = get_queried_object_id();

		foreach ( array_reverse( get_post_ancestors( $id ) ) as $ancestor ) {
			$trail[] = array(
				'name' => (string) get_the_title( $ancestor ),
				'url'  => (string) get_permalink( $ancestor ),
			);
		}

		$trail[] = array(
			'name' => (string) get_the_title( $id ),
			'url'  => '',
		);

		return $trail;
	}

	if ( is_home() ) {
		$trail[] = array(
			'name' => (string) get_the_title( (int) get_option( 'page_for_posts' ) ),
			'url'  => '',
		);

		return $trail;
	}

	if ( is_404() ) {
		$trail[] = array(
			'name' => 'Page not found',
			'url'  => '',
		);

		return $trail;
	}

	return $trail;
}

/**
 * The trail as HTML.
 *
 * @return string Empty on the front page, which is the top of the trail.
 */
function brightwell_breadcrumbs_html(): string {
	$trail = brightwell_breadcrumb_trail();

	if ( count( $trail ) < 2 ) {
		return '';
	}

	$items = array();

	foreach ( $trail as $crumb ) {
		$items[] = '' === $crumb['url']
			? '<span aria-current="page">' . esc_html( $crumb['name'] ) . '</span>'
			: '<a href="' . esc_url( $crumb['url'] ) . '">' . esc_html( $crumb['name'] ) . '</a>';
	}

	return '<nav class="bw-crumbs" aria-label="Breadcrumb">'
		. implode( '<span aria-hidden="true">/</span>', $items )
		. '</nav>';
}

/**
 * Whether the trail has already been drawn on this request.
 *
 * @param bool $mark Pass true to record that it has.
 */
function brightwell_breadcrumbs_rendered( bool $mark = false ): bool {
	static $done = false;

	if ( $mark ) {
		$done = true;
	}

	return $done;
}
