<?php

use App\Http\Controllers\StripeCheckoutController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Route;

// Create a Checkout Session (returns JSON with checkout_url)
Route::post('/api/checkout', [StripeCheckoutController::class, 'create']);

// User redirect pages (informational only)
Route::get('/payment/success', [StripeCheckoutController::class, 'success']);
Route::get('/payment/cancel', [StripeCheckoutController::class, 'cancel']);

// Stripe webhook endpoint (source of truth)
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle']);
