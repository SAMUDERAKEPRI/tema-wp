<?php
/**
 * SamuderaKepri News - Functions & Theme Setup
 *
 * @package SamuderaKepri_News
 * @version 2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SK_NEWS_VERSION', '2.0.0' );
define( 'SK_NEWS_DIR', get_template_directory() );
define( 'SK_NEWS_URI', get_template_directory_uri() );

require_once SK_NEWS_DIR . '/inc/theme-options.php';

/**
 * Setup fitur tema, ukuran gambar LCP/WebP, dan lokasi menu navigasi.
 */
function sk_news_setup() {
	load_theme_textdomain( 'samuderakepri-news', SK_NEWS_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 91,
			'width'       => 435,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	// Ukuran gambar wajib untuk kompatibilitas LCP, WebP Converter & plugin SK Header Manager.
	add_image_size( 'sk-featured-large', 1200, 675, true );
	add_image_size( 'sk-archive-thumb', 600, 338, true );
	add_image_size( 'sk-list-thumb', 370, 200, true );
	add_image_size( 'sk-sidebar-thumb', 300, 200, true );

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Menu Kategori Utama', 'samuderakepri-news' ),
			'utility' => esc_html__( 'Menu Utilitas Atas', 'samuderakepri-news' ),
		)
	);
}
add_action( 'after_setup_theme', 'sk_news_setup' );

/**
 * Set content width standar WordPress.
 */
function sk_news_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'sk_news_content_width', 820 );
}
add_action( 'after_setup_theme', 'sk_news_content_width', 0 );

/**
 * Daftarkan area widget wajib (sidebar-right & samudera-banner-area)
 * dengan pengecekan agar tidak bentrok dengan plugin Samudera Kepri Widgets Core.
 */
function sk_news_register_sidebars() {
	global $wp_registered_sidebars;

	if ( ! isset( $wp_registered_sidebars['sidebar-right'] ) ) {
		register_sidebar(
			array(
				'name'          => esc_html__( 'Sidebar Kanan', 'samuderakepri-news' ),
				'id'            => 'sidebar-right',
				'description'   => esc_html__( 'Tampil di sidebar kanan halaman artikel, arsip, dan halaman statis.', 'samuderakepri-news' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s sk-sidebar-widget mag-sidebar-box">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="sk-widget-title mag-box-title">',
				'after_title'   => '</h3>',
			)
		);
	}

	if ( ! isset( $wp_registered_sidebars['samudera-banner-area'] ) ) {
		register_sidebar(
			array(
				'name'          => esc_html__( 'Area Banner Khusus Artikel', 'samuderakepri-news' ),
				'id'            => 'samudera-banner-area',
				'description'   => esc_html__( 'Tampil tepat di bawah konten artikel tunggal (single.php).', 'samuderakepri-news' ),
				'before_widget' => '<div id="%1$s" class="widget %2$s sk-banner-widget sk-ad-wrapper">',
				'after_widget'  => '</div>',
				'before_title'  => '<h3 class="sk-sr-only">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'sk_news_register_sidebars', 20 );

/**
 * Enqueue Google Fonts (Plus Jakarta Sans & Source Serif 4) + asset CSS/JS tema.
 */
function sk_news_enqueue_assets() {
	wp_enqueue_style(
		'sk-news-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;0,8..60,700;1,8..60,400&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'sk-news-style',
		get_stylesheet_uri(),
		array( 'sk-news-fonts' ),
		SK_NEWS_VERSION
	);

	wp_enqueue_style(
		'sk-news-main',
		SK_NEWS_URI . '/assets/css/main.css',
		array( 'sk-news-style' ),
		SK_NEWS_VERSION
	);

	wp_enqueue_script(
		'sk-news-script',
		SK_NEWS_URI . '/assets/js/main.js',
		array(),
		SK_NEWS_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'sk_news_enqueue_assets' );

/**
 * Tambahkan class body untuk dark mode atau kontrol sidebar mobile.
 */
function sk_news_body_classes( $classes ) {
	$opts = sk_news_get_options();
	if ( empty( $opts['show_mobile_sidebar'] ) ) {
		$classes[] = 'sk-hide-mobile-sidebar';
	}
	return $classes;
}
add_filter( 'body_class', 'sk_news_body_classes' );

/**
 * Format tanggal bahasa Indonesia (WIB).
 */
function sk_news_indonesian_date( $timestamp = null ) {
	if ( null === $timestamp ) {
		$timestamp = current_time( 'timestamp' );
	}
	$hari = array(
		'Sunday'    => 'Minggu',
		'Monday'    => 'Senin',
		'Tuesday'   => 'Selasa',
		'Wednesday' => 'Rabu',
		'Thursday'  => 'Kamis',
		'Friday'    => 'Jumat',
		'Saturday'  => 'Sabtu',
	);
	$bulan = array(
		1  => 'Januari',
		2  => 'Februari',
		3  => 'Maret',
		4  => 'April',
		5  => 'Mei',
		6  => 'Juni',
		7  => 'Juli',
		8  => 'Agustus',
		9  => 'September',
		10 => 'Oktober',
		11 => 'November',
		12 => 'Desember',
	);

	$day_en   = gmdate( 'l', $timestamp );
	$day_name = isset( $hari[ $day_en ] ) ? $hari[ $day_en ] : $day_en;
	$month_id = (int) gmdate( 'n', $timestamp );
	$mon_name = isset( $bulan[ $month_id ] ) ? $bulan[ $month_id ] : gmdate( 'F', $timestamp );

	return sprintf( '%s, %s %s %s', $day_name, gmdate( 'j', $timestamp ), $mon_name, gmdate( 'Y', $timestamp ) );
}

/**
 * Hitung estimasi waktu baca artikel tunggal.
 */
function sk_news_reading_time( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( strip_shortcodes( (string) $content ) ) );
	$minutes = max( 1, (int) ceil( $words / 220 ) );
	return sprintf( '%d menit baca', $minutes );
}

/**
 * Ambil kategori utama sebuah artikel.
 */
function sk_news_get_primary_category( $post_id = null ) {
	$post_id    = $post_id ? (int) $post_id : get_the_ID();
	$categories = get_the_category( $post_id );
	if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
		return $categories[0];
	}
	return null;
}

/**
 * Render gambar artikel dengan fallback elegan apabila thumbnail belum dipasang.
 */
function sk_news_post_thumbnail( $size = 'sk-archive-thumb', $args = array() ) {
	$post_id = get_the_ID();
	$defaults = array(
		'class' => 'sk-card-img',
		'eager' => false,
	);
	$args = wp_parse_args( $args, $defaults );

	if ( has_post_thumbnail( $post_id ) ) {
		$attr = array(
			'class'    => $args['class'],
			'decoding' => 'async',
		);
		if ( $args['eager'] ) {
			$attr['fetchpriority'] = 'high';
			$attr['loading']       = 'eager';
			$attr['data-no-lazy']  = '1';
		} else {
			$attr['loading'] = 'lazy';
		}
		the_post_thumbnail( $size, $attr );
	} else {
		echo '<div class="sk-thumb-fallback" aria-hidden="true">';
		echo '<span class="sk-thumb-fallback-brand">SAMUDERAKEPRI</span>';
		echo '</div>';
	}
}

/**
 * Deteksi halaman korporasi / legalitas agar form komentar tidak tampil di page.php.
 */
function sk_news_is_corporate_page( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$slug    = get_post_field( 'post_name', $post_id );

	$corporate_slugs = array(
		'redaksi',
		'tentang-kami',
		'about-company',
		'struktur-organisasi-profil-redaksi',
		'ad-art-pt-media-samudera-kepri',
		'e-verify-pt-media-samudera-kepri',
		'independensi-editorial-transparansi-pendanaan',
		'kode-etik',
		'kode-etik-redaksi-dan-perusahaan',
		'pedoman-pemberitaan-media-siber',
		'pedoman-pemberitaan-ramah-anak',
		'pedoman-penggunaan-konten-ai',
		'standar-perlindungan-profesi-wartawan',
		'standar-verifikasi-metodologi',
		'kebijakan-koreksi-hak-jawab',
		'pemeriksaan-fakta-dan-hak-jawab',
		'peraturan-jenjang-karir-kewartawanan',
		'disclaimer',
		'privacy-policy',
		'terms-conditions',
		'kontak',
		'contact-the-ombudsman',
		'pembayaran',
		'download_app',
		'media-kit-kartu-tarif-rate-card-samudera-kepri',
		'stop-press',
		'help-pusat-bantuan',
	);

	return in_array( $slug, $corporate_slugs, true );
}

/**
 * Panjang kutipan berita yang proporsional.
 */
function sk_news_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'sk_news_excerpt_length' );

function sk_news_excerpt_more( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'sk_news_excerpt_more' );
