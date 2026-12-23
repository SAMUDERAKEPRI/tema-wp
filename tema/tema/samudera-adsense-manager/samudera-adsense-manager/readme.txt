<?php
/**
 * Plugin Name: Samudera AdSense Manager
 * Plugin URI: https://samuderakepri.co.id/
 * Description: Plugin manajemen iklan AdSense khusus untuk SamuderaKepri.co.id dengan 3 posisi beranda dan 3 posisi postingan.
 * Version: 1.1.1
 * Author: Media Samudera Kepri
 * Author URI: https://samuderakepri.co.id/
 */

if (!defined('ABSPATH')) exit;

define('SAMUDERA_ADSENSE_OPTION', 'samudera_adsense_settings');
define('SAMUDERA_ADSENSE_DEFAULT_CLIENT', 'ca-pub-9612998119666642');
define('SAMUDERA_ADSENSE_DEFAULT_PUB_ID', 'pub-9612998119666642');
define('SAMUDERA_ADSENSE_CUSTOMER_ID', '8449461302');

/**
 * Normalisasi ID klien menjadi ca-pub-XXXXXXXXXXXXXXX.
 */
function samudera_adsense_normalize_client_id($id = '') {
    $clean = trim((string) $id);
    if (
        $clean === '' ||
        $clean === 'pub-7288224777854175' ||
        $clean === 'ca-pub-7288224777854175'
    ) {
        return SAMUDERA_ADSENSE_DEFAULT_CLIENT;
    }
    if (strpos($clean, 'ca-pub-') === 0) {
        return $clean;
    }
    if (strpos($clean, 'pub-') === 0) {
        return 'ca-' . $clean;
    }
    $digits = preg_replace('/[^0-9]/', '', $clean);
    return $digits !== '' ? 'ca-pub-' . $digits : SAMUDERA_ADSENSE_DEFAULT_CLIENT;
}

/**
 * Normalisasi ID penayang menjadi pub-XXXXXXXXXXXXXXX.
 */
function samudera_adsense_normalize_pub_id($id = '') {
    $client = samudera_adsense_normalize_client_id($id);
    return preg_replace('/^ca-/', '', $client);
}

/**
 * Ambil pengaturan default & normalisasi ID akun AdSense.
 */
function samudera_adsense_get_settings() {
    $default = array(
        'publisher_id'        => SAMUDERA_ADSENSE_DEFAULT_PUB_ID,
        'ad_client_id'        => SAMUDERA_ADSENSE_DEFAULT_CLIENT,
        'customer_id'         => SAMUDERA_ADSENSE_CUSTOMER_ID,
        'enabled'             => '1',
        'lazy_load'           => '0',

        // Beranda
        'home_ad1_enabled'    => '1',
        'home_ad1_position'   => 'after_breaking',
        'home_ad1_slot'       => '7644486992',
        'home_ad1_custom'     => '',

        'home_ad2_enabled'    => '1',
        'home_ad2_position'   => 'after_investigasi',
        'home_ad2_slot'       => '',
        'home_ad2_custom'     => '',

        'home_ad3_enabled'    => '1',
        'home_ad3_position'   => 'before_pagination',
        'home_ad3_slot'       => '',
        'home_ad3_custom'     => '',

        // Postingan
        'single_ad1_enabled'  => '1',
        'single_ad1_position' => 'before_content',
        'single_ad1_slot'     => '',
        'single_ad1_custom'   => '',

        'single_ad2_enabled'  => '1',
        'single_ad2_position' => 'middle_content',
        'single_ad2_slot'     => '',
        'single_ad2_custom'   => '',

        'single_ad3_enabled'  => '1',
        'single_ad3_position' => 'after_content',
        'single_ad3_slot'     => '',
        'single_ad3_custom'   => '',

        'middle_paragraph'    => '3',
    );

    $options = get_option(SAMUDERA_ADSENSE_OPTION, array());
    if (!is_array($options)) {
        $options = array();
    }

    $merged = wp_parse_args($options, $default);
    $merged['publisher_id'] = samudera_adsense_normalize_pub_id($merged['publisher_id']);
    $merged['ad_client_id'] = samudera_adsense_normalize_client_id($merged['publisher_id']);
    $merged['customer_id']  = !empty($merged['customer_id'])
        ? sanitize_text_field((string) $merged['customer_id'])
        : SAMUDERA_ADSENSE_CUSTOMER_ID;

    return $merged;
}

/**
 * Muat file admin.
 */
if (is_admin()) {
    $admin_file = plugin_dir_path(__FILE__) . 'admin.php';
    if (file_exists($admin_file)) {
        require_once $admin_file;
    }
}

/**
 * Render HTML Unit Iklan AdSense.
 */
function samudera_adsense_render_unit($slot, $custom) {
    $settings = samudera_adsense_get_settings();
    if ($settings['enabled'] !== '1') {
        return '';
    }

    $client_id = esc_attr($settings['ad_client_id']);

    if (!empty($custom)) {
        return '<div class="samudera-adsense-wrap" style="margin:20px 0; text-align:center; width:100%; overflow:hidden;">' . $custom . '</div>';
    }

    if (!empty($slot)) {
        $output  = '<div class="samudera-adsense-wrap" style="margin:20px 0; text-align:center; width:100%; overflow:hidden;">';
        $output .= '<ins class="adsbygoogle" style="display:block; width:100%;" data-ad-client="' . $client_id . '" data-ad-slot="' . esc_attr($slot) . '" data-ad-format="auto" data-full-width-responsive="true"></ins>';
        $output .= '<script>(adsbygoogle = window.adsbygoogle || []).push({});</script>';
        $output .= '</div>';
        return $output;
    }

    return '';
}

/**
 * Injeksi AdSense Loader ke Header (Hanya 1x).
 */
function samudera_adsense_head_loader() {
    $settings = samudera_adsense_get_settings();
    if ($settings['enabled'] !== '1') return;

    $client_id = samudera_adsense_normalize_client_id($settings['ad_client_id']);
    $lazy      = isset($settings['lazy_load']) ? $settings['lazy_load'] : '0';

    if ($lazy === '1') {
        echo '<script>
        (function(){
            var loaded = false;
            function initAds() {
                if (loaded) return;
                loaded = true;
                var s = document.createElement("script");
                s.async = true;
                s.src = "https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . esc_js($client_id) . '";
                s.crossOrigin = "anonymous";
                document.head.appendChild(s);
            }
            window.addEventListener("scroll", initAds, { passive: true });
            window.addEventListener("mousemove", initAds, { passive: true });
            window.addEventListener("touchstart", initAds, { passive: true });
            setTimeout(initAds, 3000);
        })();
        </script>' . "\n";
        return;
    }

    echo '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . esc_attr($client_id) . '" crossorigin="anonymous"></script>' . "\n";
}
add_action('wp_head', 'samudera_adsense_head_loader', 1);

/**
 * Filter Konten Postingan untuk Menyisipkan Iklan #1, #2, dan #3.
 */
function samudera_adsense_inject_single_content($content) {
    if (!is_single() || !in_the_loop() || !is_main_query()) {
        return $content;
    }

    $settings = samudera_adsense_get_settings();
    if ($settings['enabled'] !== '1') return $content;

    $ad1_html = ($settings['single_ad1_enabled'] === '1') ? samudera_adsense_render_unit($settings['single_ad1_slot'], $settings['single_ad1_custom']) : '';
    $ad2_html = ($settings['single_ad2_enabled'] === '1') ? samudera_adsense_render_unit($settings['single_ad2_slot'], $settings['single_ad2_custom']) : '';
    $ad3_html = ($settings['single_ad3_enabled'] === '1') ? samudera_adsense_render_unit($settings['single_ad3_slot'], $settings['single_ad3_custom']) : '';

    // Posisi Iklan 1 (Sebelum Konten / Setelah Judul)
    if (!empty($ad1_html) && ($settings['single_ad1_position'] === 'before_content' || $settings['single_ad1_position'] === 'after_title')) {
        $content = $ad1_html . $content;
    }

    // Posisi Iklan 2 (Tengah Konten berdasarkan Paragraf)
    if (!empty($ad2_html)) {
        $target_p = intval($settings['middle_paragraph'] ?? 3);
        if ($target_p < 1) $target_p = 3;

        $parts = preg_split('/(<\/p>)/i', $content, -1, PREG_SPLIT_DELIM_CAPTURE);
        $closing_tags = 0;
        $inserted = false;
        $new_content = '';

        foreach ($parts as $part) {
            $new_content .= $part;
            if (preg_match('/^<\/p>$/i', $part)) {
                $closing_tags++;
                if ($closing_tags === $target_p) {
                    $new_content .= $ad2_html;
                    $inserted = true;
                }
            }
        }

        if (!$inserted) {
            $new_content .= $ad2_html;
        }
        $content = $new_content;
    }

    // Posisi Iklan 3 (Setelah Konten / Sebelum Komentar)
    if (!empty($ad3_html) && ($settings['single_ad3_position'] === 'after_content' || $settings['single_ad3_position'] === 'before_comment')) {
        $content = $content . $ad3_html;
    }

    return $content;
}
add_filter('the_content', 'samudera_adsense_inject_single_content', 20);