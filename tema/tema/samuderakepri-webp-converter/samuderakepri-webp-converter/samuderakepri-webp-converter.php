<?php
/**
 * Plugin Name: SamuderaKepri WebP Converter
 * Description: Konversi gambar JPG/PNG ke WebP dan ganti SEMUA URL gambar di front-end ke WebP.
 * Version:     3.2
 * Author:      Media IT Support
 * License:     GPL2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SWC_VERSION', '3.2' );
define( 'SWC_QUALITY', 82 );
define( 'SWC_CF_ZONE_ID', '085e82f42cddf484dbf1d700a20d4724' );

class SamuderaKepri_WebP_Converter {

    public function __construct() {
        // Konversi gambar baru saat upload
        add_filter( 'wp_generate_attachment_metadata', array( $this, 'convert_uploaded_image' ), 10, 2 );

        // FIX: Priority 20 agar jalan SETELAH tema tambah srcset
        add_filter( 'wp_get_attachment_image_src', array( $this, 'replace_image_src' ), 20, 4 );
        add_filter( 'wp_get_attachment_url', array( $this, 'replace_attachment_url' ), 20, 2 );
        add_filter( 'the_content', array( $this, 'replace_html_urls' ), 100 );
        add_filter( 'post_thumbnail_html', array( $this, 'replace_html_urls' ), 20 );
        add_filter( 'wp_get_attachment_image_attributes', array( $this, 'replace_image_attributes' ), 20, 3 );
        
        // Tambahkan menu admin
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );

        // Tambahkan kolom WebP di Media Library
        add_filter( 'manage_media_columns', array( $this, 'add_media_column' ) );
        add_action( 'manage_media_custom_column', array( $this, 'media_column_content' ), 10, 2 );

        // Register AJAX handlers
        add_action( 'wp_ajax_swc_bulk_convert', array( $this, 'ajax_bulk_convert' ) );
        add_action( 'wp_ajax_swc_purge_cloudflare', array( $this, 'ajax_purge_cloudflare' ) );
        add_action( 'wp_ajax_swc_save_token', array( $this, 'ajax_save_token' ) );
    }

    /**
     * Konversi gambar saat upload
     */
    public function convert_uploaded_image( $metadata, $attachment_id ) {
        if ( ! function_exists( 'imagewebp' ) ) return $metadata;

        $file_path = get_attached_file( $attachment_id );
        if ( ! $file_path || ! file_exists( $file_path ) ) return $metadata;

        $file_type = wp_check_filetype( $file_path );
        if ( ! in_array( $file_type['type'], array( 'image/jpeg', 'image/png' ) ) ) return $metadata;

        $this->convert_single_file( $file_path );

        if ( ! empty( $metadata['sizes'] ) ) {
            $upload_dir = dirname( $file_path );
            foreach ( $metadata['sizes'] as $size ) {
                $thumb_path = $upload_dir . '/' . $size['file'];
                if ( file_exists( $thumb_path ) ) {
                    $this->convert_single_file( $thumb_path );
                }
            }
        }

        $this->purge_cloudflare_cache();
        return $metadata;
    }

    /**
     * Konversi satu file ke WebP
     */
    private function convert_single_file( $file_path ) {
        $webp_path = preg_replace( '/\.(jpg|jpeg|png)$/i', '.webp', $file_path );
        if ( file_exists( $webp_path ) ) return true;

        $file_type = wp_check_filetype( $file_path );
        $image = null;

        if ( $file_type['type'] === 'image/jpeg' ) {
            $image = @imagecreatefromjpeg( $file_path );
        } elseif ( $file_type['type'] === 'image/png' ) {
            $image = @imagecreatefrompng( $file_path );
            if ( $image ) {
                imagepalettetotruecolor( $image );
                imagealphablending( $image, true );
                imagesavealpha( $image, true );
            }
        }

        if ( ! $image ) return false;

        $success = imagewebp( $image, $webp_path, SWC_QUALITY );
        imagedestroy( $image );
        return $success;
    }

    /**
     * Ganti URL di wp_get_attachment_image_src
     */
    public function replace_image_src( $image, $attachment_id, $size, $icon ) {
        if ( is_admin() || ! $image ) return $image;
        $image[0] = $this->maybe_replace_to_webp( $image[0] );
        return $image;
    }

    /**
     * Ganti URL di wp_get_attachment_url
     */
    public function replace_attachment_url( $url, $attachment_id ) {
        if ( is_admin() ) return $url;
        return $this->maybe_replace_to_webp( $url );
    }

    /**
     * Ganti URL di konten HTML
     */
    public function replace_html_urls( $content ) {
        if ( empty( $content ) || is_admin() ) return $content;
        
        // Ganti src dan data-src
        $pattern = '/(src|data-src|data-lazy-src)=["\']([^"\']+)\.(jpg|jpeg|png)["\']/i';
        $content = preg_replace( $pattern, '$1="$2.webp"', $content );

        // Ganti srcset dan data-srcset
        $content = preg_replace_callback( '/(srcset|data-srcset)=["\']([^"\']+)["\']/i', function( $matches ) {
            $attr_name = $matches[1];
            $srcset = $matches[2];
            $urls = explode( ',', $srcset );
            $new_urls = array();
            foreach ( $urls as $url_part ) {
                $url_part = trim( $url_part );
                if ( preg_match( '/\.(jpg|jpeg|png)(\s+\d+w)?$/i', $url_part ) ) {
                    $new_urls[] = preg_replace( '/\.(jpg|jpeg|png)(\s+\d+w)?$/i', '.webp$1', $url_part );
                } else {
                    $new_urls[] = $url_part;
                }
            }
            return $attr_name . '="' . implode( ', ', $new_urls ) . '"';
        }, $content );

        return $content;
    }

    /**
     * Ganti URL di atribut gambar
     */
    public function replace_image_attributes( $attr, $attachment, $size ) {
        if ( is_admin() ) return $attr;
        if ( isset( $attr['src'] ) ) {
            $attr['src'] = $this->maybe_replace_to_webp( $attr['src'] );
        }
        // FIX: Ganti semua URL di srcset ke WebP
        if ( isset( $attr['srcset'] ) ) {
            $attr['srcset'] = preg_replace( '/\.(jpg|jpeg|png)(\s+\d+w)/i', '.webp$1', $attr['srcset'] );
        }
        // FIX: Ganti data-srcset juga (untuk lazy load)
        if ( isset( $attr['data-srcset'] ) ) {
            $attr['data-srcset'] = preg_replace( '/\.(jpg|jpeg|png)(\s+\d+w)/i', '.webp$1', $attr['data-srcset'] );
        }
        return $attr;
    }

    /**
     * Fungsi pembantu: Ganti ekstensi ke WebP jika bukan di admin
     */
    private function maybe_replace_to_webp( $url ) {
        if ( preg_match( '/\.(jpg|jpeg|png)$/i', $url ) ) {
            return preg_replace( '/\.(jpg|jpeg|png)$/i', '.webp', $url );
        }
        return $url;
    }

    /**
     * Tambahkan menu admin
     */
    public function add_admin_menu() {
        add_management_page(
            'SamuderaKepri WebP Converter',
            'WebP Converter',
            'manage_options',
            'samuderakepri-webp-converter',
            array( $this, 'admin_page' )
        );
    }

    /**
     * Halaman admin
     */
    public function admin_page() {
        $total_images = $this->count_images();
        $converted = $this->count_converted();
        $percentage = $total_images > 0 ? round( ( $converted / $total_images ) * 100 ) : 0;
        $cf_token = get_option( 'swc_cf_token', '' );
        ?>
        <div class="wrap">
            <h1>SamuderaKepri WebP Converter v3.2</h1>
            
            <div style="background:#fff;padding:20px;border:1px solid #ccd0d4;border-radius:4px;margin-top:15px;max-width:600px;">
                <h2 style="margin-top:0;">Status Konversi</h2>
                <p><strong>Total Gambar:</strong> <?php echo $total_images; ?></p>
                <p><strong>Sudah Dikonversi:</strong> <?php echo $converted; ?></p>
                <p><strong>Progress:</strong> <?php echo $percentage; ?>%</p>
                
                <div style="background:#e0e0e0;border-radius:4px;height:25px;margin:10px 0;">
                    <div style="background:#2271b1;height:25px;border-radius:4px;width:<?php echo $percentage; ?>%;transition:width 0.5s;"></div>
                </div>
                
                <p>
                    <button type="button" class="button button-primary" id="swc-convert-btn" onclick="swcStartConvert()">
                        Mulai Bulk Konversi
                    </button>
                    <span id="swc-status"></span>
                </p>
            </div>

            <div style="background:#fff;padding:20px;border:1px solid #ccd0d4;border-radius:4px;margin-top:15px;max-width:600px;">
                <h2 style="margin-top:0;">Cloudflare Integration</h2>
                <p>Masukkan Cloudflare API Token untuk auto-purge cache setelah konversi.</p>
                <p>
                    <input type="text" id="swc-cf-token" class="regular-text" placeholder="Cloudflare API Token" value="<?php echo esc_attr( $cf_token ); ?>" style="width:100%;max-width:400px;" />
                </p>
                <p>
                    <button type="button" class="button" onclick="swcSaveToken()">Simpan Token</button>
                    <button type="button" class="button" onclick="swcPurgeCloudflare()">Purge Cloudflare Cache</button>
                    <span id="swc-cf-status"></span>
                </p>
            </div>
        </div>

        <script>
        function swcStartConvert() {
            document.getElementById('swc-convert-btn').disabled = true;
            document.getElementById('swc-status').innerHTML = ' Memulai...';
            swcConvertBatch(0);
        }

        function swcConvertBatch(offset) {
            jQuery.post(ajaxurl, {
                action: 'swc_bulk_convert', offset: offset,
                _ajax_nonce: '<?php echo wp_create_nonce( 'swc_bulk_convert' ); ?>'
            }, function(response) {
                if (response.success) {
                    var data = response.data;
                    document.getElementById('swc-status').innerHTML = ' Mengkonversi... ' + data.converted + ' dari ' + data.total + ' gambar';
                    if (data.done) {
                        document.getElementById('swc-convert-btn').disabled = false;
                        document.getElementById('swc-status').innerHTML = ' ✅ Selesai! ' + data.converted + ' gambar dikonversi.';
                    } else {
                        swcConvertBatch(data.offset);
                    }
                } else {
                    document.getElementById('swc-convert-btn').disabled = false;
                    document.getElementById('swc-status').innerHTML = ' ❌ Error: ' + response.data;
                }
            });
        }

        function swcPurgeCloudflare() {
            document.getElementById('swc-cf-status').innerHTML = ' Purging...';
            jQuery.post(ajaxurl, { action: 'swc_purge_cloudflare', _ajax_nonce: '<?php echo wp_create_nonce( 'swc_purge' ); ?>' }, function(response) {
                document.getElementById('swc-cf-status').innerHTML = response.success ? ' ✅ ' + response.data : ' ❌ ' + response.data;
            });
        }

        function swcSaveToken() {
            var token = document.getElementById('swc-cf-token').value;
            document.getElementById('swc-cf-status').innerHTML = ' Menyimpan...';
            jQuery.post(ajaxurl, { action: 'swc_save_token', token: token, _ajax_nonce: '<?php echo wp_create_nonce( 'swc_save_token' ); ?>' }, function(response) {
                document.getElementById('swc-cf-status').innerHTML = response.success ? ' ✅ ' + response.data : ' ❌ ' + response.data;
            });
        }
        </script>
        <?php
    }

    public function ajax_bulk_convert() {
        check_ajax_referer( 'swc_bulk_convert' );
        if ( ! function_exists( 'imagewebp' ) ) wp_send_json_error( 'GD Library tidak mendukung WebP' );

        $offset = intval( $_POST['offset'] );
        $batch_size = 10;
        $args = array(
            'post_type' => 'attachment', 'post_status' => 'inherit',
            'posts_per_page' => $batch_size, 'offset' => $offset,
            'post_mime_type' => array( 'image/jpeg', 'image/png' ), 'fields' => 'ids',
        );
        $query = new WP_Query( $args );
        $total = $this->count_images();

        foreach ( $query->posts as $attachment_id ) {
            $file_path = get_attached_file( $attachment_id );
            if ( $file_path && file_exists( $file_path ) ) {
                $this->convert_single_file( $file_path );
                $metadata = wp_get_attachment_metadata( $attachment_id );
                if ( ! empty( $metadata['sizes'] ) ) {
                    $upload_dir = dirname( $file_path );
                    foreach ( $metadata['sizes'] as $size ) {
                        $thumb_path = $upload_dir . '/' . $size['file'];
                        if ( file_exists( $thumb_path ) ) $this->convert_single_file( $thumb_path );
                    }
                }
            }
        }

        wp_send_json_success( array(
            'converted' => $this->count_converted(), 'total' => $total,
            'offset' => $offset + $batch_size, 'done' => ( $offset + $batch_size ) >= $total,
        ) );
    }

    public function ajax_purge_cloudflare() {
        check_ajax_referer( 'swc_purge' );
        $token = get_option( 'swc_cf_token', '' );
        if ( ! $token ) wp_send_json_error( 'Token Cloudflare belum disimpan.' );
        $result = $this->purge_cloudflare_cache();
        if ( $result ) wp_send_json_success( 'Cache Cloudflare berhasil di-purge.' );
        else wp_send_json_error( 'Gagal purge cache. Periksa token Cloudflare.' );
    }

    public function ajax_save_token() {
        check_ajax_referer( 'swc_save_token' );
        $token = sanitize_text_field( $_POST['token'] );
        update_option( 'swc_cf_token', $token );
        wp_send_json_success( 'Token Cloudflare berhasil disimpan.' );
    }

    private function count_images() {
        $query = new WP_Query( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'posts_per_page' => -1, 'post_mime_type' => array( 'image/jpeg', 'image/png' ), 'fields' => 'ids' ) );
        return $query->found_posts;
    }

    private function count_converted() {
        $query = new WP_Query( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'posts_per_page' => -1, 'post_mime_type' => array( 'image/jpeg', 'image/png' ), 'fields' => 'ids' ) );
        $converted = 0;
        foreach ( $query->posts as $attachment_id ) {
            $file_path = get_attached_file( $attachment_id );
            if ( $file_path ) {
                $webp_path = preg_replace( '/\.(jpg|jpeg|png)$/i', '.webp', $file_path );
                if ( file_exists( $webp_path ) ) $converted++;
            }
        }
        return $converted;
    }

    public function add_media_column( $columns ) {
        $columns['webp_status'] = 'WebP';
        return $columns;
    }

    public function media_column_content( $column_name, $attachment_id ) {
        if ( $column_name === 'webp_status' ) {
            $file_path = get_attached_file( $attachment_id );
            if ( $file_path ) {
                $webp_path = preg_replace( '/\.(jpg|jpeg|png)$/i', '.webp', $file_path );
                echo file_exists( $webp_path ) ? '<span style="color:green;">✅ WebP</span>' : '<span style="color:red;">❌ JPG/PNG</span>';
            }
        }
    }

    private function purge_cloudflare_cache() {
        $token = get_option( 'swc_cf_token', '' );
        if ( ! $token ) return false;
        $response = wp_remote_post(
            'https://api.cloudflare.com/client/v4/zones/' . SWC_CF_ZONE_ID . '/purge_cache',
            array(
                'headers' => array( 'Authorization' => 'Bearer ' . $token, 'Content-Type' => 'application/json' ),
                'body' => json_encode( array( 'purge_everything' => true ) ),
                'timeout' => 10,
            )
        );
        if ( ! is_wp_error( $response ) ) {
            $body = json_decode( wp_remote_retrieve_body( $response ), true );
            return isset( $body['success'] ) && $body['success'];
        }
        return false;
    }
}

new SamuderaKepri_WebP_Converter();