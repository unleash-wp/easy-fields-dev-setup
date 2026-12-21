<?php
/**
 * An options page "Site details" with two tabs. The values are options named
 * options_<field>. Only users with manage_options see the page.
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
		if ( ! function_exists( 'easy_fields_register_options_page' ) ) {
			return;
		}
		easy_fields_register_options_page(
			array(
				'page_title' => 'Site details',
				'menu_slug'  => 'acme-site-details',
				'capability' => 'manage_options',
			)
		);
		// Register the page first, then its fields.
		easy_fields_register_options_fields(
			'acme-site-details',
			array(
				'tab_contact'   => array( 'type' => 'tab', 'label' => 'Contact', 'placement' => 'left' ),
				'acme_email'    => array( 'type' => 'email', 'label' => 'Email' ),
				'acme_phone'    => array( 'type' => 'tel', 'label' => 'Phone' ),
				'tab_footer'    => array( 'type' => 'tab', 'label' => 'Footer', 'placement' => 'left' ),
				'acme_logo'     => array( 'type' => 'image', 'label' => 'Footer logo' ),
				'acme_footnote' => array( 'type' => 'string', 'label' => 'Footnote' ),
			)
		);
	}
);
