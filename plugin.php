<?php

/**
 * Plugin Name:       X3P0: Dropdown Pages
 * Plugin URI:        https://github.com/x3p0-dev/x3p0-dropdown-pages
 * Description:       Testing.
 * Version:           1.0.0
 * Requires at least: 6.6
 * Requires PHP:      8.0
 * Author:            Justin Tadlock
 * Author URI:        https://justintadlock.com
 * Text Domain:       x3p0-dropdown-pages
 */

declare(strict_types=1);

namespace X3P0\DropdownPages;

# Prevent direct access.
defined('ABSPATH') || exit;

add_action('init', function() {
	$path = __DIR__ . '/public/blocks';

	wp_register_block_types_from_metadata_collection(
		$path,
		"{$path}/manifest.php"
	);
});
