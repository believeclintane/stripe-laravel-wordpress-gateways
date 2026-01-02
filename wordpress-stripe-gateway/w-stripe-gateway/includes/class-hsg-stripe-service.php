<?php
if (!defined('ABSPATH')) exit;

use Stripe\StripeClient;

class HSG_Stripe_Service
{
    private StripeClient $stripe;

    public function __construct()
    {
        $secret = defined('HSG_STRIPE_SECRET') ? HSG_STRIPE_SECRET : get_option('hsg_stripe_secret');
        if (!$secret) {
            throw new Exception('Stripe secret key not configured. Define HSG_STRIPE_SECRET in wp-config.php (recommended).');
        }
        $this->stripe = new StripeClient($secret);
    }

    public function create_checkout_session(int $amount, string $currency, string $reference, ?string $email = null): array
    {
        $session = $this->stripe->checkout->sessions->create([
            'mode' => 'payment',
            'customer_email' => $email ?: null,
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => $currency,
                    'unit_amount' => $amount,
                    'product_data' => [
                        'name' => 'Order ' . $reference,
                    ],
                ],
            ]],
            'success_url' => home_url('/?hsg_payment=success&ref=' . urlencode($reference)),
            'cancel_url'  => home_url('/?hsg_payment=cancel&ref=' . urlencode($reference)),
            'metadata' => [
                'reference' => $reference,
            ],
        ]);

        return ['id' => $session->id, 'url' => $session->url];
    }
}
