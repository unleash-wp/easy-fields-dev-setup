<?php
/**
 * Checks the templates against the code of an installed Easy Fields plugin.
 *
 * Usage: php tests/check.php <path to the easy-fields plugin folder>
 *
 * @package easy-fields-dev-setup
 * @license GPL-2.0-or-later
 */

$root   = dirname( __DIR__ );
$plugin = rtrim( $argv[1] ?? '', '/' );
if ( ! is_file( $plugin . '/library/load.php' ) ) {
	fwrite( STDERR, "Usage: php tests/check.php <path to the easy-fields plugin folder>\n" );
	exit( 2 );
}
require __DIR__ . '/stubs.php';
require $plugin . '/library/load.php';
foreach ( glob( $plugin . '/fields/*/*.php' ) as $file ) {
	require_once $file;
}

// The plugin templates add a type and an option, so they load before the first check.
foreach ( glob( "$root/templates/plugins/*/*.php" ) as $file ) {
	require $file;
}

$fail = 0;
function fail( string $text ): void {
	global $fail;
	++$fail;
	echo "FAIL $text\n";
}

function lint( string $code, string $what ): void {
	$tmp = tempnam( sys_get_temp_dir(), 'ef' );
	file_put_contents( $tmp, $code );
	exec( escapeshellarg( PHP_BINARY ) . ' -l ' . escapeshellarg( $tmp ) . ' 2>&1', $out, $status );
	unlink( $tmp );
	if ( 0 !== $status ) {
		fail( "$what: " . implode( ' ', $out ) );
	}
}

function check_fields( array $fields, string $what ): void {
	foreach ( \UnleashWP\Fields\validate\group( $fields ) as $problem ) {
		fail( "$what: {$problem['path']} {$problem['message']}" );
	}
}

function check_block( array $args, string $what ): void {
	// A block folder brings render.php as the render callback.
	if ( ! isset( $args['extends'] ) ) {
		$args['render_callback'] = static fn() => '';
	}
	foreach ( \UnleashWP\Fields\validate\block( $args ) as $problem ) {
		fail( "$what: {$problem['path']} {$problem['message']}" );
	}
}

// PHP syntax of the templates.
$all   = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( "$root/templates", FilesystemIterator::SKIP_DOTS ) );
$texts = '';
$files = 0;
foreach ( $all as $file ) {
	$code = file_get_contents( $file->getPathname() );
	if ( 'php' === $file->getExtension() ) {
		lint( $code, substr( $file->getPathname(), strlen( $root ) + 1 ) );
	}
	$texts .= $code;
	++$files;
}

// Blocks a plugin registers itself: the fields, and the render files of its folders against them.
acme_existing_blocks_register();
$own = $GLOBALS['block_types'];
foreach ( array( 'acme/notice' => '', 'acme/member' => 'member', 'acme/quote' => 'quote' ) as $name => $folder ) {
	$fields = $own[ $name ]['easy_fields'] ?? \UnleashWP\Fields\extended_blocks()[ $name ]['fields'] ?? array();
	if ( ! $fields ) {
		fail( "acme-existing-blocks: $name has no fields" );
		continue;
	}
	$args = isset( $own[ $name ]['easy_fields'] ) ? $own[ $name ] : array( 'extends' => $name, 'easy_fields' => $fields );
	check_block( $args, "acme-existing-blocks $name" );
	if ( '' === $folder ) {
		continue;
	}
	foreach ( \UnleashWP\Fields\render_check\file( "$root/templates/plugins/acme-existing-blocks/blocks/$folder/render.php", $fields ) as $problem ) {
		fail( "blocks/$folder/render.php:{$problem['path']} {$problem['message']}" );
	}
}

// Block folders: the fields, and render.php against them.
foreach ( array_merge( glob( "$root/templates/theme/blocks/*", GLOB_ONLYDIR ), array_map( 'dirname', glob( "$root/templates/plugins/*/blocks/*/block.php" ) ) ) as $folder ) {
	$name = basename( $folder );
	$args = require "$folder/block.php";
	check_block( $args, "blocks/$name/block.php" );
	foreach ( \UnleashWP\Fields\render_check\file( "$folder/render.php", $args['easy_fields'] ) as $problem ) {
		fail( "blocks/$name/render.php:{$problem['path']} {$problem['message']}" );
	}
}

// Timber blocks: the plugin reads no Twig, so the template is checked here. It has the name of its block.
$twig_source = file_get_contents( "$plugin/integrations/twig.php" );
foreach ( glob( "$root/templates/timber/blocks/*", GLOB_ONLYDIR ) as $folder ) {
	$name   = basename( $folder );
	$args   = require "$folder/block.php";
	$fields = $args['easy_fields'];
	$view   = "$root/templates/timber/views/$name.twig";
	check_block( $args, "timber/blocks/$name/block.php" );
	if ( ! is_file( $view ) || ! str_contains( file_get_contents( "$folder/render.php" ), "'$name.twig'" ) ) {
		fail( "timber/blocks/$name/render.php does not render views/$name.twig" );
		continue;
	}
	$twig = file_get_contents( $view );
	preg_match_all( "/\\w+\\( '([^']+)', block/", $twig, $reads );
	if ( array_diff( $reads[1], array_keys( $fields ) ) || array_diff( array_keys( $fields ), $reads[1] ) ) {
		fail( "timber/views/$name.twig does not read exactly the fields of its block" );
	}
	preg_match_all( '/\b(\w+)\(/', $twig, $calls );
	foreach ( array_unique( $calls[1] ) as $call ) {
		if ( ! preg_match( "/'$call'\s*=>/", $twig_source ) ) {
			fail( "timber/views/$name.twig: $call() is no Twig function of the plugin" );
		}
	}
	preg_match_all( '/\{\{(.*?)\}\}(?!\})/s', $twig, $prints );
	foreach ( $prints[1] as $print ) {
		if ( ! preg_match( '/\|esc_(html|url) $|^ wrapper\|raw $|\{ html: true \} \) $/', $print ) ) {
			fail( "timber/views/$name.twig prints without escaping:$print" );
		}
	}
}

// Field folders, and the groups registered in code.
$folder_fields = array();
foreach ( glob( "$root/templates/theme/fields/*", GLOB_ONLYDIR ) as $type ) {
	$fields = array();
	foreach ( glob( "$type/*/field.php" ) as $file ) {
		$field = require $file;
		unset( $field['order'] );
		$fields[ basename( dirname( $file ) ) ] = $field;
	}
	check_fields( $fields, 'fields/' . basename( $type ) );
	$folder_fields[ basename( $type ) ] = $fields;
}
foreach ( glob( "$root/templates/theme/inc/*.php" ) as $file ) {
	require $file;
}
run_init();
foreach ( $GLOBALS['wrong'] as $text ) {
	fail( "templates/theme/inc: $text" );
}
$registered = count( \UnleashWP\Fields\post_groups() ) + count( \UnleashWP\Fields\options_pages() ) + count( \UnleashWP\Fields\extended_blocks() );
if ( 4 !== $registered ) {
	fail( "templates: expected a post group, an options page and two extended blocks, got $registered" );
}
foreach ( \UnleashWP\Fields\extended_blocks() as $target => $entry ) {
	check_block( array( 'extends' => $target, 'easy_fields' => $entry['fields'] ), "extends $target" );
}

// Templates outside the block folders read names that must be defined where they read from.
$options = array();
foreach ( array_keys( \UnleashWP\Fields\options_pages() ) as $slug ) {
	$options += \UnleashWP\Fields\page_fields( (string) $slug );
}
$defined = array(
	'option'    => $options,
	'get_post()' => $folder_fields['post'] ?? array(),
	'$block'    => \UnleashWP\Fields\extended_blocks()['core/button']['fields'] ?? array(),
);
foreach ( array_merge( glob( "$root/templates/theme/template-parts/*.php" ), glob( "$root/templates/theme/inc/*.php" ) ) as $file ) {
	$code  = file_get_contents( $file );
	$short = substr( $file, strlen( $root ) + 1 );
	preg_match_all( '/easy_fields_get(_option)?\( \'([^\']+)\'(?:, (get_post\(\)|\$block))?/', $code, $reads, PREG_SET_ORDER );
	// A call the pattern cannot read would pass unchecked.
	if ( count( $reads ) !== preg_match_all( '/easy_fields_get(_option)?\(/', $code ) ) {
		fail( "$short: a read this check cannot follow" );
	}
	foreach ( $reads as $read ) {
		$from = '_option' === $read[1] ? 'option' : ( $read[3] ?? '' );
		if ( ! isset( $defined[ $from ][ $read[2] ] ) ) {
			fail( "$short: no field {$read[2]} to read from $from" );
		}
	}
}

// Every easy_fields_ name used here is a function or filter of the plugin.
$source = '';
foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $plugin, FilesystemIterator::SKIP_DOTS ) ) as $file ) {
	if ( 'php' === $file->getExtension() ) {
		$source .= file_get_contents( $file->getPathname() );
	}
}
$texts .= file_get_contents( "$root/README.md" );
foreach ( glob( "$root/docs/*.md" ) as $file ) {
	$texts .= file_get_contents( $file );
}
preg_match_all( '/\b(?:easy|unleashwp)_fields_[a-z_]*[a-z]\b/', $texts, $found );
foreach ( array_unique( $found[0] ) as $name ) {
	if ( ! preg_match( "/function $name\\(|'$name'/", $source ) ) {
		fail( "$name is not in the plugin" );
	}
}

// The abilities named in the guides exist.
preg_match_all( '#(?<!guides/)\beasy-fields/([a-z]+(?:-[a-z]+)+)\b#', file_get_contents( "$root/docs/ai.md" ), $abilities );
foreach ( array_unique( $abilities[1] ) as $name ) {
	if ( ! preg_match( "/'$name'\s*=>/", $source ) ) {
		fail( "docs/ai.md: no ability easy-fields/$name" );
	}
}

// PHP in the guides: a list of fields is checked as fields, everything else for its syntax.
$shown = array();
foreach ( glob( "$root/docs/*.md" ) as $file ) {
	$short = 'docs/' . basename( $file );
	preg_match_all( '/^```php\n(.*?)^```/ms', file_get_contents( $file ), $blocks );
	foreach ( $blocks[1] as $code ) {
		if ( ! str_starts_with( $code, "'" ) ) {
			lint( "<?php\n$code", $short );
			continue;
		}
		$fields = eval( "return array( $code );" );
		$fields = $fields['easy_fields'] ?? $fields;
		check_fields( $fields, $short );
		if ( 'docs/field-types.md' === $short ) {
			foreach ( $fields as $field ) {
				$shown[ $field['type'] ] = ( $shown[ $field['type'] ] ?? array() ) + $field;
			}
		}
	}
}

// docs/field-types.md shows every type with every option.
$guide = file_get_contents( "$root/docs/field-types.md" );
foreach ( \UnleashWP\Fields\validate\catalogue() as $type ) {
	$name = $type['name'];
	if ( str_contains( $name, '/' ) ) {
		continue;
	}
	if ( ! isset( $shown[ $name ] ) || ! str_contains( $guide, "| [`$name`](#" ) ) {
		fail( "docs/field-types.md: $name is missing in the table or the examples" );
	}
	foreach ( array_keys( $type['options'] ) as $option ) {
		if ( 'word_count' !== $option && ! isset( $shown[ $name ][ $option ] ) && ! str_contains( $guide, "- `$option`" ) ) {
			fail( "docs/field-types.md: $name has no example of $option" );
		}
	}
}

// docs/extend-fields.md names the right script for each type.
$guide = file_get_contents( "$root/docs/extend-fields.md" );
foreach ( \UnleashWP\Fields\types() as $name => $type ) {
	if ( ! str_contains( $name, '/' ) && ! preg_match( "/^\\|.*`$name`.*\\| `{$type['script']}` \\|$/m", $guide ) ) {
		fail( "docs/extend-fields.md: $name does not name {$type['script']}" );
	}
}

// Links between the files of this repository.
foreach ( array_merge( array( "$root/README.md" ), glob( "$root/docs/*.md" ) ) as $file ) {
	$text = file_get_contents( $file );
	preg_match_all( '/\]\((?!https?:)([^)#]*)(?:#([^)]*))?\)/', $text, $links, PREG_SET_ORDER );
	foreach ( $links as $link ) {
		$target = '' === $link[1] ? $file : dirname( $file ) . '/' . $link[1];
		if ( ! file_exists( $target ) ) {
			fail( basename( $file ) . ": no file {$link[1]}" );
			continue;
		}
		if ( isset( $link[2] ) ) {
			preg_match_all( '/^#+ (.*)$/m', file_get_contents( $target ), $heads );
			$anchors = array_map( static fn( $head ) => str_replace( ' ', '-', preg_replace( '/[^a-z0-9_ -]/', '', strtolower( $head ) ) ), $heads[1] );
			if ( ! in_array( $link[2], $anchors, true ) ) {
				fail( basename( $file ) . ": no heading #{$link[2]}" );
			}
		}
	}
}

printf( "%d template files, %d names: %d failed\n", $files, count( array_unique( $found[0] ) ), $fail );
exit( $fail ? 1 : 0 );
