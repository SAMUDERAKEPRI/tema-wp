<?php
/*
Plugin Name: Samudera Kepri Widgets Core
Plugin URI: https://www.samuderakepri.co.id/
Description: Plugin esensial untuk mendaftarkan Area Widget tambahan (Banner Artikel & Sidebar Kanan) serta Custom Widget khusus untuk tema Samudera Lite.
Version: 1.0.0
Author: Media Samudera Kepri
Author URI: https://www.samuderakepri.co.id/
Text Domain: samudera-widgets
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Mencegah akses langsung ke file
}

/**
 * 1. Mendaftarkan Area Widget (Sidebars) Tambahan
 * Area ini dipanggil di dalam file single.php tema Anda.
 */
function sk_register_custom_sidebars() {
    
    // Area Banner Khusus (Tampil di bawah konten artikel pada single.php)
    register_sidebar( array(
        'name'          => 'Area Banner Khusus Artikel',
        'id'            => 'samudera-banner-area',
        'description'   => 'Tambahkan widget banner atau iklan di sini. Akan tampil di bawah isi konten pada halaman detail berita.',
        'before_widget' => '<div id="%1$s" class="widget %2$s sk-banner-widget" style="margin: 25px 0; text-align: center;">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="screen-reader-text" style="display:none;">',
        'after_title'   => '</h3>',
    ) );

    // Sidebar Kanan Khusus (Tampil di bagian bawah sidebar pada single.php)
    register_sidebar( array(
        'name'          => 'Sidebar Kanan (Plugin)',
        'id'            => 'sidebar-right',
        'description'   => 'Widget yang diletakkan di sini akan tampil di bagian bawah sidebar kanan pada halaman detail berita.',
        'before_widget' => '<div id="%1$s" class="widget %2$s mag-sidebar-box" style="background: #ffffff; border: 1px solid #e2e8f0; border-top: 3px solid #cc0000; border-radius: 8px; padding: 15px; margin-bottom: 25px;">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="mag-box-title" style="font-size: 13px; font-weight: 800; border-bottom: 2px solid #cc0000; padding-bottom: 8px; margin-top: 0; margin-bottom: 15px; text-transform: uppercase; color: #0f172a;">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'sk_register_custom_sidebars' );

/**
 * 2. Membuat Widget Kustom: Samudera Kepri - Banner Khusus
 * Widget ini memudahkan pemasangan gambar banner/iklan beserta link tujuannya.
 */
class SK_Banner_Widget extends WP_Widget {

    // Konstruktor Widget
    function __construct() {
        parent::__construct(
            'sk_banner_widget',
            'Samudera Kepri - Banner Khusus',
            array( 'description' => 'Widget khusus untuk menampilkan gambar banner iklan dengan tautan (Cocok untuk diletakkan di Area Banner Khusus Artikel).' )
        );
    }

    // Tampilan Widget di Halaman Depan (Front-end)
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        
        $title     = ! empty( $instance['title'] ) ? $instance['title'] : '';
        $image_url = ! empty( $instance['image_url'] ) ? $instance['image_url'] : '';
        $link_url  = ! empty( $instance['link_url'] ) ? $instance['link_url'] : '#';

        if ( ! empty( $title ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $title ) . $args['after_title'];
        }

        if ( ! empty( $image_url ) ) {
            echo '<a href="' . esc_url( $link_url ) . '" target="_blank" rel="noopener noreferrer">';
            echo '<img src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $title ) . '" style="max-width: 100%; height: auto; border-radius: 6px; display: block; margin: 0 auto; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">';
            echo '</a>';
        }

        echo $args['after_widget'];
    }

    // Form Pengaturan Widget di Dashboard Admin (Back-end)
    public function form( $instance ) {
        $title     = ! empty( $instance['title'] ) ? $instance['title'] : '';
        $image_url = ! empty( $instance['image_url'] ) ? $instance['image_url'] : '';
        $link_url  = ! empty( $instance['link_url'] ) ? $instance['link_url'] : '';
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">Judul Banner (Opsional):</label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'image_url' ) ); ?>">URL Gambar Banner:</label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'image_url' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'image_url' ) ); ?>" type="url" value="<?php echo esc_attr( $image_url ); ?>" placeholder="https://www.samuderakepri.co.id/.../gambar.webp">
            <small><em>Masukkan link gambar yang sudah diunggah di menu Media.</em></small>
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'link_url' ) ); ?>">URL Tujuan Tautan:</label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'link_url' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'link_url' ) ); ?>" type="url" value="<?php echo esc_attr( $link_url ); ?>" placeholder="https://...">
        </p>
        <?php
    }

    // Menyimpan Pembaruan Data Widget
    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title']     = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
        $instance['image_url'] = ( ! empty( $new_instance['image_url'] ) ) ? esc_url_raw( $new_instance['image_url'] ) : '';
        $instance['link_url']  = ( ! empty( $new_instance['link_url'] ) ) ? esc_url_raw( $new_instance['link_url'] ) : '';
        return $instance;
    }
}

/**
 * 3. Mendaftarkan Custom Widget ke WordPress
 */
function sk_register_custom_widgets() {
    register_widget( 'SK_Banner_Widget' );
}
add_action( 'widgets_init', 'sk_register_custom_widgets' );

?>