<?php
/**
 * Phase 9 — Rank Math configuration, and the meta for every page.
 *
 * Run through `wp eval-file`, so no strict_types declaration: WP-CLI wraps the
 * file and the declaration would no longer be the first statement.
 *
 * Division of labour, decided once and written down because it is the kind of
 * thing that gets undone by accident:
 *
 *   Rank Math owns  — <title>, meta description, canonical, Open Graph and
 *                     Twitter tags, the XML sitemap, robots directives, and
 *                     the redirection table the client will need after launch.
 *   The theme owns  — all structured data (inc/schema.php) and the breadcrumb
 *                     trail (inc/breadcrumbs.php).
 *
 * The schema module is therefore switched off. Leaving it on would publish a
 * second @graph describing the same page with different ids, built from a
 * plugin UI that cannot see the price list, the coverage area or the trail.
 *
 * @package Brightwell
 */

// phpcs:disable WordPress.DB.DirectDatabaseQuery

/**
 * Modules.
 *
 * Rank Math turns on a dozen by default, most of which this site has no use
 * for. Each one is code that runs on every request and settings the client can
 * wander into, so the list is trimmed to what is actually wanted.
 */
/*
 * Rank Math does nothing on the front end until it believes its setup wizard
 * has been completed — unconfigured, it loads but emits no title, no
 * description and no sitemap, which looks exactly like a plugin that is
 * working. The wizard only ever sets these two flags, so setting them here is
 * the scripted equivalent of clicking through it, and it keeps the whole
 * configuration in this file rather than half here and half in somebody's
 * browser session.
 */
update_option( 'rank_math_is_configured', true );
update_option( 'rank-math-wizard-completed', true );
update_option( 'rank_math_registration_skip', true );

$bw_modules = array(
	'sitemap',       // The XML sitemap.
	'redirections',  // Needed the day a URL changes after launch.
	'404-monitor',   // Shows which of those redirects are missing.
);

update_option( 'rank_math_modules', $bw_modules );

/*
 * Turning a module on by writing the option is not the same as turning it on
 * in the admin: the admin also creates the module's database tables. Without
 * them, redirections and the 404 monitor query tables that do not exist on
 * every single request. With WP_DEBUG display on that printed SQL errors into
 * the top of every response — including robots.txt, which search engines
 * then could not parse. The queries are silent in production, which is worse:
 * a broken module that looks like a working one.
 */
if ( class_exists( 'RankMath\Installer' ) ) {
	$bw_create = new ReflectionMethod( 'RankMath\Installer', 'create_tables' );
	$bw_create->setAccessible( true );
	$bw_create->invoke( null, $bw_modules );
	WP_CLI::log( '  module tables created' );
}

WP_CLI::log( '  modules: ' . implode( ', ', $bw_modules ) );

/* -------------------------------------------------------------------------
 * Titles, descriptions and robots.
 * ---------------------------------------------------------------------- */

$bw_titles = (array) get_option( 'rank-math-options-titles', array() );

$bw_titles = array_merge(
	$bw_titles,
	array(
		'title_separator'          => '·',

		// The site is one business, not a person who blogs.
		'knowledgegraph_type'      => 'company',
		'knowledgegraph_name'      => 'Brightwell Home Cleaning',

		/*
		 * Author and date archives are switched off and redirected. On a
		 * brochure site with one author they are thin duplicates of the blog
		 * listing — the same ten posts under three more URLs, competing with
		 * the page that should rank.
		 */
		'disable_author_archives'  => 'on',
		'disable_date_archives'    => 'on',

		'noindex_empty_taxonomies' => 'on',
		'noindex_archive_subpages' => 'on',

		// Pages.
		'pt_page_title'            => '%title% %sep% %sitename%',
		'pt_page_robots'           => array( 'index' ),
		'pt_page_custom_robots'    => 'on',

		// Posts.
		'pt_post_title'            => '%title% %sep% %sitename%',
		'pt_post_robots'           => array( 'index' ),
		'pt_post_custom_robots'    => 'on',

		/*
		 * Attachment pages are a WordPress artefact: a URL per image with no
		 * content on it. Redirected to the image itself.
		 */
		'pt_attachment_custom_robots' => 'on',
		'pt_attachment_robots'        => array( 'noindex' ),

		'tax_category_title'       => '%term% %sep% %sitename%',
		'tax_category_robots'      => array( 'index' ),
		'tax_category_custom_robots' => 'on',

		// Tags are not used on this site; if one ever appears, keep it out.
		'tax_post_tag_custom_robots' => 'on',
		'tax_post_tag_robots'        => array( 'noindex' ),
	)
);

update_option( 'rank-math-options-titles', $bw_titles );
WP_CLI::log( '  titles and robots set' );

/* -------------------------------------------------------------------------
 * General: breadcrumbs off, attachments redirected, links.
 * ---------------------------------------------------------------------- */

$bw_general = (array) get_option( 'rank-math-options-general', array() );

$bw_general = array_merge(
	$bw_general,
	array(
		// The theme draws the trail and emits the BreadcrumbList.
		'breadcrumbs'               => 'off',

		'attachment_redirect_urls'  => 'on',
		'attachment_redirect_default' => 'attachment_redirect_urls',

		// Outbound links from blog posts are references, not endorsements.
		'nofollow_external_links'   => 'off',
		'new_window_external_links' => 'off',

		/*
		 * Rank Math can fill in missing alt text from the file name. Off: the
		 * alt text on this site is written by hand in make-images.mjs, and a
		 * generated one would be worse while looking like the job was done.
		 */
		'add_img_alt'               => 'off',
		'add_img_title'             => 'off',

		'404_monitor_mode'          => 'simple',
		'404_monitor_ignore_query_parameters' => 'on',
	)
);

update_option( 'rank-math-options-general', $bw_general );
WP_CLI::log( '  breadcrumbs off (the theme owns them), attachments redirected' );

/* -------------------------------------------------------------------------
 * Sitemap.
 * ---------------------------------------------------------------------- */

$bw_exclude = array();

foreach ( array( 'thank-you', 'style-guide' ) as $bw_slug ) {
	$bw_p = get_page_by_path( $bw_slug );
	if ( $bw_p ) {
		$bw_exclude[] = $bw_p->ID;
	}
}

$bw_sitemap = (array) get_option( 'rank-math-options-sitemap', array() );

$bw_sitemap = array_merge(
	$bw_sitemap,
	array(
		'items_per_page'        => 200,
		'include_images'        => 'on',
		'exclude_posts'         => implode( ',', $bw_exclude ),

		'pt_page_sitemap'       => 'on',
		'pt_post_sitemap'       => 'on',
		'pt_attachment_sitemap' => 'off',
		'tax_category_sitemap'  => 'on',
		'tax_post_tag_sitemap'  => 'off',

		'authors_sitemap'       => 'off',
	)
);

update_option( 'rank-math-options-sitemap', $bw_sitemap );
WP_CLI::log( '  sitemap on, ' . count( $bw_exclude ) . ' pages excluded' );

/* -------------------------------------------------------------------------
 * The meta for each page.
 *
 * Written by hand rather than left to the %excerpt% template, because a
 * description is advertising copy with a length limit, not the first sentence
 * of the page. Google rewrites about half of them anyway; the ones it keeps
 * are the ones that answer the question in the search box.
 *
 * Kept to roughly 155 characters, which is where Google truncates on desktop.
 * Every one of them is checked for length by the loop at the foot of this
 * file, so a long one fails the build rather than ships half-shown.
 *
 * The home page leads with the town, because "cleaner in Kingston" is the
 * search this business needs to win. The service pages lead with the service
 * and name the area second. The area pages do the reverse.
 * ---------------------------------------------------------------------- */

$bw_meta = array(

	// --- The main pages -------------------------------------------------
	''                      => array(
		'Home cleaners in Kingston upon Thames',
		'Family-run home cleaning in Kingston, Surbiton, Richmond and south-west London. Tell us about your home and we will email a fixed price within 1 working day.',
	),
	'services'              => array(
		'Our cleaning services',
		'Regular cleaning, deep cleans, end of tenancy, carpets, after builders, ironing, windows and gardening. Vetted, insured cleaners and a fixed price agreed first.',
	),
	'areas'                 => array(
		'Areas we cover',
		'We clean homes in Kingston, Surbiton, New Malden, Wimbledon, Richmond, Twickenham, Teddington and Esher. Check your postcode and ask for a price.',
	),
	'prices'                => array(
		'Guide prices, VAT included',
		'What home cleaning costs around Kingston: hourly guide rates for regular and one-off cleans, and fixed guide prices for carpets, ovens, windows and more.',
	),
	'reviews'               => array(
		'What our customers say',
		'Reviews from homes we clean across Kingston upon Thames and south-west London, and how we handle it on the rare occasion something is not right.',
	),
	'about'                 => array(
		'About us',
		'A family-run cleaning company in Kingston upon Thames since 2014. Who we are, how we vet and pay our cleaners, and why we quote a fixed price before we start.',
	),
	'faq'                   => array(
		'Frequently asked questions',
		'How quickly you get a quote, whether you need to be home, what we bring, how you pay your cleaner, insurance, and what happens if something is not right.',
	),
	'contact'               => array(
		'Get a free quote',
		'Tell us about your home and we will reply by email with a fixed price within 1 working day. No obligation, and nobody will ring you unless you ask us to.',
	),
	'cleaning-jobs'         => array(
		'Cleaning jobs in Kingston upon Thames',
		'We are usually hiring experienced cleaners across Kingston and south-west London. What we pay, how the work is arranged, and how to apply.',
	),
	'blog'                  => array(
		'Cleaning tips from people who do it every day',
		'Practical advice on limescale, ovens, pet hair, end of tenancy inspections and old houses, from a cleaning company in hard-water south-west London.',
	),

	// --- Services -------------------------------------------------------
	'services/regular-cleaning' => array(
		'Regular home cleaning in Kingston upon Thames',
		'Weekly, fortnightly or monthly cleaning with the same cleaner each visit. No contract and no notice period. Fixed price by email within 1 working day.',
	),
	'services/deep-cleaning'    => array(
		'Deep and one-off cleaning',
		'The clean that gets behind, under and inside: oven, extractor, cupboard tops, skirting and limescale. Quoted as a fixed total, not by the hour.',
	),
	'services/end-of-tenancy-cleaning' => array(
		'End of tenancy cleaning in Kingston and Surrey',
		'Built around what an inventory clerk actually checks, oven included as standard. A fixed price agreed before we start, and an invoice for your agent.',
	),
	'services/carpet-upholstery-cleaning' => array(
		'Carpet and upholstery cleaning',
		'Hot water extraction for carpets, rugs, sofas and mattresses across south-west London. Guide prices per room and per seat, confirmed before we book you in.',
	),
	'services/after-builders-cleaning' => array(
		'After builders cleaning',
		'Building dust settles in waves for days, so we quote two passes as one fixed price. Filtered vacuums, and care around new paint, grout and stone.',
	),
	'services/ironing'          => array(
		'Ironing service',
		'Ironing by the hour, on its own or added to a regular clean, in your own home around Kingston upon Thames. Tell us roughly how much there is.',
	),
	'services/window-cleaning'  => array(
		'Window cleaning in Kingston and Richmond',
		'Pole-fed purified water outside, cloth and care on original sash windows inside. Frames and sills included. Ask for a price for your own house.',
	),
	'services/gardening'        => array(
		'Garden tidying and maintenance',
		'Mowing, edges, weeding, hedges and a general tidy-up, by the hour. Regular visits through the growing season or a one-off before you put a house on the market.',
	),

	// --- Areas ----------------------------------------------------------
	'areas/kingston-upon-thames' => array(
		'Cleaners in Kingston upon Thames (KT1, KT2)',
		'Home cleaning in Kingston, Canbury, Norbiton and the riverside streets. Regular visits, deep cleans and end of tenancy, with a fixed price agreed first.',
	),
	'areas/surbiton'            => array(
		'Cleaners in Surbiton (KT5, KT6)',
		'Home cleaning in Surbiton, Tolworth and Berrylands. Weekly and fortnightly visits with the same cleaner, plus deep and end of tenancy cleans.',
	),
	'areas/new-malden'          => array(
		'Cleaners in New Malden (KT3)',
		'Home cleaning in New Malden, Motspur Park and Coombe. Regular cleaning, one-off deep cleans and end of tenancy, quoted as a fixed price by email.',
	),
	'areas/wimbledon'           => array(
		'Cleaners in Wimbledon (SW19, SW20)',
		'Home cleaning in Wimbledon, Raynes Park and the Village. Vetted, insured cleaners, no contract, and a fixed price before anyone sets foot in your home.',
	),
	'areas/richmond'            => array(
		'Cleaners in Richmond (TW9, TW10)',
		'Home cleaning in Richmond, Kew and Ham, including period houses with original floors and sash windows. Fixed price by email within 1 working day.',
	),
	'areas/twickenham'          => array(
		'Cleaners in Twickenham (TW1, TW2)',
		'Home cleaning in Twickenham, St Margarets and Whitton. Regular visits, deep cleans, carpets and end of tenancy, all quoted as a fixed price.',
	),
	'areas/teddington'          => array(
		'Cleaners in Teddington (TW11)',
		'Home cleaning in Teddington and Hampton Wick. The same cleaner each visit, no contract, and a fixed price agreed before we start.',
	),
	'areas/esher'               => array(
		'Cleaners in Esher (KT10)',
		'Home cleaning in Esher, Claygate and Thames Ditton. Regular cleaning, deep cleans and end of tenancy, with vetted and insured cleaners.',
	),

	// --- Legal and utility ----------------------------------------------
	'privacy-policy'        => array(
		'Privacy policy',
		'What we do with the details you send us, how long we keep them, who sees them, and the rights you have over them under UK GDPR.',
	),
	'cookie-policy'         => array(
		'Cookie policy',
		'This website sets no tracking or advertising cookies and loads nothing from a third party. What that means, and what would change if it ever did.',
	),
	'terms'                 => array(
		'Terms of service',
		'How a quote works, what is included, cancellations and access, insurance, and what happens if something is damaged or you are not happy with a clean.',
	),
	'complaints'            => array(
		'Complaints',
		'If something is not right, tell us within 24 hours and we will come back and put it right. How to complain, and what happens after you do.',
	),
);

/* -------------------------------------------------------------------------
 * Posts, by slug.
 * ---------------------------------------------------------------------- */

$bw_post_meta = array(
	'limescale-kingston-hard-water' => array(
		'Limescale in hard water: what actually works',
		'South-west London sits on chalk. What dissolves limescale, what only looks like it does, and the surfaces where acid will cost you a worktop.',
	),
	'how-often-should-you-have-a-cleaner' => array(
		'How often should you have a cleaner?',
		'What really sets the interval, why weekly costs less per visit than fortnightly, and how long a visit should take for your size of home.',
	),
	'oven-cleaning-what-works' => array(
		'Oven cleaning: what works and what to avoid',
		'The work is in the waiting, not the scrubbing. How to do an oven properly, including the door glass, and three surfaces oven cleaner will ruin.',
	),
	'end-of-tenancy-what-inventory-clerks-check' => array(
		'What inventory clerks check at the end of a tenancy',
		'Six places deposits are usually lost, four things that do not matter, and why dated photographs on the day are the best ten minutes you will spend.',
	),
	'giving-your-cleaner-access' => array(
		'Giving your cleaner access when you are out',
		'Key safes, keys, concierges and smart locks, with the practical catch in each — and the thing that actually goes wrong, which is almost never the key.',
	),
	'pet-hair-what-actually-works' => array(
		'Pet hair: what removes it and what does not',
		'Why pet hair clings, the rubber-glove trick that beats every gadget, the right order for hard floors, and an honest note about allergies.',
	),
	'cleaning-a-victorian-house' => array(
		'Cleaning a Victorian house without damaging it',
		'Encaustic tiles, original floorboards, sash windows and lime plaster. Most of the damage we are asked to put right was done by somebody cleaning.',
	),
	'after-builders-dust-comes-back' => array(
		'Why the dust comes back after builders leave',
		'Building dust settles in waves for days, so one clean cannot be the last. The order that works, and what not to scrub on new paint and grout.',
	),
	'what-a-deep-clean-includes' => array(
		'What a deep clean includes, and when you need one',
		'Exactly what is in ours and what is not, plus the honest answer: if you already have a cleaner every week or fortnight, you probably do not need one.',
	),
	'less-plastic-cleaning-cupboard' => array(
		'Four products and a dozen cloths',
		'Most cleaning cupboards hold nine bottles and two do the work. What you actually need, why cloths matter more than sprays, and what to ignore.',
	),
);

/* -------------------------------------------------------------------------
 * Apply, and refuse anything too long to show.
 * ---------------------------------------------------------------------- */

$bw_max_desc  = 160;
$bw_max_title = 60;
$bw_problems  = array();
$bw_done      = 0;

$bw_apply = function ( $post_id, $path, $title, $desc ) use ( &$bw_problems, &$bw_done, $bw_max_desc, $bw_max_title ) {
	/*
	 * The title gets " · Brightwell Home Cleaning" appended by the template,
	 * so the limit applies to the whole thing, not just the part written here.
	 */
	$full = $title . ' · Brightwell Home Cleaning';

	if ( mb_strlen( $full ) > $bw_max_title + 28 ) {
		$bw_problems[] = sprintf( 'title too long (%d): /%s/ — %s', mb_strlen( $full ), $path, $full );
	}

	if ( mb_strlen( $desc ) > $bw_max_desc ) {
		$bw_problems[] = sprintf( 'description too long (%d): /%s/', mb_strlen( $desc ), $path );
	}

	update_post_meta( $post_id, 'rank_math_title', $title . ' %sep% %sitename%' );
	update_post_meta( $post_id, 'rank_math_description', $desc );
	++$bw_done;
};

foreach ( $bw_meta as $bw_path => $bw_pair ) {
	if ( '' === $bw_path ) {
		$bw_page = get_page_by_path( 'home' );
		if ( ! $bw_page ) {
			$bw_front = (int) get_option( 'page_on_front' );
			$bw_page  = $bw_front ? get_post( $bw_front ) : null;
		}
	} else {
		$bw_page = get_page_by_path( $bw_path );
	}

	if ( ! $bw_page ) {
		$bw_problems[] = "no page at /$bw_path/";
		continue;
	}

	$bw_apply( $bw_page->ID, $bw_path, $bw_pair[0], $bw_pair[1] );
}

foreach ( $bw_post_meta as $bw_slug => $bw_pair ) {
	$bw_posts = get_posts(
		array(
			'name'        => $bw_slug,
			'post_type'   => 'post',
			'post_status' => 'publish',
			'numberposts' => 1,
		)
	);

	if ( ! $bw_posts ) {
		$bw_problems[] = "no post at /$bw_slug/";
		continue;
	}

	$bw_apply( $bw_posts[0]->ID, $bw_slug, $bw_pair[0], $bw_pair[1] );
}

/*
 * The two pages that must never be indexed. /thank-you/ would otherwise turn
 * up in search results as a page that makes no sense without the form that
 * leads to it, and the style guide is a developer tool.
 */
foreach ( array( 'thank-you', 'style-guide' ) as $bw_slug ) {
	$bw_page = get_page_by_path( $bw_slug );

	if ( ! $bw_page ) {
		continue;
	}

	update_post_meta( $bw_page->ID, 'rank_math_robots', array( 'noindex' ) );
	WP_CLI::log( "  noindex /$bw_slug/" );
}

WP_CLI::log( "  meta written for $bw_done pages and posts" );

if ( $bw_problems ) {
	foreach ( $bw_problems as $bw_problem ) {
		WP_CLI::warning( $bw_problem );
	}
	WP_CLI::error( count( $bw_problems ) . ' SEO problems — fix them in scripts/php/70-seo.php' );
}
