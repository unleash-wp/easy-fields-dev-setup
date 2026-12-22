<?php
/**
 * A field you use in several places, written once. PHP only, no script.
 *
 * @package easy-fields-dev-setup
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * A select with the countries we deliver to.
 *
 * @param array $change Keys to change, for example array( 'label' => 'Ships to' ).
 */
function acme_country_field( array $change = array() ): array {
	return array_merge(
		array(
			'type'       => 'select',
			'label'      => 'Country',
			'choices'    => array(
				'at' => 'Austria',
				'ch' => 'Switzerland',
				'de' => 'Germany',
			),
			'allow_null' => true,
		),
		$change
	);
}
