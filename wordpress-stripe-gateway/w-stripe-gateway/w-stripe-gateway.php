<?php
/**
 * Plugin Name: Stripe Gateway (Custom)
 * Description: Custom Stripe Checkout + Webhook for WordPress.
 * Version: 1.0.0
 * Author: Your Name
 */

if (!defined('ABSPATH')) exit;

define('HSG_PATH', plugin_dir_path(__FILE__));
define('HSG_URL', plugin_dir_url(__FILE__));
// Load Composer autoload (run `composer install` in plugin folder)
if (file_exists(HSG_PATH . 'vendor/autoload.php')) {
    require_once HSG_PATH . 'vendor/autoload.php';
} else {
    // Fail gracefully in WP admin if dependencies are missing
    add_action('admin_notices', function () {
        echo '<div class="notice notice-error"><p><strong>Hemera Stripe Gateway:</strong> Please run <code>composer install</code> inside the plugin folder.</p></div>';
    });
    return;
}

require_once HSG_PATH . 'includes/class-hsg-stripe-service.php';
require_once HSG_PATH . 'includes/class-hsg-rest-webhook.php';
require_once HSG_PATH . 'includes/class-hsg-shortcode.php';

add_action('wp_enqueue_scripts', function () {
    wp_register_script('hsg-checkout', HSG_URL . 'assets/checkout.js', ['jquery'], '1.0.0', true);
    wp_localize_script('hsg-checkout', 'HSG', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('hsg_nonce'),
    ]);
});

add_action('init', function () {
    (new HSG_Shortcode())->register();
    (new HSG_REST_Webhook())->register_routes();
});