<?php
/**
 * Plugin Name: Vanryx Crypto Payment Gateway
 * Plugin URI: https://github.com/vanryx/vanryx-woocommerce
 * Description: Accept payments via Vanryx in your WooCommerce store.
 * Version: 1.0.0
 * Author: Vanryx
 * Author URI: https://vanryx.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 5.0
 * WC tested up to: 8.0
 * Requires Plugins: woocommerce
 *
 * Text Domain: vanryx-crypto-payment-gateway
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define( 'VANRYX_WC_PLUGIN_FILE', __FILE__ );

/**
 * Initialize the Vanryx Gateway
 */
add_action('plugins_loaded', 'vanryx_gateway_init', 11);

function vanryx_gateway_init() {
    if (!class_exists('WC_Payment_Gateway')) {
        return;
    }

    require_once plugin_dir_path(__FILE__) . 'includes/class-vanryx-api.php';
    require_once plugin_dir_path(__FILE__) . 'includes/class-wc-vanryx-gateway.php';

    add_filter('woocommerce_payment_gateways', 'vanryx_add_to_gateways');

    // Register Blocks support
    if (class_exists('Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType')) {
        require_once plugin_dir_path(__FILE__) . 'includes/class-wc-vanryx-blocks-support.php';
        add_action('woocommerce_blocks_payment_method_type_registration', function($payment_method_registry) {
            $payment_method_registry->register(new WC_Vanryx_Blocks_Support());
        });
    }
}

/**
 * Declare HPOS compatibility
 */
add_action('before_woocommerce_init', function() {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('cart_checkout_blocks', __FILE__, true);
    }
});

/**
 * Add the gateway to WooCommerce
 *
 * @param array $gateways
 * @return array
 */
function vanryx_add_to_gateways($gateways) {
    $gateways[] = 'WC_Gateway_Vanryx';
    return $gateways;
}

/**
 * Plugin links
 */
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'vanryx_gateway_action_links');

function vanryx_gateway_action_links($links) {
    $settings_link = '<a href="admin.php?page=wc-settings&tab=checkout&section=vanryx">' . __('Settings', 'vanryx-crypto-payment-gateway') . '</a>';
    array_unshift($links, $settings_link);
    return $links;
}
