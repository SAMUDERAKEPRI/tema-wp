<?php

/**
 * samudra_custom_login_security
 */
// === SAMUDERAKEPRI CUSTOM LOGIN SECURITY ===
// Define kunci rahasia di satu tempat
define('SAMUDERA_LOGIN_KEY', 'lisma1983');

function samudera_custom_login_security() {
    // Pengecualian: user sudah login, AJAX, REST API, Cron, XML-RPC
    if (is_user_logged_in() || wp_doing_ajax() || wp_doing_cron() || (defined('REST_REQUEST') && REST_REQUEST) || (defined('XMLRPC_REQUEST') && XMLRPC_REQUEST)) {
        return;
    }

    $is_login_page = (isset($_SERVER['PHP_SELF']) && strpos($_SERVER['PHP_SELF'], 'wp-login.php') !== false);
    
    // Pengecualian untuk logout
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    if ($is_login_page && $action === 'logout') {
        return;
    }

    if ($is_login_page) {
        $provided_key = '';
        
        if (isset($_GET['kunci'])) {
            $provided_key = sanitize_text_field($_GET['kunci']);
        } elseif (isset($_POST['kunci'])) {
            $provided_key = sanitize_text_field($_POST['kunci']);
        }

        // Jika kunci salah atau tidak ada, alihkan ke beranda
        if ($provided_key !== SAMUDERA_LOGIN_KEY) {
            wp_redirect(home_url());
            exit;
        }
    }
}
add_action('init', 'samudera_custom_login_security', 1);

// Sertakan kunci tersembunyi di form login
function samudera_login_form_hidden_key() {
    echo '<input type="hidden" name="kunci" value="' . esc_attr(SAMUDERA_LOGIN_KEY) . '" />';
}
add_action('login_form', 'samudera_login_form_hidden_key');

// Ubah URL login default agar menyertakan kunci
function samudera_custom_login_url($login_url) {
    return home_url('/wp-login.php?kunci=' . SAMUDERA_LOGIN_KEY);
}
add_filter('login_url', 'samudera_custom_login_url', 10, 3);
