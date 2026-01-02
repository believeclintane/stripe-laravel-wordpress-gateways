<?php
if (!defined('ABSPATH')) exit;

class HSG_Shortcode
{
    public function register(): void
    {
        add_shortcode('stripe_checkout', [$this, 'render']);
        add_action('wp_ajax_hsg_create_session', [$this, 'create_session']);
        add_action('wp_ajax_nopriv_hsg_create_session', [$this, 'create_session']);
    }

    public function render($atts): string
    {
        $atts = shortcode_atts([
            'amount' => '1000',
            'currency' => 'gbp',
            'label' => 'Pay Now',
        ], $atts);

        wp_enqueue_script('hsg-checkout');

        $amount = (int)$atts['amount'];
        $currency = sanitize_text_field($atts['currency']);
        $label = sanitize_text_field($atts['label']);

        return sprintf(
            '<button class="hsg-pay-btn" data-amount="%d" data-currency="%s">%s</button>',
            $amount,
            esc_attr($currency),
            esc_html($label)
        );
    }

    public function create_session(): void
    {
        check_ajax_referer('hsg_nonce', 'nonce');

        $amount = isset($_POST['amount']) ? (int)$_POST['amount'] : 0;
        $currency = isset($_POST['currency']) ? sanitize_text_field($_POST['currency']) : 'gbp';

        if ($amount < 50) {
            wp_send_json_error(['message' => 'Amount too low'], 400);
        }

        $reference = 'WP-' . strtoupper(wp_generate_password(10, false, false));

        // Store as pending (minimal demo). For production, use a custom DB table.
        update_option('hsg_payment_' . $reference, [
            'status' => 'pending',
            'amount' => $amount,
            'currency' => $currency,
            'created_at' => time(),
        ], false);

        try {
            $svc = new HSG_Stripe_Service();
            $session = $svc->create_checkout_session($amount, $currency, $reference);

            wp_send_json_success([
                'reference' => $reference,
                'checkout_url' => $session['url'],
            ]);
        } catch (Throwable $e) {
            wp_send_json_error(['message' => $e->getMessage()], 500);
        }
    }
}
