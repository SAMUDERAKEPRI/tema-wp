<?php
/**
 * Pengaturan Tema WordPress (Appearance -> SamuderaKepri News)
 * Menggunakan WordPress Settings API dengan nonce & capability check.
 *
 * @package SamuderaKepri_News
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SK_NEWS_OPTION_KEY', 'sk_news_theme_options' );

/**
 * Nilai bawaan pengaturan tema.
 */
function sk_news_default_options() {
	return array(
		'tv_banner_url'       => 'https://samuderakepri.net',
		'spotlight_cats'      => 'investigasi, gelar-fakta',
		'show_mobile_sidebar' => 1,
		'footer_copyright'    => '© 2013–' . gmdate( 'Y' ) . ' PT Media Samudera Kepri (SamuderaKepri Media Network). Seluruh Hak Cipta Dilindungi. Dikelola berdasarkan Undang-Undang Nomor 40 Tahun 1999 tentang Pers dan Kode Etik Jurnalistik.',
		'social_twitter'      => 'https://x.com/samuderakepri',
		'social_facebook'     => 'https://www.facebook.com/samudera.kepri.2025',
		'social_instagram'    => 'https://www.instagram.com/samuderakepri',
		'social_tiktok'       => 'https://www.tiktok.com/@samuderakepri',
		'social_youtube'      => 'https://www.youtube.com/@samuderakepriTV',
		'social_linkedin'     => 'https://www.linkedin.com/company/samuderakepri',
		'social_telegram'     => 'https://t.me/samuderakepri',
		'social_whatsapp'     => 'https://whatsapp.com/channel/samuderakepri',
		'social_threads'      => 'https://www.threads.net/@samuderakepri',
		'social_googlenews'   => 'https://news.google.com/publications/samuderakepri',
		'social_rss'          => home_url( '/feed/' ),
	);
}

/**
 * Ambil opsi tema yang sudah digabung dengan default.
 */
function sk_news_get_options() {
	$saved = get_option( SK_NEWS_OPTION_KEY, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, sk_news_default_options() );
}

/**
 * Daftarkan menu di Appearance -> SamuderaKepri News.
 */
function sk_news_add_theme_page() {
	add_theme_page(
		esc_html__( 'SamuderaKepri News Settings', 'samuderakepri-news' ),
		esc_html__( 'SamuderaKepri News', 'samuderakepri-news' ),
		'manage_options',
		'samuderakepri-news-settings',
		'sk_news_render_settings_page'
	);
}
add_action( 'admin_menu', 'sk_news_add_theme_page' );

/**
 * Daftarkan Settings API fields.
 */
function sk_news_register_settings() {
	register_setting(
		'sk_news_options_group',
		SK_NEWS_OPTION_KEY,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'sk_news_sanitize_options',
			'default'           => sk_news_default_options(),
		)
	);

	add_settings_section(
		'sk_news_editorial_section',
		esc_html__( 'Konfigurasi Redaksi & Tata Letak', 'samuderakepri-news' ),
		function() {
			echo '<p>' . esc_html__( 'Atur tautan Samudera TV, kategori blok Spotlight Gelap, visibilitas sidebar di mobile, dan legalitas footer.', 'samuderakepri-news' ) . '</p>';
		},
		'samuderakepri-news-settings'
	);

	add_settings_field( 'tv_banner_url', esc_html__( 'Link Banner Samudera TV', 'samuderakepri-news' ), 'sk_news_field_tv_banner', 'samuderakepri-news-settings', 'sk_news_editorial_section' );
	add_settings_field( 'spotlight_cats', esc_html__( 'Slug / ID Kategori Spotlight Gelap', 'samuderakepri-news' ), 'sk_news_field_spotlight_cats', 'samuderakepri-news-settings', 'sk_news_editorial_section' );
	add_settings_field( 'show_mobile_sidebar', esc_html__( 'Tampilkan Sidebar di Mobile', 'samuderakepri-news' ), 'sk_news_field_mobile_sidebar', 'samuderakepri-news-settings', 'sk_news_editorial_section' );
	add_settings_field( 'footer_copyright', esc_html__( 'Teks Copyright & Legalitas Footer', 'samuderakepri-news' ), 'sk_news_field_footer_copyright', 'samuderakepri-news-settings', 'sk_news_editorial_section' );

	add_settings_section(
		'sk_news_social_section',
		esc_html__( '11 Kanal Media Sosial & Ekosistem Resmi', 'samuderakepri-news' ),
		function() {
			echo '<p>' . esc_html__( 'Masukkan URL lengkap untuk 11 kanal media sosial resmi SamuderaKepri yang tampil pada footer dan drawer navigasi.', 'samuderakepri-news' ) . '</p>';
		},
		'samuderakepri-news-settings'
	);

	$social_labels = sk_news_social_map();
	foreach ( $social_labels as $key => $label ) {
		add_settings_field(
			$key,
			esc_html( $label ),
			function() use ( $key ) {
				$opts = sk_news_get_options();
				$val  = isset( $opts[ $key ] ) ? $opts[ $key ] : '';
				printf(
					'<input type="url" class="regular-text code" name="%1$s[%2$s]" value="%3$s" placeholder="https://..." />',
					esc_attr( SK_NEWS_OPTION_KEY ),
					esc_attr( $key ),
					esc_attr( $val )
				);
			},
			'samuderakepri-news-settings',
			'sk_news_social_section'
		);
	}
}
add_action( 'admin_init', 'sk_news_register_settings' );

/**
 * Daftar 11 kanal sosial resmi.
 */
function sk_news_social_map() {
	return array(
		'social_twitter'    => 'X (Twitter)',
		'social_facebook'   => 'Facebook',
		'social_instagram'  => 'Instagram',
		'social_tiktok'     => 'TikTok',
		'social_youtube'    => 'YouTube',
		'social_linkedin'   => 'LinkedIn',
		'social_telegram'   => 'Telegram',
		'social_whatsapp'   => 'WhatsApp Channel',
		'social_threads'    => 'Threads',
		'social_googlenews' => 'Google News',
		'social_rss'        => 'RSS Feed',
	);
}

function sk_news_field_tv_banner() {
	$opts = sk_news_get_options();
	printf(
		'<input type="url" class="regular-text code" name="%1$s[tv_banner_url]" value="%2$s" placeholder="https://samuderakepri.net" />',
		esc_attr( SK_NEWS_OPTION_KEY ),
		esc_attr( $opts['tv_banner_url'] )
	);
}

function sk_news_field_spotlight_cats() {
	$opts = sk_news_get_options();
	printf(
		'<input type="text" class="regular-text" name="%1$s[spotlight_cats]" value="%2$s" placeholder="investigasi, gelar-fakta" />',
		esc_attr( SK_NEWS_OPTION_KEY ),
		esc_attr( $opts['spotlight_cats'] )
	);
	echo '<p class="description">' . esc_html__( 'Pisahkan slug atau ID kategori dengan koma. Default: investigasi, gelar-fakta', 'samuderakepri-news' ) . '</p>';
}

function sk_news_field_mobile_sidebar() {
	$opts = sk_news_get_options();
	printf(
		'<label><input type="checkbox" name="%1$s[show_mobile_sidebar]" value="1" %2$s /> %3$s</label>',
		esc_attr( SK_NEWS_OPTION_KEY ),
		checked( ! empty( $opts['show_mobile_sidebar'] ), true, false ),
		esc_html__( 'Tampilkan widget sidebar kanan di bawah konten pada layar mobile (< 992px)', 'samuderakepri-news' )
	);
}

function sk_news_field_footer_copyright() {
	$opts = sk_news_get_options();
	printf(
		'<textarea class="large-text" rows="3" name="%1$s[footer_copyright]">%2$s</textarea>',
		esc_attr( SK_NEWS_OPTION_KEY ),
		esc_textarea( $opts['footer_copyright'] )
	);
}

/**
 * Sanitasi seluruh input pengaturan tema.
 */
function sk_news_sanitize_options( $input ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return sk_news_get_options();
	}

	$defaults = sk_news_default_options();
	$clean    = array();

	$clean['tv_banner_url']       = ! empty( $input['tv_banner_url'] ) ? esc_url_raw( $input['tv_banner_url'] ) : $defaults['tv_banner_url'];
	$clean['spotlight_cats']      = isset( $input['spotlight_cats'] ) ? sanitize_text_field( $input['spotlight_cats'] ) : $defaults['spotlight_cats'];
	$clean['show_mobile_sidebar'] = ! empty( $input['show_mobile_sidebar'] ) ? 1 : 0;
	$clean['footer_copyright']    = isset( $input['footer_copyright'] ) ? wp_kses_post( $input['footer_copyright'] ) : $defaults['footer_copyright'];

	foreach ( array_keys( sk_news_social_map() ) as $social_key ) {
		$clean[ $social_key ] = ! empty( $input[ $social_key ] ) ? esc_url_raw( $input[ $social_key ] ) : '';
	}

	return $clean;
}

/**
 * Render halaman pengaturan di wp-admin.
 */
function sk_news_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'samuderakepri-news' ) );
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'Pengaturan Tema SamuderaKepri News', 'samuderakepri-news' ); ?></h1>
		<form method="post" action="options.php">
			<?php
			settings_fields( 'sk_news_options_group' );
			do_settings_sections( 'samuderakepri-news-settings' );
			submit_button( esc_html__( 'Simpan Pengaturan Tema', 'samuderakepri-news' ) );
			?>
		</form>
	</div>
	<?php
}
