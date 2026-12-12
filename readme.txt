=== CryptoEx DeFi Yield Screener & 1-Click Zap ===
Contributors: tommyvideo
Tags: defi, yield, apy, staking, zap
Requires at least: 5.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Embed a live DeFi Yield & APY Screener across 24+ blockchains and a 1-Click Liquidity Zap Terminal directly on your WordPress site.

== Description ==
CryptoEx DeFi Yield Screener & 1-Click Zap allows WordPress webmasters, DeFi bloggers, and crypto platforms to embed high-yield liquidity pool comparisons and instant staking widgets.

### Features
* **DeFi Yield & APY Screener**: Discover top fee APRs, liquidity pools, and vaults across 24+ blockchains (Solana, Base, Ethereum, Arbitrum, BSC, Polygon, and more).
* **1-Click DeFi Zap**: Allows users to zap any single token directly into LP pools and vaults with automated multi-token routing and slippage protection.
* **Auto Page Generation**: Instantly sets up ready-to-use `/defi-yield-screener` and `/defi-zap-terminal` pages.
* **Responsive & Mobile Ready**: Clean, modern dark/light mode widgets with custom dimensions.

== Installation ==
1. Upload the `cryptoex-defi-yield-zap` folder to the `/wp-content/plugins/` directory, or install the `.zip` file via Plugins -> Add New -> Upload Plugin.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Automatically generated pages will appear in your Pages menu.
4. Customize settings in WordPress Admin under **CryptoEx DeFi Yield**.

== Shortcodes ==
* `[cryptoex_yield_screener]` - Embeds the full yield screener table.
* `[cryptoex_yield_screener chain="solana" height="900px"]` - Embeds the yield screener filtered by chain and custom height.
* `[cryptoex_zap_terminal]` - Embeds the 1-click zap interface.

== External services ==
This plugin connects to external services hosted on `cryptoex.online` to display live DeFi yield data and the 1-Click Zap terminal inside embedded iframes:

* **CryptoEx DeFi Yield Screener** (`https://cryptoex.online/defi-yield/`): Loaded when a page or post renders the `[cryptoex_yield_screener]` or `[cryptoex_defi_yield]` shortcode. Sends optional display parameters (`chain`, `category`, `theme`, `plugin_ver`, `source`).
* **CryptoEx 1-Click DeFi Zap Terminal** (`https://cryptoex.online/defi-zap/`): Loaded when a page or post renders the `[cryptoex_zap_terminal]` shortcode. Sends optional display parameters (`chain`, `pool`, `theme`, `plugin_ver`, `source`).

These services are provided by CryptoEx:
* Terms of Service: https://cryptoex.online/terms-and-condition
* Privacy Policy: https://cryptoex.online/privacy-policy
