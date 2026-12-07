<?php
/**
 * Plugin Name:       Brightwell Blocks
 * Plugin URI:        https://brightwellcleaning.co.uk
 * Description:       Custom blocks for the Brightwell Home Cleaning site: hero with quote card, promise strip, service grid, how it works, price cards, before/after slider, reviews grid, areas postcode checker, FAQ accordion, blog cards, newsletter, sticky mobile bar and top bar.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      8.2
 * Author:            Brightwell Home Cleaning
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       brightwell-blocks
 *
 * @package BrightwellBlocks
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BRIGHTWELL_BLOCKS_VERSION', '0.1.0' );
define( 'BRIGHTWELL_BLOCKS_FILE', __FILE__ );
define( 'BRIGHTWELL_BLOCKS_DIR', __DIR__ );

/*
 * The breadcrumb trail. Loaded here rather than from the block's render.php so
 * that the theme's structured data can read it too — render.php only runs
 * where the block is placed, and the BreadcrumbList is built in wp_head,
 * before any block has rendered.
 */
require_once __DIR__ . '/inc/breadcrumbs.php';

/**
 * Register every block.
 *
 * Each block lives in its own folder under /blocks with a block.json, so
 * adding one needs no change here. These are dynamic blocks rendered by PHP
 * with plain-JavaScript editor scripts, so there is no build step to run
 * before the plugin works — the dependencies each editor script needs are
 * declared in its own index.asset.php.
 */
function brightwell_blocks_register(): void {
	foreach ( (array) glob( BRIGHTWELL_BLOCKS_DIR . '/blocks/*/block.json' ) as $metadata ) {
		register_block_type( dirname( (string) $metadata ) );
	}
}
add_action( 'init', 'brightwell_blocks_register' );

/**
 * A category of our own, so the client finds these blocks together instead of
 * hunting through everything core offers.
 *
 * @param array<int, array<string, mixed>> $categories Block categories.
 * @return array<int, array<string, mixed>>
 */
function brightwell_blocks_category( array $categories ): array {
	array_unshift(
		$categories,
		array(
			'slug'  => 'brightwell',
			'title' => __( 'Brightwell', 'brightwell-blocks' ),
			'icon'  => null,
		)
	);
	return $categories;
}
add_filter( 'block_categories_all', 'brightwell_blocks_category' );
