<?php
/**
 * Vanryx API Client
 */

if (!defined('ABSPATH')) {
    exit;
}

class Vanryx_API {
    private $api_key;
    private $base_url = 'https://api.vanryx.com/api/v1';

    public function __construct($api_key) {
        $this->api_key = $api_key;
    }

    /**
     * Create a payment invoice
     *
     * @param array $args
     * @return array|WP_Error
     */
    public function create_invoice($args) {
        $endpoint = '/payment/invoice';
        
        $response = wp_remote_post($this->base_url . $endpoint, array(
            'headers' => array(
                'Merchant-API-Key' => $this->api_key,
                'Content-Type'     => 'application/json',
                'Accept'           => 'application/json',
            ),
            'body'    => wp_json_encode($args),
            'timeout' => 45,
        ));

        if (is_wp_error($response)) {
            return $response;
        }

        $status_code = wp_remote_retrieve_response_code($response);
        $body        = json_decode(wp_remote_retrieve_body($response), true);

        if ($status_code >= 200 && $status_code < 300) {
            return $body;
        }

        if ($status_code === 422 && isset($body['errors'])) {
            $messages = array();
            foreach ($body['errors'] as $field => $errors) {
                $messages[] = $field . ': ' . implode(', ', $errors);
            }
            return new WP_Error('vanryx_validation_error', implode('; ', $messages));
        }

        $message = isset($body['message']) ? $body['message'] : __('Unknown error occurred with Vanryx API.', 'vanryx-crypto-payment-gateway');
        return new WP_Error('vanryx_api_error', $message);
    }
}
