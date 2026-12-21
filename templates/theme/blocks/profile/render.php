<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$acme_email   = (string) easy_fields_get( 'email', $block );
$acme_phone   = (string) easy_fields_get( 'phone', $block );
$acme_website = esc_url( (string) easy_fields_get( 'website', $block ) );
$acme_accent  = (string) easy_fields_get( 'accent', $block );
$acme_resume  = easy_fields_get( 'resume', $block );
$acme_since   = (string) easy_fields_get( 'since', $block, array( 'html' => true ) );
?>
<div <?php echo get_block_wrapper_attributes( '' === $acme_accent ? array() : array( 'style' => 'color: ' . $acme_accent ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes it. ?>>
	<?php echo easy_fields_get( 'portrait', $block, array( 'html' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the helper escapes it. ?>
	<h3><?php echo esc_html( (string) easy_fields_get( 'person', $block ) ); ?></h3>
	<p><?php echo easy_fields_get( 'role', $block, array( 'html' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the helper escapes it. ?></p>
	<?php echo easy_fields_get( 'about', $block, array( 'html' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the helper escapes it. ?>
	<?php if ( '' !== $acme_since ) : ?>
		<p><?php echo $acme_since; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the helper escapes it. ?></p>
	<?php endif; ?>
	<ul>
		<?php if ( '' !== $acme_email ) : ?>
			<li><a href="<?php echo esc_url( 'mailto:' . $acme_email ); ?>"><?php echo esc_html( $acme_email ); ?></a></li>
		<?php endif; ?>
		<?php if ( '' !== $acme_phone ) : ?>
			<li><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $acme_phone ) ); ?>"><?php echo esc_html( $acme_phone ); ?></a></li>
		<?php endif; ?>
		<?php if ( '' !== $acme_website ) : ?>
			<li><a href="<?php echo $acme_website; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_url above. ?>"><?php echo esc_html( $acme_website ); ?></a></li>
		<?php endif; ?>
		<?php if ( is_array( $acme_resume ) ) : ?>
			<li><a href="<?php echo esc_url( $acme_resume['url'] ); ?>"><?php echo esc_html( $acme_resume['filename'] ); ?></a></li>
		<?php endif; ?>
	</ul>
</div>
