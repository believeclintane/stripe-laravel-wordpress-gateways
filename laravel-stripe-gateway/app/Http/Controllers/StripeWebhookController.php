<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (\Throwable $e) {
            Log::warning('Stripe webhook signature verification failed', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        switch ($event->type) {
            case 'checkout.session.completed':
                $session = $event->data->object;

                $paymentId = $session->metadata->payment_id ?? null;
                $reference = $session->metadata->reference ?? null;

                $payment = null;
                if ($paymentId) {
                    $payment = Payment::find($paymentId);
                } elseif ($reference) {
                    $payment = Payment::where('reference', $reference)->first();
                }

                if ($payment && $payment->status !== 'paid') {
                    $payment->update([
                        'status' => 'paid',
                        'stripe_payment_intent_id' => $session->payment_intent ?? null,
                    ]);
                }
                break;

            default:
                // Ignore unhandled events
                break;
        }

        return response()->json(['received' => true]);
    }
}
