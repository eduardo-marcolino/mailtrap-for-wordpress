<?php
if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

$current_page = isset( $_GET['page'] ) && is_string( $_GET['page'] )
  ? sanitize_key( wp_unslash( $_GET['page'] ) )
  : '';
?>
<h2><?php esc_html_e( 'Mailtrap for WordPress', 'mailtrap-for-wp' ); ?></h2>

<h2 class="nav-tab-wrapper">
  <a href="<?php echo esc_url( admin_url( 'options-general.php?page=mailtrap-settings' ) ); ?>" class="nav-tab <?php echo 'mailtrap-settings' === $current_page ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'Account Settings', 'mailtrap-for-wp' ); ?></a>
  <a href="<?php echo esc_url( admin_url( 'admin.php?page=mailtrap-test' ) ); ?>" class="nav-tab <?php echo 'mailtrap-test' === $current_page ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'Run a test', 'mailtrap-for-wp' ); ?></a>
  <?php if ( '' !== MailtrapPlugin::credential( 'sandbox_api_token', 'MAILTRAP_WP_SANDBOX_API_TOKEN' ) ) : ?>
  <a href="<?php echo esc_url( admin_url( 'admin.php?page=mailtrap-inbox' ) ); ?>" class="nav-tab <?php echo 'mailtrap-inbox' === $current_page ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'Inbox', 'mailtrap-for-wp' ); ?></a>
  <?php endif; ?>
</h2>
