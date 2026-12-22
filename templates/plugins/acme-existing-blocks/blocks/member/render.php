<?php
/**
 * @package acme-existing-blocks
 */

defined( 'ABSPATH' ) || exit;

// Without Easy Fields the block prints name and role as before.
$acme_portrait = function_exists( 'easy_fields_get' ) ? (string) easy_fields_get( 'portrait', $block, array( 'html' => true ) ) : '';
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
	<?php echo $acme_portrait; ?>
	<h3><?php echo esc_html( $attributes['name'] ); ?></h3>
	<p><?php echo esc_html( $attributes['role'] ); ?></p>
</div>
