<?php
if (!defined('ABSPATH')) exit;

use Stripe\Webhook;

class HSG_REST_Webhook
{
    public function register_routes(): void
    {
        add_action('rest_api_init', function () {
            register_rest_route('hemera-stripe/v1', '/webhook', [
                'methods' => 'POST',
                'callback' => [$this, 'handle'],
                'permission_callback' => '__return_true',
            ]);
        });
    }

    public function handle(WP_REST_Request $request)
    {
        $payload = $request->get_body();
        $sig = $request->get_header('stripe-signature');

        $secret = defined('HSG_STRIPE_WEBHOOK_SECRET') ? HSG_STRIPE_WEBHOOK_SECRET : get_option('hsg_stripe_webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sig, $secret);
        } catch (Throwable $e) {
            return new WP_REST_Response(['error' => 'Invalid signature'], 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $reference = $session->metadata->reference ?? null;

            if ($reference) {
                $key = 'hsg_payment_' . $reference;
                $payment = get_option($key);

                if (is_array($payment)) {
                    $payment['status'] = 'paid';
                    $payment['stripe_payment_intent'] = $session->payment_intent ?? null;
                    $payment['paid_at'] = time();
                    update_option($key, $payment, false);
                }
            }
        }

        return new WP_REST_Response(['received' => true], 200);
    }
}
