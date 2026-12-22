<?php
if ( ! defined( 'ABSPATH' ) ) {
  exit;
}
?>
<?php if ( true === $email_sent ) : ?>
  <div class="notice notice-success is-dismissible">
    <p><?php esc_html_e( 'Your email has been sent successfully', 'mailtrap-for-wp' ); ?></p>
  </div>
<?php endif; ?>

<?php if ( ! empty( $error_message ) ) : ?>
  <div class="notice notice-error is-dismissible">
    <p><?php echo esc_html( __( 'Email Delivery Failure:', 'mailtrap-for-wp' ) . ' ' . $error_message ); ?></p>
  </div>
<?php endif; ?>
