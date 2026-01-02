<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Stripe\StripeClient;

class StripeCheckoutController extends Controller
{
    private StripeClient $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret'));
    }

    /**
     * Create a Stripe Checkout Session and return the hosted Checkout URL.
     *
     * POST /api/checkout
     * Body: { "amount": 2500, "email": "customer@example.com" }
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:50'], // minor units (e.g., pence)
            'email'  => ['nullable', 'email'],
        ]);

        $reference = 'PAY-' . Str::upper(Str::random(10));

        $payment = Payment::create([
            'reference' => $reference,
            'status'    => 'pending',
            'amount'    => $validated['amount'],
            'currency'  => config('services.stripe.currency', 'gbp'),
        ]);

        $session = $this->stripe->checkout->sessions->create([
            'mode' => 'payment',
            'customer_email' => $validated['email'] ?? null,
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => $payment->currency,
                    'unit_amount' => $payment->amount,
                    'product_data' => [
                        'name' => 'Order ' . $payment->reference,
                    ],
                ],
            ]],
            // IMPORTANT: never mark paid on success_url; webhook is the source of truth.
            'success_url' => url('/payment/success?ref=' . $payment->reference),
            'cancel_url'  => url('/payment/cancel?ref=' . $payment->reference),
            'metadata' => [
                'reference'  => $payment->reference,
                'payment_id' => (string) $payment->id,
            ],
        ]);

        $payment->update(['stripe_session_id' => $session->id]);

        return response()->json([
            'reference'    => $payment->reference,
            'checkout_url' => $session->url,
        ]);
    }

    public function success(Request $request)
    {
        return view('payment-status', [
            'title' => 'Payment received',
            'message' => 'Thanks. We are confirming your payment. If it does not update within a minute, contact support with your reference.',
            'ref' => $request->query('ref'),
        ]);
    }

    public function cancel(Request $request)
    {
        return view('payment-status', [
            'title' => 'Payment cancelled',
            'message' => 'Your payment was cancelled. You can try again when ready.',
            'ref' => $request->query('ref'),
        ]);
    }
}
