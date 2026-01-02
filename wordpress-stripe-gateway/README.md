# WordPress – Stripe Gateway (Custom Plugin)

This is a complete WordPress plugin that:

- Adds shortcode: `[stripe_checkout amount="1000" currency="gbp" label="Pay Now"]`
- Creates a Stripe Checkout Session via AJAX
- Receives Stripe webhooks via REST endpoint: `/wp-json/w-stripe/v1/webhook`

## Install

1. Copy `w-stripe-gateway/` into `wp-content/plugins/`
2. In the plugin folder, run:

```bash
composer install
```

## Configure keys (recommended)

In `wp-config.php`:

```php
define('HSG_STRIPE_SECRET', 'sk_test_...');
define('HSG_STRIPE_WEBHOOK_SECRET', 'whsec_...');
```

## Activate and use

- Activate ** Stripe Gateway (Custom)** in WP Admin
- Add the shortcode to a page.

## Notes

- This starter stores payment state in WordPress options `hsg_payment_{REF}`.
- For production, replace that with a custom DB table or WooCommerce order meta.
