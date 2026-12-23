<?php
/**
 * Footer Korporasi 6 Kolom PT Media Samudera Kepri
 *
 * @package SamuderaKepri_News
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sk_opts    = sk_news_get_options();
$social_map = sk_news_social_map();
$tv_url     = ! empty( $sk_opts['tv_banner_url'] ) ? $sk_opts['tv_banner_url'] : 'https://samuderakepri.net';
?>
</div><!-- /.sk-main-container -->

<footer class="sk-site-footer" role="contentinfo">
	<div class="sk-footer-inner">
		<!-- Kanal Sosial Resmi Bar -->
		<div class="footer-social-bar">
			<div class="footer-social-heading"><?php esc_html_e( 'IKUTI KANAL RESMI SAMUDERAKEPRI', 'samuderakepri-news' ); ?></div>
			<div class="footer-social-links">
				<?php foreach ( $social_map as $key => $label ) : ?>
					<?php if ( ! empty( $sk_opts[ $key ] ) ) : ?>
						<a href="<?php echo esc_url( $sk_opts[ $key ] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $label ); ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Brand & Misi Editorial -->
		<div class="footer-brand-mission">
			<div class="footer-brand-name">SAMUDERA<span>KEPRI</span></div>
			<p class="footer-mission-text">
				<?php esc_html_e( 'Menjadi pelopor media investigasi yang mencerminkan khazanah daerah serta mencerdaskan masyarakat dengan informasi akurat, berimbang, dan terpercaya.', 'samuderakepri-news' ); ?>
			</p>
			<div class="footer-office-address">
				<strong><?php esc_html_e( 'Redaksi &amp; Kantor Pusat:', 'samuderakepri-news' ); ?></strong>
				Jl. Sultan Machmud, Tanjungpinang, Kepulauan Riau 29122, Indonesia.
			</div>
		</div>

		<!-- 6 Kolom Korporasi -->
		<div class="footer-grid-responsive">
			<div class="footer-col">
				<h2 class="footer-col-title"><?php esc_html_e( 'Profil &amp; Korporasi', 'samuderakepri-news' ); ?></h2>
				<ul class="footer-link-list">
					<li><a href="<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>">Tentang Kami</a></li>
					<li><a href="<?php echo esc_url( home_url( '/about-company/' ) ); ?>">About Company</a></li>
					<li><a href="<?php echo esc_url( 'https://transparansi.samuderakepri.co.id/' ); ?>" target="_blank" rel="noopener noreferrer">Portal Transparansi</a></li>
					<li><a href="<?php echo esc_url( home_url( '/struktur-organisasi-profil-redaksi/' ) ); ?>">Struktur Organisasi</a></li>
					<li><a href="<?php echo esc_url( home_url( '/redaksi/' ) ); ?>">Susunan Redaksi</a></li>
					<li><a href="<?php echo esc_url( home_url( '/ad-art-pt-media-samudera-kepri/' ) ); ?>">AD/ART PT Media Samudera Kepri</a></li>
					<li><a href="<?php echo esc_url( home_url( '/e-verify-pt-media-samudera-kepri/' ) ); ?>">E-Verify Perusahaan</a></li>
				</ul>
			</div>

			<div class="footer-col">
				<h2 class="footer-col-title"><?php esc_html_e( 'Redaksi &amp; Etika', 'samuderakepri-news' ); ?></h2>
				<ul class="footer-link-list">
					<li><a href="<?php echo esc_url( home_url( '/independensi-editorial-transparansi-pendanaan/' ) ); ?>">Independensi Editorial</a></li>
					<li><a href="<?php echo esc_url( home_url( '/kode-etik/' ) ); ?>">Kode Etik Jurnalistik</a></li>
					<li><a href="<?php echo esc_url( home_url( '/kode-etik-redaksi-dan-perusahaan/' ) ); ?>">Kode Etik Perusahaan</a></li>
					<li><a href="<?php echo esc_url( home_url( '/pedoman-pemberitaan-media-siber/' ) ); ?>">Pedoman Media Siber</a></li>
					<li><a href="<?php echo esc_url( home_url( '/pedoman-pemberitaan-ramah-anak/' ) ); ?>">Pemberitaan Ramah Anak</a></li>
					<li><a href="<?php echo esc_url( home_url( '/pedoman-penggunaan-konten-ai/' ) ); ?>">Pedoman Konten AI</a></li>
					<li><a href="<?php echo esc_url( home_url( '/standar-verifikasi-metodologi/' ) ); ?>">Standar Verifikasi</a></li>
				</ul>
			</div>

			<div class="footer-col">
				<h2 class="footer-col-title"><?php esc_html_e( 'Jaringan Media', 'samuderakepri-news' ); ?></h2>
				<ul class="footer-link-list">
					<li><a href="<?php echo esc_url( $tv_url ); ?>" target="_blank" rel="noopener noreferrer">Samudera TV (samuderakepri.net)</a></li>
					<li><a href="<?php echo esc_url( 'https://transparansi.samuderakepri.co.id/' ); ?>" target="_blank" rel="noopener noreferrer">Transparansi Anggaran</a></li>
					<li><a href="<?php echo esc_url( 'https://sitemap.samuderakepri.co.id/' ); ?>" target="_blank" rel="noopener noreferrer">Indeks Sitemap</a></li>
					<li><a href="<?php echo esc_url( home_url( '/category/investigasi/' ) ); ?>">Desk Investigasi</a></li>
					<li><a href="<?php echo esc_url( home_url( '/category/investigasi/gelar-fakta/' ) ); ?>">Program Gelar Fakta</a></li>
					<li><a href="<?php echo esc_url( home_url( '/download_app/' ) ); ?>">Aplikasi Android Resmi</a></li>
				</ul>
			</div>

			<div class="footer-col">
				<h2 class="footer-col-title"><?php esc_html_e( 'Kanal Ekosistem', 'samuderakepri-news' ); ?></h2>
				<ul class="footer-link-list">
					<?php
					$footer_socials = array_slice( $social_map, 0, 6, true );
					foreach ( $footer_socials as $key => $label ) :
						if ( ! empty( $sk_opts[ $key ] ) ) :
							?>
							<li><a href="<?php echo esc_url( $sk_opts[ $key ] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $label ); ?></a></li>
							<?php
						endif;
					endforeach;
					?>
				</ul>
			</div>

			<div class="footer-col">
				<h2 class="footer-col-title"><?php esc_html_e( 'Layanan Pembaca', 'samuderakepri-news' ); ?></h2>
				<ul class="footer-link-list">
					<li><a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">Hubungi Redaksi</a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact-the-ombudsman/' ) ); ?>">Hubungi Ombudsman</a></li>
					<li><a href="<?php echo esc_url( home_url( '/media-kit-kartu-tarif-rate-card-samudera-kepri/' ) ); ?>">Media Kit &amp; Rate Card</a></li>
					<li><a href="<?php echo esc_url( home_url( '/pembayaran/' ) ); ?>">Pembayaran &amp; Akses Laporan</a></li>
					<li><a href="<?php echo esc_url( home_url( '/citizen-jurnalism/' ) ); ?>">Citizen Journalism</a></li>
					<li><a href="<?php echo esc_url( home_url( '/help-pusat-bantuan/' ) ); ?>">Pusat Bantuan</a></li>
					<li><a href="<?php echo esc_url( home_url( '/stop-press/' ) ); ?>">Stop Press</a></li>
				</ul>
			</div>

			<div class="footer-col">
				<h2 class="footer-col-title"><?php esc_html_e( 'Hukum &amp; Disclaimer', 'samuderakepri-news' ); ?></h2>
				<ul class="footer-link-list">
					<li><a href="<?php echo esc_url( home_url( '/kebijakan-koreksi-hak-jawab/' ) ); ?>">Kebijakan Koreksi &amp; Hak Jawab</a></li>
					<li><a href="<?php echo esc_url( home_url( '/pemeriksaan-fakta-dan-hak-jawab/' ) ); ?>">Pemeriksaan Fakta</a></li>
					<li><a href="<?php echo esc_url( home_url( '/standar-perlindungan-profesi-wartawan/' ) ); ?>">Perlindungan Wartawan</a></li>
					<li><a href="<?php echo esc_url( home_url( '/disclaimer/' ) ); ?>">Disclaimer (Sanggahan)</a></li>
					<li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a></li>
					<li><a href="<?php echo esc_url( home_url( '/terms-conditions/' ) ); ?>">Terms &amp; Conditions</a></li>
				</ul>
			</div>
		</div>

		<!-- Baris Tautan Bawah & Copyright -->
		<div class="footer-bottom-links">
			<a href="<?php echo esc_url( home_url( '/redaksi/' ) ); ?>">REDAKSI</a>
			<span aria-hidden="true">|</span>
			<a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">KONTAK</a>
			<span aria-hidden="true">|</span>
			<a href="<?php echo esc_url( 'https://transparansi.samuderakepri.co.id/' ); ?>" target="_blank" rel="noopener noreferrer">TRANSPARANSI</a>
			<span aria-hidden="true">|</span>
			<a href="<?php echo esc_url( home_url( '/disclaimer/' ) ); ?>">DISCLAIMER</a>
			<span aria-hidden="true">|</span>
			<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">PRIVACY POLICY</a>
			<span aria-hidden="true">|</span>
			<a href="<?php echo esc_url( home_url( '/pedoman-pemberitaan-media-siber/' ) ); ?>">PEDOMAN MEDIA SIBER</a>
		</div>

		<div class="footer-copyright">
			<?php echo wp_kses_post( $sk_opts['footer_copyright'] ); ?>
		</div>
	</div>
</footer>

<button id="sk-btt-btn" class="sk-btt-button" type="button" aria-label="<?php esc_attr_e( 'Kembali ke atas', 'samuderakepri-news' ); ?>" title="<?php esc_attr_e( 'Kembali ke atas', 'samuderakepri-news' ); ?>">
	<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
		<polyline points="18 15 12 9 6 15"></polyline>
	</svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
