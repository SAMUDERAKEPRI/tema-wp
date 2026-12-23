<?php

/**
 * Mengunci total pendaftaran
 */
/**
 * KEAMANAN: Blokir pendaftaran user secara total
 */
// Nonaktifkan REST API user endpoint
add_filter('rest_endpoints', function($endpoints) {
    if (isset($endpoints['/wp/v2/users'])) {
        unset($endpoints['/wp/v2/users']);
    }
    if (isset($endpoints['/wp/v2/users/(?P<id>[\d]+)'])) {
        unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
});

// Nonaktifkan XML-RPC
add_filter('xmlrpc_enabled', '__return_false');

// Pastikan registration tetap mati
add_filter('pre_option_users_can_register', '__return_zero');

// Blokir akses ke wp-login.php?action=register
add_action('login_init', function() {
    if (isset($_GET['action']) && $_GET['action'] === 'register') {
        wp_redirect(home_url());
        exit;
    }
});
