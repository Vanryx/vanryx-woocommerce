# Vanryx WooCommerce Payment Gateway

Accept payments via Vanryx in your WooCommerce store. Vanryx allows you to accept cryptocurrencies and other assets seamlessly.

## Features

- Easy integration with Vanryx API.
- **Support for WooCommerce Checkout Blocks.**
- **Compatible with High-Performance Order Storage (HPOS).**
- **Structured Webhook Logging** for better diagnostics.
- Secure webhook handling with secret tokens.
- Configurable invoice lifetime and fee settings.
- Automatic order status updates.

## Installation

1. Download the `vanryx-woocommerce.zip` file.
2. Go to your WordPress admin dashboard.
3. Navigate to **Plugins > Add New**.
4. Click **Upload Plugin** and select the downloaded zip file.
5. Click **Install Now** and then **Activate**.

## Configuration

1. Navigate to **WooCommerce > Settings > Payments**.
2. Find **Vanryx** and click **Finish set up** or **Manage**.
3. Enable the gateway.
4. Enter your **Merchant API Key** from the Vanryx Dashboard.
5. Copy the **Callback URL** displayed in the settings and paste it into your Vanryx Dashboard webhook settings.
6. Save changes.

## Requirements

- WordPress 5.8+
- WooCommerce 5.0+
- PHP 7.4+
- curl and json PHP extensions.

## License

This plugin is open-source software licensed under the [GNU General Public License v2.0 or later](https://www.gnu.org/licenses/gpl-2.0.html).

