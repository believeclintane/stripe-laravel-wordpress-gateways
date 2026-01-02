# Laravel Stripe Checkout Gateway (Drop-in)

These files are designed to be copied into an **existing Laravel 10/11** application.

## 1) Install dependency

```bash
composer require stripe/stripe-php
```

## 2) Add .env values

```env
STRIPE_SECRET=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...
STRIPE_CURRENCY=gbp
```

## 3) Add Stripe config to `config/services.php`

Add:

```php
'stripe' => [
    'secret' => env('STRIPE_SECRET'),
    'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
    'currency' => env('STRIPE_CURRENCY', 'gbp'),
],
```

## 4) Copy files

Copy the following into your Laravel project:

- `app/Models/Payment.php`
- `app/Http/Controllers/StripeCheckoutController.php`
- `app/Http/Controllers/StripeWebhookController.php`
- `database/migrations/*_create_payments_table.php`
- `resources/views/payment-status.blade.php`

## 5) Add routes

Append this into your `routes/web.php` (or `routes/api.php` for the checkout endpoint):

```php
use App\Http\Controllers\StripeCheckoutController;
use App\Http\Controllers\StripeWebhookController;

Route::post('/api/checkout', [StripeCheckoutController::class, 'create']);
Route::get('/payment/success', [StripeCheckoutController::class, 'success']);
Route::get('/payment/cancel', [StripeCheckoutController::class, 'cancel']);
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle']);
```

## 6) Run migration

```bash
php artisan migrate
```

## 7) Test webhooks locally (Stripe CLI)

```bash
stripe login
stripe listen --forward-to http://localhost:8000/stripe/webhook
```

Copy the `whsec_...` into `STRIPE_WEBHOOK_SECRET`.

Trigger a test event:

```bash
stripe trigger checkout.session.completed
```

## Notes

- **Do not** mark payments as paid on `success_url`. Only do it in the webhook handler.
- This starter tracks a simple `payments` table and marks rows `paid` when Stripe confirms.
