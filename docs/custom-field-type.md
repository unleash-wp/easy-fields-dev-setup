# Add your own field type

Your blocks stay PHP only: `block.php` and `render.php`, no build step. The field
type itself is a small plugin with two files. PHP says what is stored, and a
short script draws the control in the editor.

**There is no way with PHP alone.** The editor runs in the browser, so a new
control needs a script. If a list or a text field is enough,
[extend a field that exists](extend-fields.md) instead. That works in PHP.

## Start from the template

1. Copy [`templates/plugins/acme-stars`](../templates/plugins/acme-stars) into
   `wp-content/plugins/`.
2. Activate **Acme Stars**.
3. Add the **Review** block to a page and choose the stars in the sidebar.

```
acme-stars/acme-stars.php              what the type stores
acme-stars/acme-stars.js               the control in the editor
acme-stars/blocks/review/block.php     a block that uses it
acme-stars/blocks/review/render.php    the output
```

## 1. Register the type in PHP

```php
add_filter(
	'unleashwp_fields_types',
	function ( $types ) {
		$types['acme/stars'] = array(
			'attribute_type' => 'integer',
			'options'        => array( 'max' ),
			'options_schema' => array( 'max' => array( 'type' => 'integer' ) ),
			'script'         => 'acme-stars',
			'schema'         => fn( $options ) => array( 'minimum' => 0, 'maximum' => (int) ( $options['max'] ?? 5 ) ),
			'sanitize'       => fn( $value, $options ) => is_numeric( $value ) ? max( 0, min( (int) $value, (int) ( $options['max'] ?? 5 ) ) ) : 0,
		);
		return $types;
	}
);
```

| Key | What it does |
|---|---|
| `attribute_type` | What is stored: `string`, `integer`, `number`, `boolean`, `array` or `object`. Required. |
| `options` | The options a field of this type may have. Required, may be empty. |
| `script` | The handle of your script. Required. |
| `options_schema` | The type of each option, so a wrong one is reported. |
| `schema` | Limits for the value, as JSON schema. WordPress refuses anything else. |
| `sanitize` | Cleans the value before `easy_fields_get()` returns it. |
| `get` | Changes what `easy_fields_get()` returns. |

The handbook has [all keys of a type](https://support.unleash-wp.com/en/guides/easy-fields/extend-fields).

The ID is always `vendor/name`, in lowercase. IDs without a slash belong to Easy
Fields.

## 2. Register the script

```php
add_action(
	'init',
	function () {
		wp_register_script( 'acme-stars', plugins_url( 'acme-stars.js', __FILE__ ), array( 'unleashwp-fields', 'wp-components', 'wp-element', 'wp-i18n' ), '1.0.0', true );
	}
);
```

`unleashwp-fields` must be a dependency, or your script runs too early.

## 3. Draw the control

```js
window.unleashwp.fields.register( 'acme/stars', Stars );
```

`Stars` is a component. It gets:

| Prop | What it holds |
|---|---|
| `data[ field.id ]` | The value now |
| `field.options` | Your options, such as `max` |
| `onChange( { [ field.id ]: value } )` | Saves a new value |
| `disabled` | `true` while the field is locked |

Easy Fields draws the label. Build the control from `wp.components`, then it
looks like the rest of the editor. The whole script is in
[`acme-stars.js`](../templates/plugins/acme-stars/acme-stars.js).

## 4. Use it in a block

```php
'rating' => array( 'type' => 'acme/stars', 'label' => 'Rating', 'max' => 5 ),
```

In `render.php` you read it like any other field:

```php
$acme_rating = (int) easy_fields_get( 'rating', $block );
```

The type also works in post fields and on options pages.

## Check it

```sh
wp easy-fields check wp-content/plugins/acme-stars/blocks/review
```

| Problem | Reason |
|---|---|
| The type is unknown | The plugin is not active, or the ID has no slash |
| A plain text or number field shows instead | The script does not load. Check the handle and the browser console |
| The value does not show, or saving is refused | It is outside the limits of `schema` |
