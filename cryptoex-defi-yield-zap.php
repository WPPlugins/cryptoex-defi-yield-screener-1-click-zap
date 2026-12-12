<?php
/**
 * Plugin Name: CryptoEx DeFi Yield Screener & 1-Click Zap
 * Plugin URI: https://cryptoex.online/defi-yield
 * Description: Embeds a live DeFi Yield & APY Screener across 24+ blockchains and a 1-Click Liquidity Zap Terminal directly on your WordPress site.
 * Version: 1.0.0
 * Author: CryptoEx Team
 * Author URI: https://cryptoex.online
 * License: GPLv2 or later
 * Text Domain: cryptoex-defi-yield-screener-1-click-zap
 */

if (!defined('ABSPATH')) {
    exit;
}

define('CRYPTOEX_DEFI_YIELD_VERSION', '1.0.0');
define('CRYPTOEX_DEFI_YIELD_DIR', plugin_dir_path(__FILE__));
define('CRYPTOEX_DEFI_YIELD_URL', plugin_dir_url(__FILE__));

/**
 * 1. AUTOMATIC PAGE CREATION ON ACTIVATION
 */
register_activation_hook(__FILE__, 'cryptoex_defi_yield_activate');

function cryptoex_defi_yield_activate() {

    add_option('cryptoex_yield_width', '100%');
    add_option('cryptoex_yield_height', '950px');
    add_option('cryptoex_yield_theme', 'dark');

    add_option('cryptoex_zap_width', '480px');
    add_option('cryptoex_zap_height', '720px');
    add_option('cryptoex_zap_theme', 'dark');

    // Create Yield Screener page if not exists
    $yield_slug = 'defi-yield-screener';
    if (!get_page_by_path($yield_slug)) {
        wp_insert_post(array(
            'post_title'     => 'DeFi Yield & APY Screener',
            'post_name'      => $yield_slug,
            'post_content'   => '<!-- wp:shortcode -->[cryptoex_yield_screener]<!-- /wp:shortcode -->',
            'post_status'    => 'publish',
            'post_type'      => 'page',
            'comment_status' => 'closed',
            'ping_status'    => 'closed'
        ));
    }

    // Create 1-Click Zap page if not exists
    $zap_slug = 'defi-zap-terminal';
    if (!get_page_by_path($zap_slug)) {
        wp_insert_post(array(
            'post_title'     => 'DeFi 1-Click Zap Terminal',
            'post_name'      => $zap_slug,
            'post_content'   => '<!-- wp:shortcode -->[cryptoex_zap_terminal]<!-- /wp:shortcode -->',
            'post_status'    => 'publish',
            'post_type'      => 'page',
            'comment_status' => 'closed',
            'ping_status'    => 'closed'
        ));
    }

    flush_rewrite_rules();
}

/**
 * 2. SHORTCODES
 */

function cryptoex_sanitize_css_dimension($value, $default) {
    $value = trim((string) $value);
    if (is_numeric($value)) {
        $value .= 'px';
    }
    return preg_match('/^\d+(%|px)$/', $value) ? $value : $default;
}

// A) [cryptoex_yield_screener] & alias [cryptoex_defi_yield] chain="" category="" width="100%" height="950px" theme="dark"
add_shortcode('cryptoex_yield_screener', 'cryptoex_yield_screener_shortcode');
add_shortcode('cryptoex_defi_yield', 'cryptoex_yield_screener_shortcode');
function cryptoex_yield_screener_shortcode($atts) {
    $def_w = get_option('cryptoex_yield_width', '100%');
    $def_h = get_option('cryptoex_yield_height', '950px');
    $def_theme = get_option('cryptoex_yield_theme', 'dark');

    $a = shortcode_atts(array(
        'chain'    => '',
        'category' => '',
        'width'    => $def_w,
        'height'   => $def_h,
        'theme'    => $def_theme,
        'radius'   => '16px',
    ), $atts);

    $query = array(
        'embed' => '1',
        'source' => 'wp_plugin',
        'plugin_ver' => CRYPTOEX_DEFI_YIELD_VERSION
    );
    if ($a['theme'] === 'light') {
        $query['theme'] = 'light';
    }

    $base_path = 'https://cryptoex.online/defi-yield/';
    $parts = array();
    if (!empty($a['chain'])) {
        $parts[] = strtolower($a['chain']);
    }
    if (!empty($a['category'])) {
        $parts[] = strtolower($a['category']);
    }
    if (!empty($parts)) {
        $base_path .= implode('/', $parts) . '/';
    }

    $src = $base_path . '?' . http_build_query($query);

    $max_w = cryptoex_sanitize_css_dimension($a['width'], '100%');
    $h = cryptoex_sanitize_css_dimension($a['height'], '950px');
    $radius = cryptoex_sanitize_css_dimension($a['radius'], '16px');

    $html = '<div class="cryptoex-yield-wrapper" style="width:100%; max-width:' . esc_attr($max_w) . '; margin: 0 auto; box-sizing: border-box;">';
    $html .= '<iframe src="' . esc_url($src) . '" ';
    $html .= 'width="100%" height="' . esc_attr($h) . '" ';
    $html .= 'style="border:none; border-radius:' . esc_attr($radius) . '; width:100%; display:block; box-shadow: 0 10px 30px rgba(0,0,0,0.35);" ';
    $html .= 'title="CryptoEx DeFi Yield Screener" ';
    $html .= 'allow="clipboard-write; clipboard-read; ethereum; web-share" ';
    $html .= 'loading="lazy"></iframe>';
    $html .= '</div>';

    return $html;
}

// B) [cryptoex_zap_terminal pool="" chain="" width="480px" height="720px" theme="dark"]
add_shortcode('cryptoex_zap_terminal', 'cryptoex_zap_terminal_shortcode');
function cryptoex_zap_terminal_shortcode($atts) {
    $def_w = get_option('cryptoex_zap_width', '480px');
    $def_h = get_option('cryptoex_zap_height', '720px');
    $def_theme = get_option('cryptoex_zap_theme', 'dark');

    $a = shortcode_atts(array(
        'pool'   => '',
        'chain'  => '',
        'width'  => $def_w,
        'height' => $def_h,
        'theme'  => $def_theme,
        'radius' => '18px',
    ), $atts);

    $query = array(
        'embed' => '1',
        'source' => 'wp_plugin',
        'plugin_ver' => CRYPTOEX_DEFI_YIELD_VERSION
    );
    if (!empty($a['chain'])) {
        $query['chain'] = strtolower($a['chain']);
    }
    if (!empty($a['pool'])) {
        $query['pool'] = $a['pool'];
    }
    if ($a['theme'] === 'light') {
        $query['theme'] = 'light';
    }

    $src = 'https://cryptoex.online/defi-zap/?' . http_build_query($query);

    $max_w = cryptoex_sanitize_css_dimension($a['width'], '480px');
    $h = cryptoex_sanitize_css_dimension($a['height'], '720px');
    $radius = cryptoex_sanitize_css_dimension($a['radius'], '18px');

    $html = '<div class="cryptoex-zap-wrapper" style="width:100%; max-width:' . esc_attr($max_w) . '; margin: 0 auto; box-sizing: border-box;">';
    $html .= '<iframe src="' . esc_url($src) . '" ';
    $html .= 'width="100%" height="' . esc_attr($h) . '" ';
    $html .= 'style="border:none; border-radius:' . esc_attr($radius) . '; width:100%; display:block; box-shadow: 0 12px 40px rgba(0,0,0,0.4);" ';
    $html .= 'title="CryptoEx 1-Click DeFi Zap Terminal" ';
    $html .= 'allow="clipboard-write; clipboard-read; ethereum; web-share" ';
    $html .= 'loading="lazy"></iframe>';
    $html .= '</div>';

    return $html;
}

/**
 * 3. ADMIN SETTINGS MENU
 */
add_action('admin_menu', 'cryptoex_defi_yield_menu');
function cryptoex_defi_yield_menu() {
    add_menu_page(
        'CryptoEx DeFi Yield',
        'CryptoEx DeFi Yield',
        'manage_options',
        'cryptoex-defi-yield-zap',
        'cryptoex_defi_yield_settings_page',
        'dashicons-money-alt',
        58
    );
}

function cryptoex_defi_yield_settings_page() {
    if (isset($_POST['cryptoex_yield_submit'])) {
        check_admin_referer('cryptoex_yield_save_settings');
        $fields = array(
            'cryptoex_yield_width',
            'cryptoex_yield_height',
            'cryptoex_yield_theme',
            'cryptoex_zap_width',
            'cryptoex_zap_height',
            'cryptoex_zap_theme',
        );
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_option($field, sanitize_text_field(wp_unslash($_POST[$field])));
            }
        }

        echo '<div class="notice notice-success is-dismissible"><p><strong>CryptoEx DeFi Yield & Zap settings saved successfully!</strong></p></div>';
    }

    $y_width = get_option('cryptoex_yield_width', '100%');
    $y_height = get_option('cryptoex_yield_height', '950px');
    $y_theme = get_option('cryptoex_yield_theme', 'dark');

    $z_width = get_option('cryptoex_zap_width', '480px');
    $z_height = get_option('cryptoex_zap_height', '720px');
    $z_theme = get_option('cryptoex_zap_theme', 'dark');
    ?>
    <div class="wrap" style="max-width: 900px;">
        <h1 style="display:flex; align-items:center; gap:10px;">
            <span style="background: linear-gradient(135deg, #a855f7 0%, #7c3aed 100%); color:#fff; padding:6px 12px; border-radius:8px; font-weight:800; font-size:16px;">CryptoEx</span>
            DeFi Yield Screener & 1-Click Zap Settings
        </h1>
        <p style="color: #64748b; font-size: 14px;">Embed multi-chain liquidity pools with live APY/APR yields, and empower your users to enter yield farming pools with 1-click Zap.</p>

        <form method="post" action="">
            <?php wp_nonce_field('cryptoex_yield_save_settings'); ?>

            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px; margin-bottom:20px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
                <h2 style="margin-top:0; border-bottom:1px solid #f1f5f9; padding-bottom:10px; color:#1e293b;">1. DeFi Yield Screener Defaults</h2>
                <p style="color:#64748b;">Shortcode: <code>[cryptoex_yield_screener]</code> or with chain filter: <code>[cryptoex_yield_screener chain="solana"]</code></p>
                <table class="form-table">
                    <tr>
                        <th scope="row">Default Width</th>
                        <td>
                            <input type="text" name="cryptoex_yield_width" value="<?php echo esc_attr($y_width); ?>" class="regular-text" placeholder="e.g. 100%">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Default Height</th>
                        <td>
                            <input type="text" name="cryptoex_yield_height" value="<?php echo esc_attr($y_height); ?>" class="regular-text" placeholder="e.g. 950px">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Theme</th>
                        <td>
                            <select name="cryptoex_yield_theme">
                                <option value="dark" <?php selected($y_theme, 'dark'); ?>>Dark Mode (Recommended)</option>
                                <option value="light" <?php selected($y_theme, 'light'); ?>>Light Mode</option>
                            </select>
                        </td>
                    </tr>
                </table>
            </div>

            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px; margin-bottom:20px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
                <h2 style="margin-top:0; border-bottom:1px solid #f1f5f9; padding-bottom:10px; color:#1e293b;">2. 1-Click Zap Terminal Defaults</h2>
                <p style="color:#64748b;">Shortcode: <code>[cryptoex_zap_terminal]</code> or compact modal: <code>[cryptoex_zap_terminal width="480px" height="720px"]</code></p>
                <table class="form-table">
                    <tr>
                        <th scope="row">Default Width</th>
                        <td>
                            <input type="text" name="cryptoex_zap_width" value="<?php echo esc_attr($z_width); ?>" class="regular-text" placeholder="e.g. 480px or 100%">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Default Height</th>
                        <td>
                            <input type="text" name="cryptoex_zap_height" value="<?php echo esc_attr($z_height); ?>" class="regular-text" placeholder="e.g. 720px">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Theme</th>
                        <td>
                            <select name="cryptoex_zap_theme">
                                <option value="dark" <?php selected($z_theme, 'dark'); ?>>Dark Mode (Recommended)</option>
                                <option value="light" <?php selected($z_theme, 'light'); ?>>Light Mode</option>
                            </select>
                        </td>
                    </tr>
                </table>
            </div>

            <div style="background:#f8fafc; border:1px solid #cbd5e1; border-radius:12px; padding:16px; margin-bottom:20px;">
                <h3 style="margin-top:0; font-size:14px; color:#0f172a;">⚡ Complete CryptoEx Web3 Suite</h3>
                <p style="margin:0; font-size:13px; color:#475569;">
                    Combine with <strong>CryptoEx DEX Screener & Multi-Chain Swap</strong> and <strong>CryptoEx DEX Pro Trading & Live Markets</strong> for the ultimate decentralized finance experience on WordPress.
                </p>
            </div>

            <p class="submit">
                <input type="submit" name="cryptoex_yield_submit" class="button button-primary" value="Save Changes" style="padding:4px 20px; height:38px; font-weight:600;">
            </p>
        </form>
    </div>
    <?php
}
