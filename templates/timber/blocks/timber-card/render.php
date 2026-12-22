<?php
// Hands the block to views/timber-card.twig. Without Timber the block prints nothing.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! class_exists( Timber\Timber::class ) ) {
	return;
}
Timber\Timber::render(
	'timber-card.twig',
	array(
		'block'   => $block,
		'wrapper' => get_block_wrapper_attributes(),
	)
);
