<?php
/**
 * Loads the examples of inc/. Add to your theme's functions.php:
 * require get_stylesheet_directory() . '/functions-easy-fields.php';
 *
 * @package easy-fields-dev-setup
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require __DIR__ . '/inc/shared-fields.php';
require __DIR__ . '/inc/page-fields.php';
require __DIR__ . '/inc/options-page.php';
require __DIR__ . '/inc/extend-button.php';
