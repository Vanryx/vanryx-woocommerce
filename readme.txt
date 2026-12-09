=== Vanryx Crypto Payment Gateway ===
Contributors: vanryx
Tags: cryptocurrency, crypto payments, bitcoin, usdt, payment gateway
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Accept cryptocurrency and digital asset payments seamlessly in your WooCommerce store with Vanryx.

== Description ==

Accept cryptocurrency and digital asset payments seamlessly in your WooCommerce store with Vanryx. Designed for high performance, modern architecture, and effortless integration.

### Key Features
- **Low Fees & Free Transfers**: Starting at `0.5%` transaction fees with `0%` internal transfers.
- **No-KYC Onboarding**: Fast, frictionless setup to start accepting payments immediately.
- **Supported Assets**: Accept top cryptocurrencies and stablecoins including **SOL, ETH, TRON, XRP, BTC, DOGE, BCH, BNB, LTC, USDT (TRC20), and USDC (ETH)**.
- **WooCommerce Blocks & Classic Support**: Fully compatible with both the modern WooCommerce Checkout Blocks and traditional Classic Checkout.
- **HPOS Ready**: Fully optimized for High-Performance Order Storage (HPOS).
- **Robust Webhook Handling**: Secure token-verified webhook callbacks with automated order status synchronization, overpayment detection, and expiration handling.

== External services ==
This plugin uses the Vanryx API (`https://api.vanryx.com/api/v1`) to create payment invoices and handle callbacks. When a user checks out, the order details (including amounts and currencies) are sent to Vanryx to generate a payment request. Webhooks are used to securely update the WooCommerce order status once payment is confirmed.

Please review the Vanryx Terms of Service and Privacy Policy at `https://vanryx.com` for details on how data is handled.

== Installation ==

1. Download the latest release package directly: `vanryx-woocommerce.zip`
2. Log in to your WordPress Admin Dashboard.
3. Navigate to **Plugins > Add New** and click **Upload Plugin**.
4. Select the downloaded `vanryx-woocommerce.zip` file and click **Install Now**.
5. Once unpacked, click **Activate Plugin**.
6. Confirm the plugin is active in your **Plugins > Installed Plugins** list.

== Frequently Asked Questions ==

= No payment methods appear at checkout =
- Ensure the gateway is **Enabled** in **WooCommerce > Settings > Payments**.
- Verify that your currency is supported and that your store meets the minimum WooCommerce requirements.
- **Classic Checkout Fallback:** If payment methods do not appear when using custom checkout blocks or incompatible themes, switch to WooCommerce Classic Checkout or ensure your theme fully supports WooCommerce Cart & Checkout Blocks.

= Webhook verification failing or orders not updating =
- Verify that the **Callback URL** in your WooCommerce Vanryx settings matches your Vanryx Dashboard webhook settings exactly.
- Check that your **Callback Token** matches on both ends.
- Enable **Debug Log** in the Vanryx gateway settings and review the logs under **WooCommerce > Status > Logs** (select source `vanryx-woocommerce`).

== Screenshots ==

1. Select Plugin ZIP file and click Install Now (assets/screenshots/01-select-zip.png)
2. Plugin installed and Activate Plugin screen (assets/screenshots/02-installed-activate.png)
3. Installed plugins list showing Vanryx Crypto Payment Gateway (assets/screenshots/03-plugins-list.png)
4. Vanryx gateway settings - top settings (assets/screenshots/04-gateway-settings-top.png)
5. Vanryx gateway settings - bottom settings and webhook callback URL (assets/screenshots/05-gateway-settings-bottom.png)

== Changelog ==

= 1.0.0 =
* Initial release of Vanryx Crypto Payment Gateway.
* Support for Checkout Blocks, Classic Checkout, and HPOS.
* Secure webhook callback processing with overpayment detection, partial payment notes, and expiration handling.
