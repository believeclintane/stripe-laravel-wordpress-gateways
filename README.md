# Stripe Gateways (Laravel + WordPress)

This repository contains **upload-ready** starter implementations for a custom Stripe payment flow using:

- **Laravel**: Stripe Checkout + webhook verification (recommended pattern)
- **WordPress**: Custom plugin providing a shortcode to start Stripe Checkout + REST webhook endpoint

## Why Stripe Checkout + Webhooks

Stripe Checkout handles SCA/3DS, card UI, and payment method complexity. Your application should only mark payments as **paid** after Stripe confirms via **webhook**.

## Contents

- `laravel-stripe-gateway/` – drop-in files to add to an existing Laravel app
- `wordpress-stripe-gateway/` – a complete WordPress plugin folder

## Quick Start

### Laravel
1. Copy the contents of `laravel-stripe-gateway/` into your Laravel project (see that folder's README).
2. Set `.env` values: `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_CURRENCY`.
3. Run migrations and test with Stripe CLI.

### WordPress
1. Copy `wordpress-stripe-gateway/hemera-stripe-gateway/` into `wp-content/plugins/`.
2. Install dependencies with Composer inside the plugin folder (`composer install`).
3. Set Stripe keys in `wp-config.php`.
4. Activate plugin, add shortcode to a page.

---

## Security notes
- **Do not** trust query-string `success` redirects as proof of payment.
- Verify webhook signatures using `STRIPE_WEBHOOK_SECRET` / `whsec_...`.
- Store Stripe IDs (`session.id`, `payment_intent`) to support reconciliation.

