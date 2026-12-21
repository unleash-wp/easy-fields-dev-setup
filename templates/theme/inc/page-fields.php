<?php
/**
 * A field group for pages, registered in PHP. The values are post meta.
 *
 * @package easy-fields-dev-setup
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	static function () {
		// Without the plugin the group is skipped and the saved values stay.
		if ( ! function_exists( 'easy_fields_register_group' ) ) {
			return;
		}
		easy_fields_register_group(
			'page',
			array(
				'acme_lead'       => array( 'type' => 'textarea', 'label' => 'Lead', 'rows' => 3 ),
				'acme_hero'       => array( 'type' => 'image', 'label' => 'Header image' ),
				'acme_show_title' => array( 'type' => 'true_false', 'label' => 'Show title', 'default' => true ),
			),
			array( 'title' => 'Page header' )
		);
	}
);
