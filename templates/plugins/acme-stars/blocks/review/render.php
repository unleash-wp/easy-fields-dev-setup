<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$acme_rating = (int) easy_fields_get( 'rating', $block );
?>
<figure <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes it. ?>>
	<blockquote><?php echo esc_html( (string) easy_fields_get( 'quote', $block ) ); ?></blockquote>
	<?php if ( $acme_rating > 0 ) : ?>
		<figcaption><span role="img" aria-label="<?php echo esc_attr( "$acme_rating out of 5 stars" ); ?>"><?php echo esc_html( str_repeat( '★', $acme_rating ) ); ?></span></figcaption>
	<?php endif; ?>
</figure>
