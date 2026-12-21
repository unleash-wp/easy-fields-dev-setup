<?php
/**
 * The post's fields and the site details, for a classic template:
 * get_template_part( 'template-parts/post-details' );
 *
 * @package easy-fields-dev-setup
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! function_exists( 'easy_fields_get' ) ) {
	return;
}
$acme_subtitle = (string) easy_fields_get( 'acme_subtitle', get_post() );
$acme_source   = (string) easy_fields_get( 'acme_source', get_post(), array( 'html' => true ) );
$acme_email    = (string) easy_fields_get_option( 'acme_email' );
$acme_footnote = (string) easy_fields_get_option( 'acme_footnote' );
?>
<?php if ( '' !== $acme_subtitle ) : ?>
	<p><?php echo esc_html( $acme_subtitle ); ?></p>
<?php endif; ?>
<?php if ( '' !== $acme_source ) : ?>
	<p><?php echo $acme_source; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the helper escapes it. ?></p>
<?php endif; ?>
<?php if ( '' !== $acme_email ) : ?>
	<p><a href="<?php echo esc_url( 'mailto:' . $acme_email ); ?>"><?php echo esc_html( $acme_email ); ?></a></p>
<?php endif; ?>
<?php if ( '' !== $acme_footnote ) : ?>
	<p><?php echo esc_html( $acme_footnote ); ?></p>
<?php endif; ?>
