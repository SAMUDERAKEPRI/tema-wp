<?php

/**
 * ringkasan_investigasi
 */
/**
 * FITUR: Tampil Ringkasan Manual (Tidak akan mengulang narasi berita)
 */
add_filter('the_content', function($content) {
    if (is_single() && !is_admin()) {
        $ringkasan = get_post_meta(get_the_ID(), 'ringkasan_investigasi', true);
        
        if (!empty($ringkasan)) {
            $html = '<div class="sk-ringkasan-box" style="background:#f8fafc; border-left: 4px solid #cc0000; padding: 20px; margin: 20px 0 30px 0; border-radius: 6px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.04);">';
            $html .= '<h2 style="margin: 0 0 12px 0; font-size: 16px; color: #cc0000; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">⚡ Ringkasan 1 Menit</h2>';
            $html .= '<div style="font-size: 15px; color: #334155; line-height: 1.6;">' . wpautop($ringkasan) . '</div>';
            $html .= '</div>';
            return $html . $content;
        }
    }
    return $content;
}, 5);
