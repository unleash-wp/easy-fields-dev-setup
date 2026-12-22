# All field types

The ID is what you write as `type`. Each example is one line of the
`easy_fields` array of a block. The same line works for post fields and
options pages.

| ID | For | Stored as |
|---|---|---|
| [`string`](#text) | Short text | text |
| [`textarea`](#text) | Longer text | text |
| [`wysiwyg`](#text) | Formatted text | HTML |
| [`integer`](#numbers) | Whole number | number |
| [`number`](#numbers) | Number with decimals | number |
| [`boolean`](#yes-or-no) | Yes or no | `true`, `false` |
| [`true_false`](#yes-or-no) | A switch with a text beside it | `true`, `false` |
| [`select`](#choices) | One or several from a list | value, or list of values |
| [`radio`](#choices) | One from a visible list | value |
| [`button_group`](#choices) | One from a row of buttons | value |
| [`checkbox`](#choices) | Several from a list | list of values |
| [`image`](#media) | Image from the media library | attachment ID |
| [`file`](#media) | File from the media library | attachment ID |
| [`oembed`](#media) | Video or other embed | URL |
| [`link`](#links-and-contact) | Link to a page or address | URL, or object with `with_title` |
| [`url`](#links-and-contact) | Web address | URL |
| [`email`](#links-and-contact) | Email address | address |
| [`tel`](#links-and-contact) | Phone number | number as typed |
| [`date_picker`](#date-and-time) | Date | `2026-01-31` |
| [`date_time_picker`](#date-and-time) | Date and time | `2026-01-31 12:00:00` |
| [`time_picker`](#date-and-time) | Time | `12:00:00` |
| [`color`](#color) | Color of the theme | color |
| [`tab`](#layout) | Puts the fields after it in a tab | nothing |
| [`accordion`](#layout) | Puts the fields after it in a section that opens and closes | nothing |
| [`message`](#layout) | A note between the fields | nothing |

Every field takes `label` and `conditions`. Every field that stores a value
also takes `default`, `help` and `required`. Post fields and options pages also
take [`validate`](extend-fields.md#3-check-a-value-with-your-own-rule).

`easy_fields_get()` gives the clean value, not escaped. With
`array( 'html' => true )` you get escaped HTML, ready to print.

## Text

```php
'title' => array( 'type' => 'string', 'label' => 'Title' ),
'size'  => array( 'type' => 'string', 'label' => 'Size', 'enum' => array( 'small', 'large' ) ),
'lead'  => array( 'type' => 'textarea', 'label' => 'Lead', 'rows' => 3, 'maxlength' => 200, 'placeholder' => 'One or two sentences', 'new_lines' => 'br' ),
'body'  => array( 'type' => 'wysiwyg', 'label' => 'Text', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => false ),
```

- `enum`: only these values. The field becomes a list.
- `new_lines`: `br` or `wpautop`. It works with `'html' => true`.
- `tabs`: `all`, `visual` or `text`.

## Numbers

```php
'columns' => array( 'type' => 'integer', 'label' => 'Columns', 'minimum' => 1, 'maximum' => 4, 'default' => 2 ),
'opacity' => array( 'type' => 'number', 'label' => 'Opacity', 'minimum' => 0, 'maximum' => 1, 'multipleOf' => 0.1, 'default' => 1 ),
```

- `enum`: only these numbers.
- `minimum` and `maximum`: the limits. With both, the editor shows a slider.
- `multipleOf`: the step.

## Yes or no

```php
'wide'      => array( 'type' => 'boolean', 'label' => 'Wide' ),
'show_date' => array( 'type' => 'true_false', 'label' => 'Date', 'message' => 'Show the date', 'default' => true ),
```

You get `true` or `false`. Use it in an `if`; there is nothing to print.

## Choices

```php
'role'   => array( 'type' => 'select', 'label' => 'Role', 'choices' => array( 'dev' => 'Developer', 'design' => 'Designer' ), 'allow_null' => true, 'placeholder' => 'Choose a role' ),
'topics' => array( 'type' => 'select', 'label' => 'Topics', 'choices' => array( 'php' => 'PHP', 'css' => 'CSS' ), 'multiple' => true ),
'tone'   => array( 'type' => 'radio', 'label' => 'Tone', 'choices' => array( 'light' => 'Light', 'dark' => 'Dark' ), 'allow_null' => true ),
'align'  => array( 'type' => 'button_group', 'label' => 'Text position', 'choices' => array( 'left' => 'Left', 'right' => 'Right' ), 'allow_null' => true ),
'days'   => array( 'type' => 'checkbox', 'label' => 'Open on', 'choices' => array( 'sat' => 'Saturday', 'sun' => 'Sunday' ), 'layout' => 'horizontal' ),
```

You get the value, such as `dev`. With `'html' => true` you get the label, such
as `Developer`. `checkbox` and `multiple` give a list of values.

## Media

```php
'photo' => array( 'type' => 'image', 'label' => 'Photo', 'size' => 'large', 'alt_required' => true, 'mime_types' => array( 'image/jpeg', 'image/png' ) ),
'terms' => array( 'type' => 'file', 'label' => 'Terms', 'mime_types' => array( 'application/pdf' ) ),
'video' => array( 'type' => 'oembed', 'label' => 'Video', 'width' => 640, 'height' => 360 ),
```

- `image` gives `id`, `url`, `alt`, `width` and `height`, or `null`. With `'html' => true` you get the `img` tag.
- `file` gives `id`, `url`, `filename` and `mime`, or `null`. With `'html' => true` you get a link.
- `oembed` gives the URL. With `'html' => true` you get the embed.

## Links and contact

```php
'more'    => array( 'type' => 'link', 'label' => 'Link' ),
'button'  => array( 'type' => 'link', 'label' => 'Button', 'with_title' => true, 'appearance' => 'button' ),
'website' => array( 'type' => 'url', 'label' => 'Website' ),
'contact' => array( 'type' => 'email', 'label' => 'Email' ),
'phone'   => array( 'type' => 'tel', 'label' => 'Phone' ),
```

- `with_title` also stores the link text and whether the link opens in a new tab.
- `'format' => 'array'` gives `url`, `title` and `target` of a `link`:
  `easy_fields_get( 'button', $block, array( 'format' => 'array' ) )`.
- With `'html' => true` all of them give a finished link.

## Date and time

```php
'day'    => array( 'type' => 'date_picker', 'label' => 'Day', 'first_day' => 1 ),
'start'  => array( 'type' => 'date_time_picker', 'label' => 'Start', 'first_day' => 1 ),
'closes' => array( 'type' => 'time_picker', 'label' => 'Closes at' ),
```

- `first_day`: the first day of the week, from `0` (Sunday) to `6`.
- `'format' => 'F j, Y'` prints the date your way:
  `easy_fields_get( 'day', $block, array( 'format' => 'F j, Y' ) )`.

## Color

```php
'accent' => array( 'type' => 'color', 'label' => 'Accent color', 'custom' => true, 'gradients' => true ),
```

- `custom`: `true` also allows your own color. Without it, editors choose from the
  colors of the theme.
- `gradients`: `true` also offers gradients.

You get a CSS color, or `null`.

## Layout

```php
'tab_content' => array( 'type' => 'tab', 'label' => 'Content', 'placement' => 'top' ),
'intro'       => array( 'type' => 'message', 'label' => 'Note', 'message' => 'Short titles work best.' ),
'heading'     => array( 'type' => 'string', 'label' => 'Heading' ),
'more_fields' => array( 'type' => 'accordion', 'label' => 'More', 'open' => false ),
'subheading'  => array( 'type' => 'string', 'label' => 'Subheading' ),
```

They store nothing. Do not read them in `render.php`.

## Show a field only when it is needed

```php
'has_button'  => array( 'type' => 'true_false', 'label' => 'Button' ),
'button_text' => array(
	'type'       => 'string',
	'label'      => 'Button text',
	'conditions' => array(
		array( array( 'field' => 'has_button', 'operator' => '==', 'value' => '1' ) ),
	),
),
```

The outer list means "or", the inner list means "and". Operators: `==`, `!=`,
`==empty`, `!=empty`, `==contains`, `>`, `<`. Conditions only hide the field in
the editor, so check the value in `render.php` too.

## Next

- [Extend a field that exists](extend-fields.md)
- [Add your own field type](custom-field-type.md)
