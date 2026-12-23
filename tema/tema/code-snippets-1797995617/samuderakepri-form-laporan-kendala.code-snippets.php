<?php

/**
 * SamuderaKepri - Form Laporan Kendala
 */
// 1. Handler pengiriman form ke admin@samuderakepri.co.id
add_action('admin_post_nopriv_sk_submit_help', 'sk_handle_help_form_submission');
add_action('admin_post_sk_submit_help', 'sk_handle_help_form_submission');

function sk_handle_help_form_submission() {
    $redirect_url = wp_get_referer() ? wp_get_referer() : home_url('/help-pusat-bantuan/');
    $redirect_url = remove_query_arg(array('sk_help_status'), $redirect_url);

    // Verifikasi nonce keamanan
    if (!isset($_POST['sk_help_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sk_help_nonce'])), 'sk_help_form_action')) {
        wp_safe_redirect(add_query_arg('sk_help_status', 'invalid', $redirect_url));
        exit;
    }

    // Honeypot anti-spam (jika diisi bot, abaikan diam-diam)
    if (!empty($_POST['sk_website_hp'])) {
        wp_safe_redirect(add_query_arg('sk_help_status', 'sent', $redirect_url));
        exit;
    }

    // Ambil & bersihkan input
    $nama        = isset($_POST['reporter_name']) ? sanitize_text_field(wp_unslash($_POST['reporter_name'])) : 'Anonim';
    $email       = isset($_POST['reporter_email']) ? sanitize_email(wp_unslash($_POST['reporter_email'])) : '';
    $category    = isset($_POST['category']) ? sanitize_text_field(wp_unslash($_POST['category'])) : '';
    $description = isset($_POST['description']) ? sanitize_textarea_field(wp_unslash($_POST['description'])) : '';
    $device      = isset($_POST['device']) ? sanitize_text_field(wp_unslash($_POST['device'])) : '-';
    $steps       = isset($_POST['steps']) ? sanitize_textarea_field(wp_unslash($_POST['steps'])) : '-';
    $page_url    = isset($_POST['source_url']) ? esc_url_raw(wp_unslash($_POST['source_url'])) : $redirect_url;

    if (empty($category) || empty($description)) {
        wp_safe_redirect(add_query_arg('sk_help_status', 'empty', $redirect_url));
        exit;
    }

    $cat_labels = array(
        'akses'    => 'Akses / Login',
        'tampilan' => 'Tampilan / Layout',
        'performa' => 'Performa / Kecepatan',
        'lainnya'  => 'Lainnya',
    );
    $cat_text = isset($cat_labels[$category]) ? $cat_labels[$category] : ucfirst($category);

    $to      = 'admin@samuderakepri.co.id';
    $subject = '[Laporan Kendala] ' . $cat_text . ' - SamuderaKepri';
    $time    = current_time('d M Y, H:i') . ' WIB';
    $ua      = isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'])) : '-';

    $body  = "Laporan kendala baru dari pengunjung SamuderaKepri:\n\n";
    $body .= "Waktu Laporan : {$time}\n";
    $body .= "Nama Pelapor  : {$nama}\n";
    $body .= "Email Pelapor : " . ($email ? $email : '-') . "\n";
    $body .= "Kategori      : {$cat_text}\n";
    $body .= "Halaman Asal  : {$page_url}\n";
    $body .= "Perangkat     : {$device}\n";
    $body .= "User-Agent    : {$ua}\n\n";
    $body .= "Deskripsi Kendala:\n{$description}\n\n";
    $body .= "Langkah yang Sudah Dicoba:\n{$steps}\n";

    $headers = array('Content-Type: text/plain; charset=UTF-8');
    if ($email && is_email($email)) {
        $headers[] = 'Reply-To: ' . $nama . ' <' . $email . '>';
    }

    $sent = wp_mail($to, $subject, $body, $headers);
    $status = $sent ? 'sent' : 'failed';

    wp_safe_redirect(add_query_arg('sk_help_status', $status, $redirect_url));
    exit;
}

// 2. Shortcode [samudera_help_form]
add_shortcode('samudera_help_form', function() {
    ob_start();
    $status = isset($_GET['sk_help_status']) ? sanitize_text_field(wp_unslash($_GET['sk_help_status'])) : '';
    $current_url = home_url(add_query_arg(array(), $GLOBALS['wp']->request));
    ?>
    <section class="help-form sk-help-card">
      <h2>Formulir Laporan Kendala</h2>
      <p class="sk-help-subtitle">Temukan kendala saat membaca atau mengakses portal? Kirimkan detailnya agar tim teknis kami segera menindaklanjuti.</p>

      <?php if ($status === 'sent') : ?>
        <div class="sk-help-alert sk-help-success" role="status">
          Laporan Anda berhasil dikirim ke redaksi teknis (<strong>admin@samuderakepri.co.id</strong>). Terima kasih atas masukannya.
        </div>
      <?php elseif ($status === 'failed' || $status === 'invalid' || $status === 'empty') : ?>
        <div class="sk-help-alert sk-help-error" role="alert">
          Maaf, laporan belum dapat dikirim. Pastikan kolom wajib sudah terisi lalu coba kirim ulang.
        </div>
      <?php endif; ?>

      <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="sk-help-grid">
        <input type="hidden" name="action" value="sk_submit_help">
        <input type="hidden" name="source_url" value="<?php echo esc_url($current_url); ?>">
        <?php wp_nonce_field('sk_help_form_action', 'sk_help_nonce'); ?>

        <!-- Honeypot anti-spam -->
        <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
          <label for="sk_website_hp">Jangan isi kolom ini</label>
          <input type="text" id="sk_website_hp" name="sk_website_hp" tabindex="-1" autocomplete="off">
        </div>

        <div class="sk-help-row">
          <div class="sk-help-field">
            <label for="reporter_name">Nama Anda</label>
            <input type="text" id="reporter_name" name="reporter_name" placeholder="Nama lengkap (opsional)">
          </div>
          <div class="sk-help-field">
            <label for="reporter_email">Email Anda</label>
            <input type="email" id="reporter_email" name="reporter_email" placeholder="nama@email.com (agar bisa kami balas)">
          </div>
        </div>

        <div class="sk-help-field">
          <label for="category">Kategori Masalah <span class="sk-req">*</span></label>
          <select id="category" name="category" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="akses">Akses / Login</option>
            <option value="tampilan">Tampilan / Layout</option>
            <option value="performa">Performa / Kecepatan</option>
            <option value="lainnya">Lainnya</option>
          </select>
        </div>

        <div class="sk-help-field">
          <label for="description">Deskripsi Kendala <span class="sk-req">*</span></label>
          <textarea id="description" name="description" rows="4" required placeholder="Jelaskan kendala yang Anda alami"></textarea>
        </div>

        <div class="sk-help-field">
          <label for="device">Perangkat &amp; Browser</label>
          <input type="text" id="device" name="device" placeholder="Contoh: HP Android / Laptop, Chrome versi terbaru">
        </div>

        <div class="sk-help-field">
          <label for="steps">Langkah yang Sudah Dicoba</label>
          <textarea id="steps" name="steps" rows="3" placeholder="Tuliskan langkah yang sudah Anda lakukan (opsional)"></textarea>
        </div>

        <button type="submit" class="sk-help-submit">Kirim Laporan</button>
      </form>
    </section>

    <style>
      .sk-help-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-top: 4px solid #cc0000;
        border-radius: 10px;
        padding: 24px;
        margin: 24px 0;
        max-width: 760px;
      }
      .sk-dark .sk-help-card {
        background: #111827;
        border-color: #1f2937;
        color: #f1f5f9;
      }
      .sk-help-card h2 {
        margin: 0 0 6px;
        font-size: 1.35rem;
        color: inherit;
      }
      .sk-help-subtitle {
        margin: 0 0 18px;
        font-size: 0.92rem;
        color: #475569;
      }
      .sk-dark .sk-help-subtitle { color: #94a3b8; }
      .sk-help-alert {
        padding: 12px 14px;
        border-radius: 6px;
        margin-bottom: 16px;
        font-size: 0.92rem;
      }
      .sk-help-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
      .sk-help-error   { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
      .sk-help-grid { display: flex; flex-direction: column; gap: 14px; }
      .sk-help-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
      }
      .sk-help-field label {
        display: block;
        font-size: 0.86rem;
        font-weight: 600;
        margin-bottom: 6px;
      }
      .sk-req { color: #cc0000; }
      .sk-help-field input,
      .sk-help-field select,
      .sk-help-field textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #ffffff;
        color: #0f172a;
        font-size: 0.95rem;
      }
      .sk-dark .sk-help-field input,
      .sk-dark .sk-help-field select,
      .sk-dark .sk-help-field textarea {
        background: #0a0e17;
        border-color: #334155;
        color: #f1f5f9;
      }
      .sk-help-field input:focus,
      .sk-help-field select:focus,
      .sk-help-field textarea:focus {
        outline: none;
        border-color: #cc0000;
        box-shadow: 0 0 0 3px rgba(204, 0, 0, 0.14);
      }
      .sk-help-submit {
        align-self: flex-start;
        background: #cc0000;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 11px 24px;
        font-size: 0.95rem;
        font-weight: 700;
        cursor: pointer;
      }
      .sk-help-submit:hover { background: #a30000; }
      @media (max-width: 640px) {
        .sk-help-card { padding: 18px; }
        .sk-help-row { grid-template-columns: 1fr; }
        .sk-help-submit { width: 100%; }
      }
    </style>
    <?php
    return ob_get_clean();
});
