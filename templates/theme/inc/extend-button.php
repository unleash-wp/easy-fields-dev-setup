<?php
/**
 * A field on the core Button block: a short note printed below the button.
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
		if ( ! function_exists( 'easy_fields_extend_block' ) ) {
			return;
		}
		easy_fields_extend_block(
			array(
				'extends'     => 'core/button',
				'easy_fields' => array(
					'acme_note' => array( 'type' => 'string', 'label' => 'Note below the button' ),
				),
			)
		);
	}
);

// The block keeps its own output. The page shows the value only where code reads it.
add_filter(
	'render_block_core/button',
	static function ( $content, $parsed, $block ) {
		if ( ! function_exists( 'easy_fields_get' ) ) {
			return $content;
		}
		$note = (string) easy_fields_get( 'acme_note', $block );
		return '' === $note ? $content : $content . '<small>' . esc_html( $note ) . '</small>';
	},
	10,
	3
);
