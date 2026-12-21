<?php
/**
 * Checks templates and snippets against the code of an installed Easy Fields plugin.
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

/** What VS Code inserts when every blank keeps its default. */
function expand( array $body ): string {
	$code = implode( "\n", $body );
	$code = preg_replace( '/(?<!\\\\)\$\{\d+\|([^,|}]*)[^}]*\|\}/', '$1', $code );
	$code = preg_replace( '/(?<!\\\\)\$\{\d+(?::([^}]*))?\}/', '$1', $code );
	$code = preg_replace( '/(?<!\\\\)\$\d+/', '', $code );
	return str_replace( '\\$', '$', $code );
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

// Every JSON file parses.
foreach ( array( 'vscode/package.json', 'vscode/snippets/php.json' ) as $file ) {
	if ( ! is_array( json_decode( file_get_contents( "$root/$file" ), true ) ) ) {
		fail( "$file is no JSON" );
	}
}

// PHP syntax of the templates.
$all   = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( "$root/templates", FilesystemIterator::SKIP_DOTS ) );
$texts = '';
$files = 0;
foreach ( $all as $file ) {
	$code = file_get_contents( $file->getPathname() );
	lint( $code, substr( $file->getPathname(), strlen( $root ) + 1 ) );
	$texts .= $code;
	++$files;
}

// Block folders: the fields, and render.php against them.
foreach ( glob( "$root/templates/theme/blocks/*", GLOB_ONLYDIR ) as $folder ) {
	$name = basename( $folder );
	$args = require "$folder/block.php";
	check_block( $args, "blocks/$name/block.php" );
	foreach ( \UnleashWP\Fields\render_check\file( "$folder/render.php", $args['easy_fields'] ) as $problem ) {
		fail( "blocks/$name/render.php:{$problem['path']} {$problem['message']}" );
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
if ( 3 !== $registered ) {
	fail( "templates/theme/inc: expected a post group, an options page and an extended block, got $registered" );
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

// Snippets: syntax, and the fields they insert.
$snippets = json_decode( file_get_contents( "$root/vscode/snippets/php.json" ), true );
$types    = array();
foreach ( array_count_values( array_column( $snippets, 'prefix' ) ) as $prefix => $count ) {
	if ( $count > 1 ) {
		fail( "the prefix $prefix is used $count times" );
	}
}
foreach ( $snippets as $title => $snippet ) {
	$code   = expand( $snippet['body'] );
	$texts .= $code;
	$prefix = $snippet['prefix'];
	if ( str_starts_with( $code, '<?php' ) ) {
		lint( $code, $prefix );
	} elseif ( str_starts_with( $code, "'" ) ) {
		$entry = "<?php return array( $code );";
		lint( $entry, $prefix );
		if ( str_starts_with( $prefix, 'ef-field-' ) ) {
			$field = eval( substr( $entry, 5 ) );
			$types[ current( $field )['type'] ] = true;
			check_fields( $field, $prefix );
		}
	} else {
		lint( "<?php $code", $prefix );
	}
	if ( 'ef-block' === $prefix ) {
		$args = eval( substr( str_replace( "exit;", 'return;', $code ), 5 ) );
		check_block( $args, $prefix );
	}
}

// Every field type the plugin has comes with a snippet.
foreach ( \UnleashWP\Fields\validate\catalogue() as $type ) {
	if ( false !== ( $type['active'] ?? true ) && ! isset( $types[ $type['name'] ] ) ) {
		fail( "no snippet for the field type {$type['name']}" );
	}
}

// Every easy_fields_ name used here is a function or filter of the plugin.
$source = '';
foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $plugin, FilesystemIterator::SKIP_DOTS ) ) as $file ) {
	if ( 'php' === $file->getExtension() ) {
		$source .= file_get_contents( $file->getPathname() );
	}
}
foreach ( array( 'README.md', 'vscode/README.md' ) as $file ) {
	$texts .= file_get_contents( "$root/$file" );
}
preg_match_all( '/\beasy_fields_[a-z_]*[a-z]\b/', $texts, $found );
foreach ( array_unique( $found[0] ) as $name ) {
	if ( ! preg_match( "/function $name\\(|'$name'/", $source ) ) {
		fail( "$name is not in the plugin" );
	}
}

printf( "%d template files, %d snippets, %d names: %d failed\n", $files, count( $snippets ), count( array_unique( $found[0] ) ), $fail );
exit( $fail ? 1 : 0 );
