<?php
/**
 * The few WordPress functions the plugin's library needs to check definitions without a site.
 *
 * @package easy-fields-dev-setup
 * @license GPL-2.0-or-later
 */

define( 'ABSPATH', '/' );
define( 'WP_DEBUG', true );
$GLOBALS['hooks'] = array();
$GLOBALS['wrong'] = array();

function add_filter( $hook, $callback, $priority = 10, $args = 1 ) {
	$GLOBALS['hooks'][ $hook ][ $priority ][] = array( $callback, $args );
	return true;
}
function add_action( $hook, $callback, $priority = 10, $args = 1 ) {
	return add_filter( $hook, $callback, $priority, $args );
}
function apply_filters( $hook, $value, ...$more ) {
	$callbacks = $GLOBALS['hooks'][ $hook ] ?? array();
	ksort( $callbacks );
	foreach ( $callbacks as $list ) {
		foreach ( $list as list( $callback, $args ) ) {
			$value = $callback( ...array_slice( array_merge( array( $value ), $more ), 0, $args ) );
		}
	}
	return $value;
}
function has_filter( $hook ) {
	return isset( $GLOBALS['hooks'][ $hook ] );
}
function do_action( $hook, ...$more ) {}
function run_init(): void {
	$callbacks = $GLOBALS['hooks']['init'] ?? array();
	ksort( $callbacks );
	foreach ( $callbacks as $list ) {
		foreach ( $list as list( $callback ) ) {
			// Only the templates' callbacks: the plugin's own need a whole site.
			if ( $callback instanceof Closure ) {
				$callback();
			}
		}
	}
}
function _doing_it_wrong( $where, $message, $version ) {
	$GLOBALS['wrong'][] = $message;
}
function __( $text, $domain = 'default' ) {
	return $text;
}
function esc_html( $text ) {
	return htmlspecialchars( (string) $text );
}
function plugins_url( $path = '', $plugin = '' ) {
	return $path;
}
function wp_register_script( $handle, ...$more ) {
	return true;
}
function wp_parse_url( $url, $component = -1 ) {
	return parse_url( $url, $component );
}

// Core marks the attributes of a PHP-only block with this function; the library asks for it.
function wp_mark_auto_generate_control_attributes( $args ) {
	if ( empty( $args['supports']['autoRegister'] ) ) {
		return $args;
	}
	foreach ( $args['attributes'] ?? array() as $name => $attribute ) {
		$args['attributes'][ $name ]['autoGenerateControl'] = true;
	}
	return $args;
}
add_filter( 'register_block_type_args', 'wp_mark_auto_generate_control_attributes' );

// What the templates register, by name. A folder is named by its block.json.
$GLOBALS['block_types'] = array();
function register_block_type( $block, $args = array() ) {
	$meta = is_dir( $block ) ? json_decode( file_get_contents( "$block/block.json" ), true ) : array( 'name' => $block );
	$GLOBALS['block_types'][ $meta['name'] ] = $args + $meta;
}

// Only the blocks the templates extend.
class WP_Block_Type_Registry {
	public static function get_instance(): self {
		return new self();
	}
	public function get_registered( $name ) {
		if ( isset( $GLOBALS['block_types'][ $name ] ) ) {
			return (object) array( 'attributes' => $GLOBALS['block_types'][ $name ]['attributes'] ?? array() );
		}
		return 'core/button' === $name ? (object) array( 'attributes' => array( 'text' => array( 'type' => 'rich-text' ), 'url' => array( 'type' => 'string' ) ) ) : null;
	}
}
