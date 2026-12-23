<?php
/**
 * Plugin Name: Samudera AdSense Manager
 * Plugin URI: https://www.samuderakepri.co.id
 * Description: Plugin manajemen iklan AdSense untuk SamuderaKepri.
 * Version: 1.0.3
 * Author: SamuderaKepri
 * License: GPL2
 */

if (!defined('ABSPATH')) exit;

define('SAMUDERA_ADSENSE_VERSION', '1.0.3');
define('SAMUDERA_ADSENSE_PATH', plugin_dir_path(__FILE__));
define('SAMUDERA_ADSENSE_URL', plugin_dir_url(__FILE__));
define('SAMUDERA_ADSENSE_OPTION', 'samudera_adsense_settings');
define('SAMUDERA_ADSENSE_DEFAULT_CLIENT', 'ca-pub-9612998119666642');
define('SAMUDERA_ADSENSE_DEFAULT_PUB_ID', 'pub-9612998119666642');
define('SAMUDERA_ADSENSE_CUSTOMER_ID', '8449461302');

require_once SAMUDERA_ADSENSE_PATH . 'includes/admin.php';
require_once SAMUDERA_ADSENSE_PATH . 'includes/frontend.php';

/**
 * Mengembalikan ID klien penuh berformat ca-pub-XXXXXXXXXXXXXXX.
 */
function samudera_adsense_normalize_client_id($id = '') {
    $clean = trim((string) $id);
    if ($clean === '' || $clean === 'pub-7288224777854175' || $clean === 'ca-pub-7288224777854175') {
        return SAMUDERA_ADSENSE_DEFAULT_CLIENT;
    }
    if (strpos($clean, 'ca-pub-') === 0) {
        return $clean;
    }
    if (strpos($clean, 'pub-') === 0) {
        return 'ca-' . $clean;
    }
    return 'ca-pub-' . preg_replace('/[^0-9]/', '', $clean);
}

/**
 * Mengembalikan ID penayang tanpa awalan ca- (pub-XXXXXXXXXXXXXXX).
 */
function samudera_adsense_normalize_pub_id($id = '') {
    $client = samudera_adsense_normalize_client_id($id);
    return preg_replace('/^ca-/', '', $client);
}

function samudera_adsense_default_settings() {
    return array(
        'publisher_id'      => SAMUDERA_ADSENSE_DEFAULT_PUB_ID,
        'ad_client_id'      => SAMUDERA_ADSENSE_DEFAULT_CLIENT,
        'customer_id'       => SAMUDERA_ADSENSE_CUSTOMER_ID,
        'enabled'           => '1',
        'lazy_load'         => '0',
        'home_ad1_enabled'  => '1',
        'home_ad1_slot'     => '7644486992',
        'home_ad1_custom'   => '',
        'home_ad1_position' => 'after_breaking',
        'home_ad2_enabled'  => '1',
        'home_ad2_slot'     => '',
        'home_ad2_custom'   => '',
        'home_ad2_position' => 'after_investigasi',
        'home_ad3_enabled'  => '1',
        'home_ad3_slot'     => '',
        'home_ad3_custom'   => '',
        'home_ad3_position' => 'before_pagination',
        'single_ad1_enabled'  => '1',
        'single_ad1_slot'     => '',
        'single_ad1_custom'   => '',
        'single_ad1_position' => 'before_content',
        'single_ad2_enabled'  => '1',
        'single_ad2_slot'     => '',
        'single_ad2_custom'   => '',
        'single_ad2_position' => 'middle_content',
        'single_ad3_enabled'  => '1',
        'single_ad3_slot'     => '',
        'single_ad3_custom'   => '',
        'single_ad3_position' => 'after_content',
        'middle_paragraph'  => '3',
    );
}

function samudera_adsense_activate() {
    $defaults = samudera_adsense_default_settings();
    $existing = get_option(SAMUDERA_ADSENSE_OPTION, false);

    if ($existing === false) {
        add_option(SAMUDERA_ADSENSE_OPTION, $defaults);
        return;
    }

    if (is_array($existing)) {
        $existing['publisher_id'] = samudera_adsense_normalize_pub_id($existing['publisher_id'] ?? '');
        $existing['ad_client_id'] = samudera_adsense_normalize_client_id($existing['publisher_id']);
        if (empty($existing['customer_id'])) {
            $existing['customer_id'] = SAMUDERA_ADSENSE_CUSTOMER_ID;
        }
        update_option(SAMUDERA_ADSENSE_OPTION, wp_parse_args($existing, $defaults));
    }
}
register_activation_hook(__FILE__, 'samudera_adsense_activate');

function samudera_adsense_deactivate() {}
register_deactivation_hook(__FILE__, 'samudera_adsense_deactivate');

function samudera_adsense_get_settings() {
    $settings = get_option(SAMUDERA_ADSENSE_OPTION, array());
    if (!is_array($settings)) {
        $settings = array();
    }
    $defaults = samudera_adsense_default_settings();
    $merged = wp_parse_args($settings, $defaults);
    $merged['publisher_id'] = samudera_adsense_normalize_pub_id($merged['publisher_id']);
    $merged['ad_client_id'] = samudera_adsense_normalize_client_id($merged['publisher_id']);
    $merged['customer_id']  = !empty($merged['customer_id']) ? (string) $merged['customer_id'] : SAMUDERA_ADSENSE_CUSTOMER_ID;
    return $merged;
}

function samudera_adsense_get($key, $default = '') {
    $settings = samudera_adsense_get_settings();
    return isset($settings[$key]) ? $settings[$key] : $default;
}

function samudera_adsense_generate_ad_code($slot_id, $custom_code = '') {
    $client_id = samudera_adsense_normalize_client_id(samudera_adsense_get('ad_client_id', SAMUDERA_ADSENSE_DEFAULT_CLIENT));
    if (!empty($custom_code)) return $custom_code;
    if (empty($slot_id)) return '';
    $code = '<ins class="adsbygoogle"'
         . ' style="display:block;width:100%;min-height:100px;text-align:center;margin:20px auto;"'
         . ' data-ad-client="' . esc_attr($client_id) . '"'
         . ' data-ad-slot="' . esc_attr($slot_id) . '"'
         . ' data-ad-format="auto"'
         . ' data-full-width-responsive="true"></ins>';
    return $code;
}

function samudera_adsense_loader_script() {
    $client_id = samudera_adsense_normalize_client_id(samudera_adsense_get('ad_client_id', SAMUDERA_ADSENSE_DEFAULT_CLIENT));
    return '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . esc_attr($client_id) . '" crossorigin="anonymous"></script>';
}

function samudera_adsense_push_script() {
    return '<script>(adsbygoogle = window.adsbygoogle || []).push({});</script>';
}