# Vanryx WooCommerce Payment Gateway

Accept cryptocurrency and digital asset payments seamlessly in your WooCommerce store with Vanryx. Designed for high performance, modern architecture, and effortless integration.

## Features

- **Low Fees & Free Transfers**: Starting at `0.5%` transaction fees with `0%` internal transfers.
- **No-KYC Onboarding**: Fast, frictionless setup to start accepting payments immediately.
- **Supported Assets**: Accept top cryptocurrencies and stablecoins including **SOL, ETH, TRON, XRP, BTC, DOGE, BCH, BNB, LTC, USDT (TRC20), and USDC (ETH)**.
- **WooCommerce Blocks & Classic Support**: Fully compatible with both the modern WooCommerce Checkout Blocks and traditional Classic Checkout.
- **HPOS Ready**: Fully optimized for High-Performance Order Storage (HPOS).
- **Robust Webhook Handling**: Secure token-verified webhook callbacks with automated order status synchronization, overpayment detection, and expiration handling.

---

## Requirements

- **WordPress**: 5.8 or higher
- **WooCommerce**: 5.0 or higher
- **PHP**: 7.4 or higher
- **PHP Extensions**: `curl`, `json`

---

## Installation

1. Download the latest release package directly:
   [vanryx-woocommerce.zip](https://github.com/Vanryx/vanryx-woocommerce/releases/download/v1.0.0/vanryx-woocommerce.zip)
2. Log in to your WordPress Admin Dashboard.
3. Navigate to **Plugins > Add New** and click **Upload Plugin**.
4. Select the downloaded `vanryx-woocommerce.zip` file and click **Install Now**.

![Select Plugin ZIP](assets/screenshots/01-select-zip.png)

5. Once unpacked, click **Activate Plugin**.

![Installed and Activate Plugin](assets/screenshots/02-installed-activate.png)

6. Confirm the plugin is active in your **Plugins > Installed Plugins** list.

![Installed Plugins List](assets/screenshots/03-plugins-list.png)

---

## Configuration

1. Navigate to **WooCommerce > Settings > Payments**.
2. Locate **Vanryx** in the payment gateways list and click **Manage** (or **Set up**).
3. Configure your core gateway settings (**Enable Vanryx Payment**, **Title**, **Description**, **Merchant API Key**):

![Gateway Settings Top](assets/screenshots/04-gateway-settings-top.png)

4. Configure advanced webhook and order handling settings (**Callback URL**, **Invoice Lifetime**, **Fee Paid By Payer**, **Under Paid Coverage**, **Fulfilled Order Status**, **Debug Log**):

![Gateway Settings Bottom](assets/screenshots/05-gateway-settings-bottom.png)

5. Copy the generated **Callback URL** and paste it into your Vanryx Dashboard webhook configuration.
6. Click **Save changes**.

---

## Webhook Events & Order Status Mapping

Vanryx communicates with your WooCommerce store securely via webhook callbacks. The plugin maps webhook events to WooCommerce order statuses and notes as follows:

| Event / Status | Action & Order Status Transition |
| :--- | :--- |
| `transaction.pending` | Adds an idempotent order note: *"Vanryx: Payment pending."* |
| `transaction.confirmed` / `Confirmed` | **Fully Paid:** Completes payment (`payment_complete()`) and updates order status to your configured **Fulfilled Order Status** (`processing` or `completed`). <br>**Partial Payment:** Records remaining amount due and logs a partial payment note without fulfilling the order. |
| `Overpaid` | Detects excess funds, records the overpayment amount, completes payment (`payment_complete()`), and updates order status to `completed`. |
| `transaction.expired` / `Expired` | Automatically cancels the order (`cancelled`) if the payment window expires (unless already completed). |

---

## Troubleshooting & FAQ

### No payment methods appear at checkout
- Ensure the gateway is **Enabled** in **WooCommerce > Settings > Payments**.
- Verify that your currency is supported and that your store meets the minimum WooCommerce requirements.
- **Classic Checkout Fallback:** If payment methods do not appear when using custom checkout blocks or incompatible themes, switch to WooCommerce Classic Checkout or ensure your theme fully supports WooCommerce Cart & Checkout Blocks.

### Webhook verification failing or orders not updating
- Verify that the **Callback URL** in your WooCommerce Vanryx settings matches your Vanryx Dashboard webhook settings exactly.
- Check that your **Callback Token** matches on both ends.
- Enable **Debug Log** in the Vanryx gateway settings and review the logs under **WooCommerce > Status > Logs** (select source `vanryx-woocommerce`).

---

## License

This plugin is open-source software licensed under the [GNU General Public License v2.0 or later](https://www.gnu.org/licenses/gpl-2.0.html).
