<?php
/**
 * Plugin Name: SamuderaKepri AI Auto Summary
 * Description: Otomatis meringkas artikel berita menggunakan Cloudflare Workers AI (Llama 3.1).
 * Version: 1.0.0
 * Author: Media IT Support
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'SKAI_WORKER_URL', 'https://samuderakepri-ai-summarizer.ronnypaslan.workers.dev' );
define( 'SKAI_SECRET', 'Sk2026KepriRahasia88!' );

/**
 * Auto-generate summary saat post dipublish atau diupdate
 */
add_action('save_post', function($post_id, $post, $update) {
    // Skip jika autosave, revisi, atau bukan post type 'post'
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;
    if ($post->post_type !== 'post') return;
    if ($post->post_status !== 'publish') return;

    // Skip jika sudah ada ringkasan manual
    $existing = get_post_meta($post_id, 'ringkasan_investigasi', true);
    if (!empty($existing)) return;

    // Skip jika sudah ada summary AI dan bukan update paksa
    $ai_summary = get_post_meta($post_id, 'skai_summary', true);
    if (!empty($ai_summary) && !$update) return;

    // Ambil konten
    $content = $post->post_content;
    $title = $post->post_title;

    if (empty($content) || strlen($content) < 100) return;

    // Kirim ke Worker (async via wp_remote_post)
    $response = wp_remote_post(SKAI_WORKER_URL, array(
        'method'      => 'POST',
        'timeout'     => 30,
        'redirection' => 0,
        'body'        => json_encode(array(
            'title'   => $title,
            'content'  => $content,
            'secret'   => SKAI_SECRET,
        )),
        'headers'     => array(
            'Content-Type' => 'application/json',
        ),
    ));

    if (is_wp_error($response)) return;

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if (isset($data['success']) && $data['success'] && !empty($data['summary'])) {
        // Simpan ke meta
        update_post_meta($post_id, 'skai_summary', $data['summary']);
        update_post_meta($post_id, 'ringkasan_investigasi', $data['summary']);
    }
}, 10, 3);

/**
 * Tambahkan meta box untuk lihat/edit ringkasan AI
 */
add_action('add_meta_boxes', function() {
    add_meta_box(
        'skai_summary_box',
        '⚡ AI Auto Summary',
        function($post) {
            $summary = get_post_meta($post->ID, 'skai_summary', true);
            echo '<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:15px; margin-bottom:10px;">';
            echo '<p style="margin:0 0 8px; font-size:12px; color:#64748b; text-transform:uppercase; letter-spacing:1px;">Ringkasan AI (otomatis):</p>';
            echo '<textarea name="skai_summary" style="width:100%; min-height:100px; border:1px solid #cbd5e1; border-radius:4px; padding:10px; font-size:14px; line-height:1.5;">' . esc_textarea($summary) . '</textarea>';
            echo '<p style="margin:8px 0 0; font-size:11px; color:#94a3b8;">Ringkasan ini otomatis dibuat oleh AI Cloudflare Workers. Anda bisa edit manual. Kosongkan untuk generate ulang saat save.</p>';
            echo '</div>';
            echo '<button type="button" class="button" onclick="skaiRegenerate(' . $post->ID . ')">🔄 Generate Ulang</button>';
            echo '<span id="skai-status"></span>';
            ?>
            <script>
            function skaiRegenerate(postId) {
                document.getElementById('skai-status').innerHTML = ' ⏳ Memproses...';
                jQuery.post(ajaxurl, {
                    action: 'skai_regenerate',
                    post_id: postId,
                    _ajax_nonce: '<?php echo wp_create_nonce("skai_regenerate"); ?>'
                }, function(response) {
                    if (response.success) {
                        document.querySelector('textarea[name="skai_summary"]').value = response.data.summary;
                        document.getElementById('skai-status').innerHTML = ' ✅ Berhasil!';
                    } else {
                        document.getElementById('skai-status').innerHTML = ' ❌ Gagal: ' + (response.data?.error || 'Unknown error');
                    }
                });
            }
            </script>
            <?php
        },
        'post',
        'side',
        'default'
    );
});

/**
 * Save meta box input
 */
add_action('save_post', function($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['skai_summary'])) {
        $val = sanitize_textarea_field($_POST['skai_summary']);
        update_post_meta($post_id, 'skai_summary', $val);
        // Sinkron dengan ringkasan_investigasi
        update_post_meta($post_id, 'ringkasan_investigasi', $val);
    }
}, 20);

/**
 * AJAX handler untuk regenerate
 */
add_action('wp_ajax_skai_regenerate', function() {
    check_ajax_referer('skai_regenerate');
    $post_id = intval($_POST['post_id']);
    $post = get_post($post_id);
    if (!$post) {
        wp_send_json_error(array('error' => 'Post not found'));
    }

    // Hapus summary lama
    delete_post_meta($post_id, 'skai_summary');
    delete_post_meta($post_id, 'ringkasan_investigasi');

    // Kirim ke Worker
    $response = wp_remote_post(SKAI_WORKER_URL, array(
        'method'      => 'POST',
        'timeout'     => 30,
        'body'        => json_encode(array(
            'title'   => $post->post_title,
            'content'  => $post->post_content,
            'secret'   => SKAI_SECRET,
        )),
        'headers'     => array('Content-Type' => 'application/json'),
    ));

    if (is_wp_error($response)) {
        wp_send_json_error(array('error' => $response->get_error_message()));
    }

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if (isset($data['success']) && $data['success']) {
        update_post_meta($post_id, 'skai_summary', $data['summary']);
        update_post_meta($post_id, 'ringkasan_investigasi', $data['summary']);
        wp_send_json_success(array('summary' => $data['summary']));
    } else {
        wp_send_json_error(array('error' => $data['error'] ?? 'Unknown error'));
    }
});