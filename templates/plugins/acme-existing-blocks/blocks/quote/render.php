<?php
/**
 * @package acme-existing-blocks
 */

defined( 'ABSPATH' ) || exit;

// Without Easy Fields the quote prints without its source.
$acme_source = function_exists( 'easy_fields_get' ) ? (array) easy_fields_get( 'source', $block, array( 'format' => 'array' ) ) : array();
$acme_url    = esc_url( (string) ( $acme_source['url'] ?? '' ) );
$acme_name   = (string) ( $acme_source['title'] ?? '' );
?>
<blockquote <?php echo get_block_wrapper_attributes(); ?>>
	<p><?php echo esc_html( $attributes['text'] ); ?></p>
	<?php if ( '' !== $acme_url ) : ?>
		<cite><a href="<?php echo $acme_url; ?>"><?php echo esc_html( '' !== $acme_name ? $acme_name : $acme_url ); ?></a></cite>
	<?php endif; ?>
</blockquote>
