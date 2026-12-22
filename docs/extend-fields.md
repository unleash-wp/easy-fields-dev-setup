# Extend a field that exists

Pick the smallest step that does the job.

| You want to | Way | Script needed |
|---|---|---|
| Change how a field behaves | [Its options](#1-use-the-options) | no |
| Use the same field in many places | [A PHP function](#2-write-a-field-once-and-use-it-everywhere) | no |
| Check a value before it is saved | [`validate`](#3-check-a-value-with-your-own-rule) | no |
| Put a field on a block of WordPress | [`easy_fields_extend_block()`](#4-add-a-field-to-a-block-that-exists) | no |
| Add an option to a field type | [A filter and a small script](#5-add-an-option-to-a-field-type) | yes |
| Draw a control that does not exist | [Your own field type](custom-field-type.md) | yes |

## 1. Use the options

Each type has options, for example `rows` for a `textarea` or `size` for an
`image`. [All field types](field-types.md) lists them with examples.

## 2. Write a field once and use it everywhere

A field is an array, so a PHP function can return it.
[`inc/shared-fields.php`](../templates/theme/inc/shared-fields.php) has a country
list:

```php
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
```

Use it in any `block.php`, and change what differs:

```php
'easy_fields' => array(
	'country'  => acme_country_field(),
	'delivery' => acme_country_field( array( 'label' => 'Ships to' ) ),
),
```

Load the file in `functions.php`, so the function exists before the blocks are
read.

## 3. Check a value with your own rule

`validate` takes a function. Return `true` when the value is right, or a text
that says what to do.

```php
'acme_sku' => array(
	'type'     => 'string',
	'label'    => 'Article number',
	'validate' => static fn( $value ) => 1 === preg_match( '/^AC-\d{4}$/', $value ) ? true : 'Write the article number like AC-1234.',
),
```

The rule runs on the server when a post field or an options page is saved. It
does not run for the fields of a block, so check those values in `render.php`.
An empty value is not checked; use `required` for that.

## 4. Add a field to a block that exists

`easy_fields_extend_block()` puts your fields on a block of WordPress or of
another plugin. The block keeps its own output, so you print the value yourself.
[`inc/extend-button.php`](../templates/theme/inc/extend-button.php) adds a note
below the Button block.

## 5. Add an option to a field type

This gives every `textarea` the option `word_count`. The plugin
[`acme-word-count`](../templates/plugins/acme-word-count) is ready to copy into
`wp-content/plugins/`.

```php
'text' => array( 'type' => 'textarea', 'label' => 'Text', 'word_count' => true ),
```

It has two parts:

1. **PHP** names the option and the script. The filter is
   `unleashwp_fields_extend_type`.
2. **JavaScript** wraps the field. The filter is `unleashwp.fields.component`.
   Your option arrives in `props.field.options`.

The script needs the script of the type as a dependency:

| Type | Script handle |
|---|---|
| `textarea` | `easy-fields-textarea` |
| `wysiwyg` | `easy-fields-wysiwyg` |
| `select`, `radio`, `button_group`, `checkbox`, `true_false` | `easy-fields-choice` |
| `image`, `file` | `easy-fields-media` |
| `link` | `easy-fields-link` |
| `color` | `easy-fields-color` |
| `date_picker` | `easy-fields-date` |
| `date_time_picker`, `time_picker` | `easy-fields-time` |
| `oembed` | `easy-fields-oembed` |
| `email`, `url`, `tel` | `easy-fields-contact` |

Good to know:

- An option can only be added. You cannot replace one the type already has.
- `string`, `integer`, `number`, `boolean`, `tab`, `accordion` and `message`
  cannot get new options this way.
- Never register a type a second time to change it. The first one stays.
