<?php
use Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType;

/**
 * Vanryx Blocks Support
 */
final class WC_Vanryx_Blocks_Support extends AbstractPaymentMethodType {

	/**
	 * Payment method name defined by the gateway.
	 *
	 * @var string
	 */
	protected $name = 'vanryx';

	/**
	 * Initializes the payment method type.
	 */
	public function initialize() {
		$this->settings = get_option( 'woocommerce_vanryx_settings', [] );
	}

	/**
	 * Returns if this payment method should be active.
	 *
	 * @return boolean
	 */
	public function is_active() {
		return ! empty( $this->settings['enabled'] ) && 'yes' === $this->settings['enabled'];
	}

	/**
	 * Returns an array of scripts/plugin IDs to register for this payment method.
	 *
	 * @return string[]
	 */
	public function get_payment_method_script_handles() {
		$script_path       = '/assets/js/vanryx-blocks.js';
		$script_asset_path = plugin_dir_path( __DIR__ ) . 'assets/js/vanryx-blocks.asset.php';
		$script_url        = plugins_url( $script_path, __DIR__ );
		
		$dependencies = [ 'wp-element', 'wp-html-entities', 'wp-i18n', 'wc-blocks-registry', 'wc-settings' ];
		$version      = '1.0.0';

		if ( file_exists( $script_asset_path ) ) {
			$asset        = require $script_asset_path;
			$dependencies = $asset['dependencies'];
			$version      = $asset['version'];
		}

		wp_register_script(
			'vanryx-blocks-integration',
			$script_url,
			$dependencies,
			$version,
			true
		);

		if ( function_exists( 'wp_set_script_translations' ) ) {
			wp_set_script_translations( 'vanryx-blocks-integration', 'vanryx-crypto-payment-gateway' );
		}

		return [ 'vanryx-blocks-integration' ];
	}

	/**
	 * Returns an array of key=>value pairs of data made available to the payment method client side.
	 *
	 * @return array
	 */
	public function get_payment_method_data() {
		return [
			'title'       => $this->get_setting( 'title', __( 'Vanryx', 'vanryx-crypto-payment-gateway' ) ),
			'description' => $this->get_setting( 'description', __( 'Pay securely with cryptocurrencies via Vanryx.', 'vanryx-crypto-payment-gateway' ) ),
			'icon'        => plugins_url( 'assets/images/vanryx-icon.png', VANRYX_WC_PLUGIN_FILE ),
			'supports'    => array_filter( $this->get_supported_features() ),
		];
	}

	/**
	 * Get setting from the gateway settings.
	 */
	protected function get_setting( $key, $default = '' ) {
		return isset( $this->settings[ $key ] ) ? $this->settings[ $key ] : $default;
	}

	/**
	 * Get supported features.
	 */
	public function get_supported_features() {
		$gateway = new WC_Gateway_Vanryx();
		return $gateway->supports;
	}
}
