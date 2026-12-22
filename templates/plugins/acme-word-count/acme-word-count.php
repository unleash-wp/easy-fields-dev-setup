<?php
/**
 * Plugin Name: Acme Word Count
 * Description: Adds the option word_count to the textarea field of Easy Fields.
 * Version: 1.0.0
 * License: GPL-2.0-or-later
 *
 * @package easy-fields-dev-setup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'unleashwp_fields_extend_type',
	static function ( $extension, $name ) {
		if ( 'textarea' === $name ) {
			$extension['options']['word_count'] = array( 'type' => 'boolean' );
			$extension['scripts'][]             = 'acme-word-count';
		}
		return $extension;
	},
	10,
	2
);

add_action(
	'init',
	static function () {
		// The script of the type comes first: easy-fields-textarea.
		wp_register_script( 'acme-word-count', plugins_url( 'acme-word-count.js', __FILE__ ), array( 'easy-fields-textarea', 'wp-element', 'wp-hooks', 'wp-i18n' ), '1.0.0', true );
	}
);
