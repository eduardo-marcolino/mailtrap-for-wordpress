# Mailtrap for WordPress

**IMPORTANT: This is a 3rd-party and non-official plugin.**

Send WordPress emails through **Mailtrap Email Sandbox** (for testing/staging) or **Mailtrap Transactional Stream** (for live delivery) via WordPress's standard `wp_mail()` function.

## Features

- **Email Sandbox:** capture test emails safely via `sandbox.smtp.mailtrap.io` without delivering to real recipients.
- **Transactional Stream:** deliver live WordPress notifications via `live.smtp.mailtrap.io` using a verified sending domain.
- Separate SMTP credentials for Sandbox and Transactional modes. Existing v0.7 settings are preserved as Sandbox-only configuration until saved.
- Send a test email directly from **Settings → Mailtrap → Run a test**, with optional on-demand SMTP debug output.
- Optional read-only Sandbox message browser using a separate Sandbox API token.

## Credential constants (optional)

On managed deployments, you can define secrets in `wp-config.php` instead of storing them in the database:

```php
define( 'MAILTRAP_WP_SANDBOX_PASSWORD', getenv( 'MAILTRAP_WP_SANDBOX_PASSWORD' ) );
define( 'MAILTRAP_WP_LIVE_PASSWORD', getenv( 'MAILTRAP_WP_LIVE_PASSWORD' ) );
define( 'MAILTRAP_WP_SANDBOX_API_TOKEN', getenv( 'MAILTRAP_WP_SANDBOX_API_TOKEN' ) );
```

## Local development

```sh
docker compose up -d
```

WordPress will be available at `http://127.0.0.1:8007`.
