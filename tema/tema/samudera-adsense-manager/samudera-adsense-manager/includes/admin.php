<?php
/**
 * Admin interface untuk Samudera AdSense Manager
 * Menu: Iklan AdSense
 */

if (!defined('ABSPATH')) exit;

/**
 * Tambah menu admin
 */
function samudera_adsense_admin_menu() {
    add_menu_page(
        'Iklan AdSense',
        'Iklan AdSense',
        'manage_options',
        'samudera-adsense',
        'samudera_adsense_admin_page',
        'dashicons-megaphone',
        80
    );
}
add_action('admin_menu', 'samudera_adsense_admin_menu');

/**
 * Register settings
 */
function samudera_adsense_register_settings() {
    register_setting('samudera_adsense_group', SAMUDERA_ADSENSE_OPTION, 'samudera_adsense_sanitize');
}
add_action('admin_init', 'samudera_adsense_register_settings');

/**
 * Sanitize input
 */
function samudera_adsense_sanitize($input) {
    $fields = array(
        'publisher_id', 'ad_client_id', 'customer_id',
        'home_ad1_slot', 'home_ad1_custom', 'home_ad1_position',
        'home_ad2_slot', 'home_ad2_custom', 'home_ad2_position',
        'home_ad3_slot', 'home_ad3_custom', 'home_ad3_position',
        'single_ad1_slot', 'single_ad1_custom', 'single_ad1_position',
        'single_ad2_slot', 'single_ad2_custom', 'single_ad2_position',
        'single_ad3_slot', 'single_ad3_custom', 'single_ad3_position',
        'middle_paragraph',
    );

    $checkboxes = array(
        'enabled', 'lazy_load',
        'home_ad1_enabled', 'home_ad2_enabled', 'home_ad3_enabled',
        'single_ad1_enabled', 'single_ad2_enabled', 'single_ad3_enabled',
    );

    $clean = array();

    foreach ($fields as $f) {
        $clean[$f] = isset($input[$f]) ? sanitize_text_field($input[$f]) : '';
    }

    $raw_pub = function_exists('samudera_adsense_normalize_pub_id')
        ? samudera_adsense_normalize_pub_id($clean['publisher_id'])
        : ($clean['publisher_id'] !== '' ? $clean['publisher_id'] : 'pub-9612998119666642');

    $raw_client = function_exists('samudera_adsense_normalize_client_id')
        ? samudera_adsense_normalize_client_id($raw_pub)
        : 'ca-' . ltrim($raw_pub, 'ca-');

    $clean['publisher_id'] = $raw_pub;
    $clean['ad_client_id'] = $raw_client;
    $clean['customer_id']  = !empty($clean['customer_id'])
        ? $clean['customer_id']
        : (defined('SAMUDERA_ADSENSE_CUSTOMER_ID') ? SAMUDERA_ADSENSE_CUSTOMER_ID : '8449461302');

    // Untuk custom code, izinkan HTML/script
    $custom_fields = array(
        'home_ad1_custom', 'home_ad2_custom', 'home_ad3_custom',
        'single_ad1_custom', 'single_ad2_custom', 'single_ad3_custom',
    );
    foreach ($custom_fields as $cf) {
        if (isset($input[$cf]) && !empty($input[$cf])) {
            $clean[$cf] = $input[$cf];
        }
    }

    foreach ($checkboxes as $cb) {
        $clean[$cb] = isset($input[$cb]) ? '1' : '0';
    }

    return $clean;
}

/**
 * Halaman admin utama
 */
function samudera_adsense_admin_page() {
    $settings    = samudera_adsense_get_settings();
    $opt         = SAMUDERA_ADSENSE_OPTION;
    $pub_id      = !empty($settings['publisher_id']) ? $settings['publisher_id'] : 'pub-9612998119666642';
    $client_id   = !empty($settings['ad_client_id']) ? $settings['ad_client_id'] : 'ca-pub-9612998119666642';
    $customer_id = !empty($settings['customer_id']) ? $settings['customer_id'] : '8449461302';
    ?>
<div class="wrap">
    <h1><span class="dashicons dashicons-megaphone" style="font-size:28px;color:#cc0000;"></span> Samudera AdSense Manager</h1>
    <p style="font-size:14px;color:#666;">Tempatkan kode iklan AdSense di posisi strategis beranda &amp; halaman postingan. Masukkan kode iklan langsung di bawah ini.</p>

    <?php if (isset($_GET['settings-updated']) && $_GET['settings-updated'] == 'true'): ?>
        <div class="notice notice-success is-dismissible"><p><strong>✅ Pengaturan iklan berhasil disimpan!</strong> Jangan lupa purge cache LiteSpeed.</p></div>
    <?php endif; ?>

    <form method="post" action="options.php">
        <?php settings_fields('samudera_adsense_group'); ?>

        <!-- NAV TABS -->
        <h2 class="nav-tab-wrapper" style="margin-bottom:20px;">
            <a href="#tab-umum" class="nav-tab nav-tab-active" onclick="samuderaTabs(event,'tab-umum')">⚙️ Pengaturan Umum</a>
            <a href="#tab-beranda" class="nav-tab" onclick="samuderaTabs(event,'tab-beranda')">🏠 Iklan Beranda (3)</a>
            <a href="#tab-postingan" class="nav-tab" onclick="samuderaTabs(event,'tab-postingan')">📰 Iklan Postingan (3)</a>
            <a href="#tab-panduan" class="nav-tab" onclick="samuderaTabs(event,'tab-panduan')">📖 Panduan</a>
        </h2>

        <!-- TAB: PENGATURAN UMUM -->
        <div id="tab-umum" class="samudera-tab-content" style="display:block;">
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="publisher_id">Publisher ID AdSense</label></th>
                    <td>
                        <input type="text" id="publisher_id" name="<?php echo esc_attr($opt); ?>[publisher_id]"
                               value="<?php echo esc_attr($pub_id); ?>"
                               class="regular-text" placeholder="pub-9612998119666642" />
                        <p class="description">ID Publisher AdSense Anda. Otomatis terisi <code><?php echo esc_html($pub_id); ?></code> (Klien: <code><?php echo esc_html($client_id); ?></code>)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="customer_id">ID Pelanggan AdSense</label></th>
                    <td>
                        <input type="text" id="customer_id" name="<?php echo esc_attr($opt); ?>[customer_id]"
                               value="<?php echo esc_attr($customer_id); ?>"
                               class="regular-text" placeholder="8449461302" />
                        <p class="description">ID Pelanggan akun AdSense Anda: <code><?php echo esc_html($customer_id); ?></code></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Aktifkan Plugin</th>
                    <td>
                        <label>
                            <input type="checkbox" name="<?php echo esc_attr($opt); ?>[enabled]" value="1"
                                <?php checked($settings['enabled'] ?? '1', '1'); ?> />
                            <strong>Ya, tampilkan semua iklan</strong>
                        </label>
                        <p class="description">Centang untuk mengaktifkan semua iklan. Hilangkan centang untuk menonaktifkan sementara tanpa menghapus kode.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Lazy Load Iklan</th>
                    <td>
                        <label>
                            <input type="checkbox" name="<?php echo esc_attr($opt); ?>[lazy_load]" value="1"
                                <?php checked($settings['lazy_load'] ?? '0', '1'); ?> />
                            <strong>Muat iklan saat scroll (lazy load)</strong>
                        </label>
                        <p class="description">Meningkatkan PageSpeed. Iklan baru dimuat saat pengguna scroll ke area iklan.</p>
                    </td>
                </tr>
            </table>
        </div>

        <!-- TAB: BERANDA -->
        <div id="tab-beranda" class="samudera-tab-content" style="display:none;">
            <p style="background:#fff3cd;padding:10px 15px;border-left:4px solid #ffc107;border-radius:4px;">
                <strong>📍 3 Posisi Iklan Beranda:</strong><br>
                Iklan 1: Setelah Breaking News (paling atas, sebelum hero section) — <em>view tertinggi</em><br>
                Iklan 2: Setelah section Investigasi &amp; Gelar Fakta — <em>di tengah halaman</em><br>
                Iklan 3: Sebelum pagination — <em>di bawah, sebelum semua artikel terbaru</em>
            </p>

            <?php for ($i = 1; $i <= 3; $i++):
                $prefix = "home_ad{$i}";
                $positions = array(
                    'after_breaking'    => 'Setelah Breaking News (atas)',
                    'after_hero'        => 'Setelah Hero Section',
                    'after_investigasi' => 'Setelah Investigasi & Gelar Fakta',
                    'before_pagination' => 'Sebelum Pagination (bawah)',
                    'after_hukum'       => 'Setelah section Hukum & Kriminal',
                    'after_ekonomi'     => 'Setelah section Ekonomi & Bisnis',
                );
            ?>
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:20px;margin-bottom:20px;">
                <h3 style="margin-top:0;color:#cc0000;">🏠 Iklan Beranda #<?php echo $i; ?></h3>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">Aktifkan</th>
                        <td>
                            <label>
                                <input type="checkbox" name="<?php echo esc_attr($opt); ?>[<?php echo esc_attr($prefix); ?>_enabled]" value="1"
                                    <?php checked($settings[$prefix . '_enabled'] ?? '1', '1'); ?> />
                                Tampilkan iklan ini
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label>Posisi di Beranda</label></th>
                        <td>
                            <select name="<?php echo esc_attr($opt); ?>[<?php echo esc_attr($prefix); ?>_position]" class="regular-text">
                                <?php foreach ($positions as $val => $label): ?>
                                    <option value="<?php echo esc_attr($val); ?>"
                                        <?php selected($settings[$prefix . '_position'] ?? '', $val); ?>>
                                        <?php echo esc_html($label); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label>Slot ID AdSense</label></th>
                        <td>
                            <input type="text" name="<?php echo esc_attr($opt); ?>[<?php echo esc_attr($prefix); ?>_slot]"
                                   value="<?php echo esc_attr($settings[$prefix . '_slot'] ?? ''); ?>"
                                   class="regular-text" placeholder="contoh: 7644486992" />
                            <p class="description">ID Slot dari unit iklan AdSense (angka). Biarkan kosong jika menggunakan custom code.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label>ATAU Custom Code Iklan</label></th>
                        <td>
                            <textarea name="<?php echo esc_attr($opt); ?>[<?php echo esc_attr($prefix); ?>_custom]"
                                    rows="5" class="large-text code"
                                    placeholder="Tempel kode iklan lengkap (script + ins) di sini..."><?php echo esc_textarea($settings[$prefix . '_custom'] ?? ''); ?></textarea>
                            <p class="description">Jika diisi, custom code akan menggantikan Slot ID. Gunakan untuk kode iklan non-AdSense juga.</p>
                        </td>
                    </tr>
                </table>
            </div>
            <?php endfor; ?>
        </div>

        <!-- TAB: POSTINGAN -->
        <div id="tab-postingan" class="samudera-tab-content" style="display:none;">
            <p style="background:#e7f5ff;padding:10px 15px;border-left:4px solid #3b82f6;border-radius:4px;">
                <strong>📍 3 Posisi Iklan di Halaman Postingan:</strong><br>
                Iklan 1: Sebelum konten / setelah judul — <em>langsung terlihat saat buka artikel</em><br>
                Iklan 2: Tengah konten (setelah paragraf ke-N) — <em>view tinggi, pembaca pasti lewat</em><br>
                Iklan 3: Setelah konten / sebelum komentar — <em>di akhir artikel</em>
            </p>

            <?php
            $single_ads = array(
                1 => array('label' => 'Atas (Sebelum Konten)', 'positions' => array(
                    'before_content' => 'Sebelum konten (setelah judul & meta)',
                    'after_title'     => 'Langsung setelah judul',
                )),
                2 => array('label' => 'Tengah Konten', 'positions' => array(
                    'middle_content' => 'Tengah konten (otomatis setelah paragraf ke-N)',
                    'after_paragraph_2' => 'Setelah paragraf ke-2',
                    'after_paragraph_3' => 'Setelah paragraf ke-3',
                    'after_paragraph_4' => 'Setelah paragraf ke-4',
                    'after_paragraph_5' => 'Setelah paragraf ke-5',
                )),
                3 => array('label' => 'Bawah (Setelah Konten)', 'positions' => array(
                    'after_content'  => 'Setelah konten (sebelum komentar)',
                    'before_comment' => 'Sebelum form komentar',
                    'after_comment'  => 'Setelah form komentar',
                )),
            );

            for ($i = 1; $i <= 3; $i++):
                $prefix = "single_ad{$i}";
                $info = $single_ads[$i];
            ?>
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:20px;margin-bottom:20px;">
                <h3 style="margin-top:0;color:#cc0000;">📰 Iklan Postingan #<?php echo $i; ?> — <?php echo esc_html($info['label']); ?></h3>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">Aktifkan</th>
                        <td>
                            <label>
                                <input type="checkbox" name="<?php echo esc_attr($opt); ?>[<?php echo esc_attr($prefix); ?>_enabled]" value="1"
                                    <?php checked($settings[$prefix . '_enabled'] ?? '1', '1'); ?> />
                                Tampilkan iklan ini
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label>Posisi</label></th>
                        <td>
                            <select name="<?php echo esc_attr($opt); ?>[<?php echo esc_attr($prefix); ?>_position]" class="regular-text">
                                <?php foreach ($info['positions'] as $val => $label): ?>
                                    <option value="<?php echo esc_attr($val); ?>"
                                        <?php selected($settings[$prefix . '_position'] ?? '', $val); ?>>
                                        <?php echo esc_html($label); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label>Slot ID AdSense</label></th>
                        <td>
                            <input type="text" name="<?php echo esc_attr($opt); ?>[<?php echo esc_attr($prefix); ?>_slot]"
                                   value="<?php echo esc_attr($settings[$prefix . '_slot'] ?? ''); ?>"
                                   class="regular-text" placeholder="contoh: 1234567890" />
                            <p class="description">ID Slot dari unit iklan AdSense (angka). Biarkan kosong jika menggunakan custom code.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label>ATAU Custom Code Iklan</label></th>
                        <td>
                            <textarea name="<?php echo esc_attr($opt); ?>[<?php echo esc_attr($prefix); ?>_custom]"
                                    rows="5" class="large-text code"
                                    placeholder="Tempel kode iklan lengkap di sini..."><?php echo esc_textarea($settings[$prefix . '_custom'] ?? ''); ?></textarea>
                            <p class="description">Jika diisi, custom code akan menggantikan Slot ID.</p>
                        </td>
                    </tr>
                </table>
            </div>
            <?php endfor; ?>

            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="middle_paragraph">Paragraf ke-berapa untuk Iklan Tengah?</label></th>
                    <td>
                        <input type="number" id="middle_paragraph" name="<?php echo esc_attr($opt); ?>[middle_paragraph]"
                               value="<?php echo esc_attr($settings['middle_paragraph'] ?? '3'); ?>"
                               min="1" max="20" style="width:80px;" />
                        <p class="description">Iklan tengah akan disisipkan setelah paragraf ke-<strong><?php echo esc_html($settings['middle_paragraph'] ?? '3'); ?></strong> di artikel. Default: 3.</p>
                    </td>
                </tr>
            </table>
        </div>

        <!-- TAB: PANDUAN -->
        <div id="tab-panduan" class="samudera-tab-content" style="display:none;">
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:25px;">
                <h3 style="color:#cc0000;margin-top:0;">📖 Panduan Penempatan Iklan</h3>

                <h4>🎯 Target Pendapatan — Strategi Penempatan</h4>
                <p>Untuk portal berita dengan trafik Indonesia, penempatan iklan terbaik adalah:</p>
                <ol>
                    <li><strong>Beranda — Iklan 1 (Atas):</strong> Setelah Breaking News, sebelum Hero Section. Ini area dengan view tertinggi karena setiap pengunjung yang buka beranda pasti lewat sini. Gunakan unit <code>Display</code> responsif.</li>
                    <li><strong>Beranda — Iklan 2 (Tengah):</strong> Setelah section Investigasi. Pengunjung yang scroll ke bawah menunjukkan engagement tinggi.</li>
                    <li><strong>Beranda — Iklan 3 (Bawah):</strong> Sebelum pagination. Pengunjung yang sampai ke sini cenderung klik iklan.</li>
                    <li><strong>Postingan — Iklan 1 (Atas):</strong> Sebelum konten. View 100% karena langsung terlihat saat buka artikel.</li>
                    <li><strong>Postingan — Iklan 2 (Tengah):</strong> Setelah paragraf ke-3. Tidak mengganggu, tapi pasti terlihat saat membaca.</li>
                    <li><strong>Postingan — Iklan 3 (Bawah):</strong> Setelah konten. Pengunjung yang selesai baca artikel cenderung melihat iklan di sini.</li>
                </ol>

                <h4>📝 Cara Input Kode Iklan</h4>
                <p><strong>Pilihan A — Slot ID saja (mudah):</strong></p>
                <p>Isi hanya kolom <strong>Slot ID</strong> dengan angka dari AdSense (contoh: <code>7644486992</code>). Plugin akan generate kode lengkap otomatis.</p>

                <p><strong>Pilihan B — Custom Code (fleksibel):</strong></p>
                <p>Tempel kode iklan lengkap dari AdSense di kolom <strong>Custom Code</strong>. Format:</p>
                <pre style="background:#f1f5f9;padding:15px;border-radius:4px;overflow-x:auto;font-size:12px;">&lt;ins class="adsbygoogle"
     style="display:block"
     data-ad-client="<?php echo esc_html($client_id); ?>"
     data-ad-slot="7644486992"
     data-ad-format="auto"
     data-full-width-responsive="true"&gt;&lt;/ins&gt;
&lt;script&gt;
     (adsbygoogle = window.adsbygoogle || []).push({});
&lt;/script&gt;</pre>
                <p><em>Catatan: Jika Custom Code diisi, Slot ID akan diabaikan.</em></p>

                <h4>⚡ Tips Optimasi</h4>
                <ul style="list-style:disc;padding-left:20px;">
                    <li>Aktifkan <strong>Lazy Load</strong> untuk meningkatkan PageSpeed score</li>
                    <li>Gunakan unit iklan <strong>Responsif</strong> (Responsive) untuk hasil terbaik di mobile</li>
                    <li>Jangan lebih dari 3 iklan per halaman untuk menjaga pengalaman pengguna</li>
                    <li>Setelah simpan, selalu <strong>purge cache LiteSpeed</strong> agar perubahan langsung terlihat</li>
                    <li>Pantau performa di <a href="https://www.google.com/adsense" target="_blank">Google AdSense Dashboard</a></li>
                </ul>

                <h4>🔧 Troubleshooting</h4>
                <ul style="list-style:disc;padding-left:20px;">
                    <li><strong>Iklan tidak muncul?</strong> Pastikan Publisher ID benar, cache LiteSpeed sudah di-purge, dan akun AdSense sudah disetujui.</li>
                    <li><strong>Iklan kosong/blank?</strong> Normal untuk situs baru. Google butuh waktu 24-48 jam untuk mulai menayangkan iklan relevan.</li>
                    <li><strong>Ada 2 script loader?</strong> Plugin hanya inject 1x loader. Jika theme Anda sudah inject, hapus dari theme.</li>
                </ul>
            </div>
        </div>

        <?php submit_button('💾 Simpan Pengaturan Iklan', 'primary large', 'submit', true); ?>
    </form>

    <script>
    function samuderaTabs(e, targetId) {
        e.preventDefault();
        document.querySelectorAll('.samudera-tab-content').forEach(function(el) {
            el.style.display = 'none';
        });
        document.getElementById(targetId).style.display = 'block';
        document.querySelectorAll('.nav-tab').forEach(function(el) {
            el.classList.remove('nav-tab-active');
        });
        e.target.classList.add('nav-tab-active');
    }
    </script>
</div>
<?php
}