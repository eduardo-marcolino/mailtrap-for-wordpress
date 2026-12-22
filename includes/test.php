<?php
if ( ! defined( 'ABSPATH' ) ) {
  exit;
}
?>
<div class="wrap">
  <?php include __DIR__ . '/page-header.php'; ?>
  <?php include __DIR__ . '/notices.php'; ?>

  <p><?php esc_html_e( 'This test sends an email using standard wp_mail function.', 'mailtrap-for-wp' ); ?></p>
  <?php if ( 'transactional' === $config['mode'] ) : ?>
    <p><strong><?php esc_html_e( 'Live mode: this sends to an actual recipient.', 'mailtrap-for-wp' ); ?></strong></p>
  <?php endif; ?>

  <form action="<?php echo esc_url( admin_url( 'admin.php?page=mailtrap-test' ) ); ?>" method="post">
    <?php wp_nonce_field( 'mailtrap_test_action' ); ?>

    <table class="form-table">
      <tr>
        <th scope="row"><label for="mailtrap-test-to"><?php esc_html_e( 'To', 'mailtrap-for-wp' ); ?></label></th>
        <td><input id="mailtrap-test-to" type="email" name="to" value="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>" required /></td>
      </tr>
      <tr>
        <th scope="row"><label for="mailtrap-test-message"><?php esc_html_e( 'Message', 'mailtrap-for-wp' ); ?></label></th>
        <td><textarea id="mailtrap-test-message" name="message" rows="5"><?php echo esc_textarea( __( 'This is a Mailtrap for Wordpress Plugin test email.', 'mailtrap-for-wp' ) ); ?></textarea></td>
      </tr>
      <tr>
        <th scope="row"><?php esc_html_e( 'Debug', 'mailtrap-for-wp' ); ?></th>
        <td>
          <label>
            <input type="checkbox" name="smtp_debug" value="1" <?php checked( $show_debug ); ?> />
            <?php esc_html_e( 'Show SMTP debug output', 'mailtrap-for-wp' ); ?>
          </label>
        </td>
      </tr>
      <tr>
        <th></th>
        <td><button type="submit" class="button button-primary"><?php esc_html_e( 'Send', 'mailtrap-for-wp' ); ?></button></td>
      </tr>
    </table>
  </form>

  <?php if ( ! empty( $debug_log ) ) : ?>
    <div class="mailtrap-debug-log">
      <h3><?php esc_html_e( 'SMTP Debug Log', 'mailtrap-for-wp' ); ?></h3>
      <pre style="background: #f0f0f0; padding: 10px; overflow: auto; max-height: 300px;"><?php echo esc_html( $debug_log ); ?></pre>
    </div>
  <?php endif; ?>
</div>
