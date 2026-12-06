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

/**
 * Register every built block.
 *
 * Blocks are built with @wordpress/scripts into /build. Each block directory
 * holds its own block.json, so registration is a single directory walk and
 * new blocks need no change here.
 */
function brightwell_blocks_register(): void {
	$build = BRIGHTWELL_BLOCKS_DIR . '/build';

	if ( ! is_dir( $build ) ) {
		return;
	}

	// WordPress 6.8+ can register a whole folder of blocks in one call.
	if ( function_exists( 'wp_register_block_types_from_metadata_collection' )
		&& file_exists( $build . '/blocks-manifest.php' ) ) {
		wp_register_block_types_from_metadata_collection( $build, $build . '/blocks-manifest.php' );
		return;
	}

	foreach ( (array) glob( $build . '/*/block.json' ) as $metadata ) {
		register_block_type( dirname( (string) $metadata ) );
	}
}
add_action( 'init', 'brightwell_blocks_register' );
