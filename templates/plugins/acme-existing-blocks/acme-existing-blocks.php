<?php
/**
 * Plugin Name: Acme Existing Blocks
 * Description: Adds Easy Fields to blocks you already have, in three ways.
 * Version:     1.0.0
 * License:     GPL-2.0-or-later
 *
 * @package acme-existing-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'acme_existing_blocks_register' );
add_filter( 'register_block_type_args', 'acme_existing_blocks_keep_values', 10, 2 );

/**
 * While Easy Fields is off, a save in the editor would drop the values of attributes WordPress does not know.
 *
 * @param array<string,mixed> $args
 * @return array<string,mixed>
 */
function acme_existing_blocks_keep_values( array $args, string $name ): array {
	// The type each field stores. Case 3 needs none: easy_fields_extend_block() keeps its own copy.
	$fields = array(
		'acme/notice' => array( 'photo' => 'integer', 'more' => 'string' ),
		'acme/member' => array( 'portrait' => 'integer' ),
	);
	if ( function_exists( 'easy_fields_get' ) || ! isset( $fields[ $name ] ) ) {
		return $args;
	}
	foreach ( $fields[ $name ] as $key => $type ) {
		$args['attributes'][ $key ] = array( 'type' => $type );
	}
	return $args;
}

function acme_existing_blocks_register(): void {
	// Case 1: a PHP-only block. 'attributes' stay as they are, so saved posts keep their values.
	register_block_type(
		'acme/notice',
		array(
			'title'           => 'Notice',
			'attributes'      => array(
				'title' => array( 'label' => 'Title', 'type' => 'string', 'default' => 'Good to know' ),
			),
			'supports'        => array( 'autoRegister' => true ),
			'render_callback' => 'acme_existing_blocks_notice',
			// New: only this key, and the output in the render callback.
			'easy_fields'     => array(
				'photo' => array( 'type' => 'image', 'label' => 'Photo' ),
				'more'  => array( 'type' => 'link', 'label' => 'More link' ),
			),
		)
	);

	// Case 2: a folder with block.json. Easy Fields does not read 'easy_fields' from that file.
	register_block_type(
		__DIR__ . '/blocks/member',
		array(
			'edit_mode'   => 'panel',
			'easy_fields' => array(
				'portrait' => array( 'type' => 'image', 'label' => 'Portrait' ),
			),
		)
	);

	// Case 3: a block with its own JavaScript, or a block from another plugin.
	register_block_type( __DIR__ . '/blocks/quote' );
	if ( function_exists( 'easy_fields_extend_block' ) ) {
		easy_fields_extend_block(
			array(
				'extends'     => 'acme/quote',
				'title'       => 'Source',
				'easy_fields' => array(
					'source' => array( 'type' => 'link', 'label' => 'Source', 'with_title' => true ),
				),
			)
		);
	}
}

/**
 * @param array<string,mixed> $attributes
 */
function acme_existing_blocks_notice( array $attributes, string $content, WP_Block $block ): string {
	// The block renders without Easy Fields too, only the new fields are left out.
	$has   = function_exists( 'easy_fields_get' );
	$photo = $has ? (string) easy_fields_get( 'photo', $block, array( 'html' => true ) ) : '';
	$more  = $has ? esc_url( (string) easy_fields_get( 'more', $block ) ) : '';

	return sprintf(
		'<div %1$s>%2$s<p>%3$s</p>%4$s</div>',
		get_block_wrapper_attributes(),
		$photo,
		esc_html( $attributes['title'] ),
		'' === $more ? '' : '<a href="' . $more . '">Read more</a>'
	);
}
