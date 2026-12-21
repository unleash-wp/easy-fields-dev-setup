<?php
// Profile: many field types in tabs, filled in a dialog.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'acme/profile',
	'title'       => 'Profile',
	'category'    => 'design',
	'edit_mode'   => 'panel',
	'easy_fields' => array(
		'tab_person'  => array( 'type' => 'tab', 'label' => 'Person' ),
		'portrait'    => array( 'type' => 'image', 'label' => 'Portrait', 'size' => 'thumbnail' ),
		'person'      => array( 'type' => 'string', 'label' => 'Name', 'required' => true ),
		'role'        => array(
			'type'    => 'select',
			'label'   => 'Role',
			'choices' => array(
				'editor'    => 'Editor',
				'developer' => 'Developer',
				'designer'  => 'Designer',
			),
			'default' => 'editor',
		),
		'about'       => array( 'type' => 'textarea', 'label' => 'About', 'rows' => 4, 'new_lines' => 'wpautop' ),
		'since'       => array( 'type' => 'date_picker', 'label' => 'Member since' ),
		'tab_contact' => array( 'type' => 'tab', 'label' => 'Contact' ),
		'email'       => array( 'type' => 'email', 'label' => 'Email' ),
		'phone'       => array( 'type' => 'tel', 'label' => 'Phone' ),
		'website'     => array( 'type' => 'url', 'label' => 'Website' ),
		'resume'      => array( 'type' => 'file', 'label' => 'Resume', 'mime_types' => array( 'application/pdf' ) ),
		'accent'      => array( 'type' => 'color', 'label' => 'Accent color' ),
	),
);
