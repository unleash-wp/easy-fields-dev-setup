<?php
// Timber card: the card block for a Timber theme, with its output in views/timber-card.twig.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'acme/timber-card',
	'title'       => 'Timber card',
	'category'    => 'design',
	'easy_fields' => array(
		'image' => array( 'type' => 'image', 'label' => 'Image', 'size' => 'medium', 'alt_required' => true ),
		'title' => array( 'type' => 'string', 'label' => 'Title' ),
		'url'   => array( 'type' => 'link', 'label' => 'Link' ),
	),
);
