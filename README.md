# Easy Fields dev setup

Templates and snippets for building with
[Easy Fields](https://support.unleash-wp.com/en/guides/easy-fields/introduction): real fields for the
PHP-only blocks of WordPress, for your posts and for options pages. Copy what
you need into your theme.

Easy Fields needs WordPress 7.2+ and PHP 8.1+. The examples are written for
version 0.2.0.

## Blocks you already have

[`acme-existing-blocks`](templates/plugins/acme-existing-blocks/acme-existing-blocks.php)
shows how to add fields without rebuilding a block:

| Your block | What you add |
|---|---|
| `register_block_type( 'name', array )` in PHP | `easy_fields` in that array |
| A folder with `block.json` and no JavaScript of its own | `easy_fields` in the second argument of `register_block_type()` |
| A block with its own JavaScript, or from another plugin | `easy_fields_extend_block()` |

Keep the attributes you have, with their names, so saved posts keep their
values. All three blocks still render when Easy Fields is off.

A PHP-only block that sets `autoRegister` itself loses the new values when a post
is saved in the editor while Easy Fields is off. The template shows the way
around it: `acme_existing_blocks_keep_values()` declares the fields as plain
attributes during that time. In a new block, leave `autoRegister` out; Easy Fields
sets it. Fields added with `easy_fields_extend_block()` keep a copy in the block.

Copy the folder into `wp-content/plugins/` and activate it. The names start with
`acme`. Rename them before you use them.

## In 2 minutes

**1. Activate Easy Fields.** The
[handbook](https://support.unleash-wp.com/en/guides/easy-fields/introduction)
shows how to start.

**2. Copy one block.** Copy `templates/theme/blocks/card/` into the `blocks/`
folder of your theme:

```
my-theme/blocks/card/block.php    name, title and fields
my-theme/blocks/card/render.php   the output
```

There is no build step and no `block.json`. The folder registers the block. It is
a shortcut: `register_block_type()` with `easy_fields` works too.

**3. Use it.** Open a page, add the **Card** block and fill in its image, title
and link.

**4. Check it.** From the site root:

```sh
wp easy-fields check wp-content/themes/my-theme/blocks/card
```

One line per problem, with the way to fix it. Exit code 0 means no errors.

## Reading values

```php
easy_fields_get( 'title', $block );                             // block field
easy_fields_get( 'acme_subtitle', get_post() );                 // post field
easy_fields_get_option( 'acme_phone' );                         // options page
easy_fields_get( 'image', $block, array( 'html' => true ) );    // ready to print
```

Values are clean, not escaped. Escape them where you print them, or ask for
`'html' => true`.

## Guides

- [All field types](docs/field-types.md): every ID with its options and an example
- [Extend a field that exists](docs/extend-fields.md): options, shared fields, own rules, new options
- [Add your own field type](docs/custom-field-type.md): a new control for your PHP-only blocks
- [Build with an AI assistant](docs/ai.md): prompts and the connection to your site

## What is in here

```
templates/theme/
  blocks/card/                image, title and link
  blocks/cta/                 a button that shows only while a switch is on
  blocks/profile/             many field types in tabs, filled in a dialog
  fields/post/                post fields as folders
  inc/page-fields.php         a field group for pages, in PHP
  inc/options-page.php        an options page with tabs
  inc/extend-button.php       a field on the core Button block
  inc/shared-fields.php       a field you write once and use in many places
  template-parts/             read post fields and options in a template
  functions-easy-fields.php   loads the files of inc/
templates/timber/
  blocks/timber-card/         the card block for a theme with Timber
  views/timber-card.twig      its output in Twig
templates/plugins/
  acme-existing-blocks/       fields added to blocks you already have
  acme-stars/                 your own field type, with a block that uses it
  acme-word-count/            a new option for the textarea field
docs/                         the guides
tests/                        the check of this repository
```

The folders `blocks/` and `fields/` are read on their own. For the files in
`inc/`, copy `inc/` and `functions-easy-fields.php` into your theme and add
this to your `functions.php`:

```php
require get_stylesheet_directory() . '/functions-easy-fields.php';
```

If your theme uses [Timber](https://timber.github.io/docs/v2/) 2.1 or newer, copy
`blocks/` and `views/` from `templates/timber/` into your theme.
[Timber and Twig](https://support.unleash-wp.com/en/guides/easy-fields/timber-twig)
in the handbook explains how they work together.

Copy the folders in `templates/plugins/` into `wp-content/plugins/` and activate
them.

## Field types

[All field types](docs/field-types.md) has an example for each one.

| Type | Options |
|---|---|
| `string` | `enum` |
| `integer`, `number` | `enum`, `minimum`, `maximum`, `multipleOf` |
| `boolean` | |
| `textarea` | `rows`, `maxlength`, `new_lines`, `placeholder` |
| `wysiwyg` | `tabs`, `toolbar`, `media_upload` |
| `true_false` | `message` |
| `select` | `choices`, `allow_null`, `placeholder`, `multiple` |
| `radio`, `button_group` | `choices`, `allow_null` |
| `checkbox` | `choices`, `layout` |
| `image` | `size`, `mime_types`, `alt_required` |
| `file` | `mime_types` |
| `link` | `with_title`, `appearance` |
| `color` | `gradients`, `custom` |
| `date_picker`, `date_time_picker` | `first_day` |
| `time_picker` | |
| `oembed` | `width`, `height` |
| `email`, `url`, `tel` | |
| `tab`, `accordion`, `message` | `placement`, `open`, `message`; they group the fields after them |

Fields take `label`, `help`, `default`, `required`, `validate` and
`conditions` as well.

## Visual Studio Code

Install [Easy Fields Snippets](https://marketplace.visualstudio.com/items?itemName=unleash-wp.easy-fields-snippets)
from the Visual Studio Marketplace to write blocks and fields with a few
keystrokes. The [handbook](https://support.unleash-wp.com/en/guides/easy-fields/vscode-snippets)
shows how, and the code is in [easy-fields-vscode](https://github.com/unleash-wp/easy-fields-vscode).

### Twig snippets

The extension also has snippets for themes with Timber 2.1 or newer. You need
version 1.1.0 of the extension or newer.

| Prefix | Inserts | Goes into |
|---|---|---|
| `ef-render-twig` | The code that hands a block to Twig | `blocks/<slug>/render.php` |
| `ef-twig-block` | A template with an image and a title | `views/<name>.twig` |
| `ef-twig-get` | A value, escaped | the template of a block |
| `ef-twig-get-html` | A value that is ready to print, such as an image | the template of a block |
| `ef-twig-get-link` | A link with address and title | the template of a block |
| `ef-twig-get-post` | A post field | a theme template with `post` |
| `ef-twig-get-option` | A value of an options page | a Twig template |
| `ef-twig-if` | A condition, for example for a switch | the template of a block |

A finished template to copy is in `templates/timber/`.

## Checks

```sh
php tests/check.php /path/to/wp-content/plugins/easy-fields
```

It reads the plugin's code and checks every template against it:
PHP syntax, function and filter names, field types and options, each
`render.php` and Twig template against its fields, and the examples in `docs/`. Run it before a pull request.

## License

GPL-2.0-or-later, see `LICENSE`. Copy freely into client work.
