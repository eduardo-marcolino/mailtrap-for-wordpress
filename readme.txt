=== Mailtrap for WordPress ===
Contributors: eduardo.marcolino
Tags: mailtrap, smtp, mailtrap for wp, email, email test, smtp test, email sandbox, transactional email
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.8
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Send WordPress emails via Mailtrap Transactional Stream or capture test emails safely with Mailtrap Email Sandbox.

== Description ==

**IMPORTANT: This is a 3rd-party and non-official plugin**

This plugin connects WordPress's standard `wp_mail()` function to Mailtrap SMTP.

* **Email Sandbox:** safely capture test emails (`sandbox.smtp.mailtrap.io`) without delivering them to real customers.
* **Transactional Stream:** send live WordPress emails (`live.smtp.mailtrap.io`) through a verified Mailtrap sending domain.
* **Test page:** send a test email from WordPress Admin with optional on-demand SMTP debug output.
* **Sandbox inbox viewer:** optionally inspect captured Sandbox messages using a separate Sandbox API token.

Existing v0.7 settings are automatically preserved in Email Sandbox mode when upgrading.

== Installation ==

Setting up Mailtrap for WordPress is very simple. Follow these easy steps:

1. Upload the plugin to your `/wp-content/plugins/` directory.
2. Activate the plugin in your WordPress admin.
3. Go to the Settings menu and click on Mailtrap.
4. Choose **Email Sandbox** or **Transactional Stream**, enter your SMTP credentials, and save.

== Screenshots ==

1. Access data setup
2. Test page
3. Inboxes listing (Requires API Token)
4. Email reader (Requires API Token)

== Changelog ==

= 0.8 =
* Added separate Email Sandbox (`sandbox.smtp.mailtrap.io`) and Transactional Stream (`live.smtp.mailtrap.io`) modes with isolated credentials
* Preserved v0.7 settings automatically in Sandbox-only mode on upgrade
* Migrated the Sandbox message viewer to the current Mailtrap Sandbox REST API (`/api/sandboxes`) with Bearer auth and pagination
* Improved admin security: capability checks, CSRF checks, sanitization/escaping, masked credential fields, `wp-config.php` constant overrides, and sandboxed iframe email previews
* Added optional on-demand SMTP debug output on the test page
* Updated compatibility for PHP 7.4+ and WordPress 7.2

= 0.7 =
* Adding email reader using mailtrap API
* Updating plugin assets

= 0.6 =
* Updating Changelog

= 0.5 =
* Fixing wp_mail from mail and name header
* Improving error message

= 0.4 =
* Fixing PHPMailer namespace

= 0.3 =
* Updating Mailtrap smtp server
* Small interface improvements

= 0.2 =
* Updating readme file to match Mailtrap request
* Updating banner and logo

= 0.1 =
* First version of the plugin released
