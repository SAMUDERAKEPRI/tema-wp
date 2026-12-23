<?php

/**
 * Formulir Pembayaran & Donasi SamuderaKepri
 */
// 1. Cegah cache di halaman yang memakai shortcode [samudera_pembayaran] agar nonce selalu segar
add_action( 'template_redirect', function() {
	global $post;
	if ( is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'samudera_pembayaran' ) ) {
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
	}
} );

// 2. Handler pengiriman form & lampiran bukti bayar ke admin@samuderakepri.co.id
function sk_handle_payment_confirmation() {
	$redirect_base = ! empty( $_POST['redirect_url'] )
		? wp_validate_redirect( wp_unslash( $_POST['redirect_url'] ), home_url( '/pembayaran/' ) )
		: home_url( '/pembayaran/' );

	if ( ! isset( $_POST['sk_pay_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sk_pay_nonce'] ) ), 'sk_pay_action' ) ) {
		wp_safe_redirect( add_query_arg( 'sk_pay_status', 'err_sec', $redirect_base ) );
		exit;
	}

	// Honeypot anti-spam
	if ( ! empty( $_POST['sk_hp_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'sk_pay_status', 'ok', $redirect_base ) );
		exit;
	}

	$payer_name    = isset( $_POST['payer_name'] ) ? sanitize_text_field( wp_unslash( $_POST['payer_name'] ) ) : '-';
	$payer_contact = isset( $_POST['payer_contact'] ) ? sanitize_text_field( wp_unslash( $_POST['payer_contact'] ) ) : '-';
	$service_type  = isset( $_POST['service_type'] ) ? sanitize_text_field( wp_unslash( $_POST['service_type'] ) ) : 'Lainnya';
	$method_label  = isset( $_POST['payment_method_label'] ) ? sanitize_text_field( wp_unslash( $_POST['payment_method_label'] ) ) : '-';
	$amount_raw    = isset( $_POST['payer_amount'] ) ? absint( $_POST['payer_amount'] ) : 0;
	$notes         = isset( $_POST['payer_notes'] ) ? sanitize_text_field( wp_unslash( $_POST['payer_notes'] ) ) : '-';
	$amount_fmt    = 'Rp ' . number_format( $amount_raw, 0, ',', '.' );

	// Validasi file bukti pembayaran (maks 5 MB)
	if ( empty( $_FILES['proof_file']['name'] ) || UPLOAD_ERR_OK !== (int) $_FILES['proof_file']['error'] ) {
		wp_safe_redirect( add_query_arg( 'sk_pay_status', 'err_file', $redirect_base ) );
		exit;
	}

	$file_size = (int) $_FILES['proof_file']['size'];
	if ( $file_size <= 0 || $file_size > 5 * 1024 * 1024 ) {
		wp_safe_redirect( add_query_arg( 'sk_pay_status', 'err_file', $redirect_base ) );
		exit;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';

	$uploaded = wp_handle_upload(
		$_FILES['proof_file'],
		array(
			'test_form' => false,
			'mimes'     => array(
				'jpg|jpeg|jpe' => 'image/jpeg',
				'png'          => 'image/png',
				'webp'         => 'image/webp',
			),
		)
	);

	if ( isset( $uploaded['error'] ) || empty( $uploaded['file'] ) || false === @getimagesize( $uploaded['file'] ) ) {
		if ( ! empty( $uploaded['file'] ) && file_exists( $uploaded['file'] ) ) {
			wp_delete_file( $uploaded['file'] );
		}
		wp_safe_redirect( add_query_arg( 'sk_pay_status', 'err_file', $redirect_base ) );
		exit;
	}

	$to      = 'admin@samuderakepri.co.id';
	$subject = sprintf( '[Konfirmasi Pembayaran] %s - %s (%s)', $amount_fmt, $service_type, $payer_name );

	$body  = "Konfirmasi Pembayaran Baru - SamuderaKepri\n";
	$body .= "==================================================\n";
	$body .= "Waktu Kirim    : " . wp_date( 'd M Y, H:i:s' ) . " WIB\n";
	$body .= "Nama / Instansi: {$payer_name}\n";
	$body .= "Kontak (WA/HP) : {$payer_contact}\n";
	$body .= "Jenis Layanan  : {$service_type}\n";
	$body .= "Metode Bayar   : {$method_label}\n";
	$body .= "Nominal        : {$amount_fmt}\n";
	$body .= "Catatan        : {$notes}\n";
	$body .= "==================================================\n";
	$body .= "Bukti pembayaran terlampir pada email ini.\n";

	$headers     = array( 'Content-Type: text/plain; charset=UTF-8' );
	$attachments = array( $uploaded['file'] );
	$mail_sent   = wp_mail( $to, $subject, $body, $headers, $attachments );

	if ( file_exists( $uploaded['file'] ) ) {
		wp_delete_file( $uploaded['file'] );
	}

	wp_safe_redirect( add_query_arg( 'sk_pay_status', $mail_sent ? 'ok' : 'err_mail', $redirect_base ) );
	exit;
}
add_action( 'admin_post_sk_submit_payment', 'sk_handle_payment_confirmation' );
add_action( 'admin_post_nopriv_sk_submit_payment', 'sk_handle_payment_confirmation' );

// 3. Shortcode [samudera_pembayaran]
add_shortcode( 'samudera_pembayaran', function() {
	$status = isset( $_GET['sk_pay_status'] ) ? sanitize_key( $_GET['sk_pay_status'] ) : '';
	$notice = '';

	if ( 'ok' === $status ) {
		$notice = '<div class="sk-pay-alert sk-pay-alert--success"><strong>Konfirmasi Terkirim!</strong> Bukti pembayaran Anda telah diteruskan ke email Redaksi (<code>admin@samuderakepri.co.id</code>). Tim kami akan segera memverifikasi transaksi Anda.</div>';
	} elseif ( 'err_file' === $status ) {
		$notice = '<div class="sk-pay-alert sk-pay-alert--error"><strong>Upload Gagal:</strong> Pastikan file bukti pembayaran berformat JPG, JPEG, PNG, atau WEBP dengan ukuran maksimal 5 MB.</div>';
	} elseif ( 'err_sec' === $status ) {
		$notice = '<div class="sk-pay-alert sk-pay-alert--error"><strong>Sesi Kedaluwarsa:</strong> Silakan muat ulang halaman dan coba kirim kembali.</div>';
	} elseif ( 'err_mail' === $status ) {
		$notice = '<div class="sk-pay-alert sk-pay-alert--error"><strong>Gagal Mengirim Email:</strong> Terjadi kendala pada server email. Silakan kirim bukti pembayaran langsung via WhatsApp Redaksi di bawah ini.</div>';
	}

	ob_start();
	?>
	<style>
	.sk-pay-wrap{max-width:720px;margin:24px auto 40px;font-family:inherit}
	.sk-pay-card{background:#fff;color:#1e293b;border:1px solid #e2e8f0;border-radius:14px;box-shadow:0 10px 30px rgba(15,23,42,.08);overflow:hidden}
	.sk-pay-header{background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 100%);color:#fff;padding:26px 22px;text-align:center}
	.sk-pay-badge{display:inline-block;background:rgba(255,204,0,.18);color:#fde047;border:1px solid rgba(253,224,71,.4);font-size:12px;font-weight:700;letter-spacing:.4px;padding:4px 12px;border-radius:999px;margin-bottom:10px}
	.sk-pay-header h2{margin:0 0 8px;font-size:22px;line-height:1.3;color:#fff}
	.sk-pay-header p{margin:0;font-size:14px;line-height:1.6;color:#cbd5e1}
	.sk-pay-body{padding:24px 22px}
	.sk-pay-alert{padding:14px 16px;border-radius:10px;margin-bottom:20px;font-size:14px;line-height:1.5}
	.sk-pay-alert--success{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0}
	.sk-pay-alert--error{background:#fef2f2;color:#991b1b;border:1px solid #fecaca}
	.sk-pay-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
	.sk-pay-field{margin-bottom:18px}
	.sk-pay-field label{display:block;font-weight:700;font-size:13.5px;margin-bottom:6px;color:#334155}
	.sk-pay-field input[type="text"],.sk-pay-field input[type="number"],.sk-pay-field select{width:100%;padding:11px 13px;font-size:14.5px;background:#f8fafc;color:#0f172a;border:1px solid #cbd5e1;border-radius:8px;box-sizing:border-box}
	.sk-pay-field input:focus,.sk-pay-field select:focus{outline:none;border-color:#1d4ed8;box-shadow:0 0 0 3px rgba(29,78,216,.15);background:#fff}
	.sk-pay-presets{display:flex;flex-wrap:wrap;gap:8px;margin-top:8px}
	.sk-pay-preset-btn{background:#f1f5f9;color:#334155;border:1px solid #cbd5e1;border-radius:6px;padding:6px 11px;font-size:12.5px;font-weight:600;cursor:pointer}
	.sk-pay-preset-btn:hover,.sk-pay-preset-btn.is-active{background:#1e3a8a;color:#fff;border-color:#1e3a8a}
	.sk-pay-hint{display:block;margin-top:5px;font-size:12px;color:#64748b}
	.sk-pay-btn-primary{width:100%;padding:14px 20px;background:#dc2626;color:#fff;border:none;border-radius:8px;font-size:15.5px;font-weight:700;cursor:pointer}
	.sk-pay-btn-primary:hover{background:#b91c1c}
	.sk-pay-result{display:none;margin-top:26px;padding-top:22px;border-top:2px dashed #cbd5e1}
	.sk-pay-summary-box{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:16px;margin-bottom:18px}
	.sk-pay-summary-row{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:5px 0;font-size:14px;flex-wrap:wrap}
	.sk-pay-amount-big{font-size:20px;font-weight:800;color:#0f766e}
	.sk-pay-method-box{background:#f1f5f9;border:1px solid #cbd5e1;border-radius:10px;padding:20px 16px;text-align:center;margin-bottom:18px}
	.sk-pay-acc-num{font-size:24px;font-weight:800;letter-spacing:.5px;color:#0f172a;margin:8px 0}
	.sk-pay-copy-btn{display:inline-flex;align-items:center;gap:6px;background:#fff;color:#0f172a;border:1px solid #94a3b8;border-radius:6px;padding:6px 14px;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;margin-top:6px}
	.sk-pay-copy-btn:hover{background:#e2e8f0}
	.sk-pay-qris-img{max-width:300px;width:100%;height:auto;border-radius:10px;border:1px solid #cbd5e1;background:#fff;padding:8px;margin:10px auto;display:block}
	.sk-pay-wa-box{background:#ecfdf5;border:1px solid #6ee7b7;border-radius:8px;padding:13px 16px;text-align:center;font-size:13.5px;color:#065f46;margin-bottom:18px}
	.sk-pay-wa-box a{color:#047857;font-weight:700;text-decoration:underline}
	.sk-pay-upload-box{background:#f8fafc;border:1px solid #cbd5e1;border-radius:10px;padding:18px}
	.sk-pay-btn-confirm{width:100%;padding:13px 20px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-size:15px;font-weight:700;cursor:pointer;margin-top:10px}
	.sk-pay-btn-confirm:hover{background:#172554}
	.sk-pay-hp{display:none!important}
	html.sk-dark .sk-pay-card{background:#1e293b;color:#e2e8f0;border-color:#334155}
	html.sk-dark .sk-pay-field label{color:#cbd5e1}
	html.sk-dark .sk-pay-field input[type="text"],html.sk-dark .sk-pay-field input[type="number"],html.sk-dark .sk-pay-field select{background:#0f172a;color:#f8fafc;border-color:#475569}
	html.sk-dark .sk-pay-preset-btn{background:#0f172a;color:#cbd5e1;border-color:#475569}
	html.sk-dark .sk-pay-summary-box,html.sk-dark .sk-pay-method-box,html.sk-dark .sk-pay-upload-box{background:#0f172a;border-color:#334155}
	html.sk-dark .sk-pay-acc-num{color:#facc15}
	html.sk-dark .sk-pay-amount-big{color:#2dd4bf}
	html.sk-dark .sk-pay-copy-btn{background:#334155;color:#f8fafc;border-color:#475569}
	@media(max-width:600px){.sk-pay-grid{grid-template-columns:1fr;gap:0}.sk-pay-body{padding:20px 16px}.sk-pay-acc-num{font-size:20px}}
	</style>

	<div class="sk-pay-wrap">
		<div class="sk-pay-card">
			<div class="sk-pay-header">
				<span class="sk-pay-badge">TRANSAKSI RESMI • PT MEDIA SAMUDERA KEPRI</span>
				<h2>Pembayaran Layanan &amp; Donasi</h2>
				<p>Satu pintu transaksi aman untuk aktivasi berita berbayar, rubrik eksklusif, advertorial, donasi jurnalisme warga, dan layanan jasa lainnya.</p>
			</div>

			<div class="sk-pay-body">
				<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

				<form id="skPaymentStep1" onsubmit="skProcessPayment(event)">
					<div class="sk-pay-grid">
						<div class="sk-pay-field">
							<label for="skPayerName">Nama Lengkap / Instansi *</label>
							<input type="text" id="skPayerName" required placeholder="Contoh: Budi Santoso">
						</div>
						<div class="sk-pay-field">
							<label for="skPayerContact">No. WhatsApp / Email Aktif *</label>
							<input type="text" id="skPayerContact" required placeholder="Contoh: 0812xxxxxxxx">
						</div>
					</div>

					<div class="sk-pay-grid">
						<div class="sk-pay-field">
							<label for="skServiceType">Jenis Transaksi *</label>
							<select id="skServiceType" required>
								<option value="Berita Berbayar / Rubrik Eksklusif">Berita Berbayar / Rubrik Eksklusif</option>
								<option value="Donasi Jurnalisme Warga">Donasi Jurnalisme Warga</option>
								<option value="Pemasangan Advertorial / Iklan">Pemasangan Advertorial / Iklan</option>
								<option value="Transaksi Jasa Lainnya">Transaksi Jasa Lainnya</option>
							</select>
						</div>

						<div class="sk-pay-field">
							<label for="skPaymentMethod">Metode Pembayaran *</label>
							<select id="skPaymentMethod" required>
								<option value="qris">QRIS (Semua E-Wallet &amp; Bank)</option>
								<option value="seabank">SeaBank (901385081029 - Ronny Paslan)</option>
								<option value="bni">BNI (0348235552 - Ronny Paslan)</option>
								<option value="bri">BRI (017401069510506 - Ronny Paslan)</option>
								<option value="maybank">Maybank (8197903939 - Ronny Paslan)</option>
								<option value="allobank">AlloBank / E-Wallet (081292919396 - Ronny Paslan)</option>
							</select>
						</div>
					</div>

					<div class="sk-pay-field">
						<label for="skPayerAmount">Jumlah Pembayaran (IDR) *</label>
						<input type="number" id="skPayerAmount" min="1000" required placeholder="Contoh: 50000">
						<div class="sk-pay-presets">
							<button type="button" class="sk-pay-preset-btn" onclick="skSetAmount(25000, this)">Rp 25.000</button>
							<button type="button" class="sk-pay-preset-btn" onclick="skSetAmount(50000, this)">Rp 50.000</button>
							<button type="button" class="sk-pay-preset-btn" onclick="skSetAmount(100000, this)">Rp 100.000</button>
							<button type="button" class="sk-pay-preset-btn" onclick="skSetAmount(250000, this)">Rp 250.000</button>
							<button type="button" class="sk-pay-preset-btn" onclick="skSetAmount(500000, this)">Rp 500.000</button>
						</div>
						<small class="sk-pay-hint">Masukkan nominal angka saja tanpa titik atau koma (minimal Rp 1.000).</small>
					</div>

					<div class="sk-pay-field">
						<label for="skPayerNotes">Keterangan / Notes (Maks. 100 Karakter)</label>
						<input type="text" id="skPayerNotes" maxlength="100" placeholder="Misal: Akses artikel investigasi / Donasi operasional">
					</div>

					<button type="submit" class="sk-pay-btn-primary">Lanjutkan &amp; Tampilkan Instruksi Pembayaran</button>
				</form>

				<div id="skPaymentResult" class="sk-pay-result">
					<div class="sk-pay-summary-box">
						<div class="sk-pay-summary-row">
							<span>Total Tagihan</span>
							<span>
								<span id="skDisplayAmount" class="sk-pay-amount-big"></span>
								<button type="button" class="sk-pay-copy-btn" onclick="skCopyText(document.getElementById('skHiddenAmount').value, this)">Salin Nominal</button>
							</span>
						</div>
						<div class="sk-pay-summary-row">
							<span>Pengirim</span>
							<strong id="skDisplaySender">-</strong>
						</div>
						<div class="sk-pay-summary-row">
							<span>Layanan</span>
							<strong id="skDisplayService">-</strong>
						</div>
						<div class="sk-pay-summary-row">
							<span>Catatan</span>
							<em id="skDisplayNotes">-</em>
						</div>
					</div>

					<div id="skMethodDetails" class="sk-pay-method-box"></div>

					<div class="sk-pay-wa-box">
						Butuh verifikasi cepat? Konfirmasi langsung via WhatsApp Redaksi:
						<a id="skWaLink" href="https://wa.me/6281276520021" target="_blank" rel="noopener noreferrer">0812-7652-0021</a>
					</div>

					<form class="sk-pay-upload-box" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" enctype="multipart/form-data">
						<input type="hidden" name="action" value="sk_submit_payment">
						<input type="hidden" name="redirect_url" value="<?php echo esc_url( get_permalink() ); ?>">
						<?php wp_nonce_field( 'sk_pay_action', 'sk_pay_nonce' ); ?>
						<input type="text" name="sk_hp_website" class="sk-pay-hp" tabindex="-1" autocomplete="off">

						<input type="hidden" name="payer_name" id="skHiddenName">
						<input type="hidden" name="payer_contact" id="skHiddenContact">
						<input type="hidden" name="service_type" id="skHiddenService">
						<input type="hidden" name="payment_method_label" id="skHiddenMethod">
						<input type="hidden" name="payer_amount" id="skHiddenAmount">
						<input type="hidden" name="payer_notes" id="skHiddenNotes">

						<div class="sk-pay-field" style="margin-bottom:10px;">
							<label for="skProofFile">Upload Bukti Pembayaran (*.jpg, *.jpeg, *.png, *.webp — Maks 5 MB) *</label>
							<input type="file" id="skProofFile" name="proof_file" accept="image/jpeg,image/png,image/webp" required>
						</div>

						<button type="submit" class="sk-pay-btn-confirm">Kirim Bukti &amp; Konfirmasi ke Redaksi</button>
					</form>
				</div>
			</div>
		</div>
	</div>

	<script>
	const SK_METHODS = {
		qris: { label: 'QRIS (MEDIA SAMUDERAKEPRI)', type: 'qris', img: 'https://www.samuderakepri.co.id/wp-content/uploads/2026/11/1022971.png' },
		seabank: { label: 'SeaBank', type: 'bank', display: '901385081029', raw: '901385081029' },
		bni:     { label: 'BNI', type: 'bank', display: '0348235552', raw: '0348235552' },
		bri:     { label: 'BRI', type: 'bank', display: '0174 0106 9510 506', raw: '017401069510506' },
		maybank: { label: 'Maybank', type: 'bank', display: '8197903939', raw: '8197903939' },
		allobank:{ label: 'AlloBank / E-Wallet', type: 'bank', display: '081292919396', raw: '081292919396' }
	};
	function skSetAmount(val, btn) {
		document.getElementById('skPayerAmount').value = val;
		document.querySelectorAll('.sk-pay-preset-btn').forEach(function(el){ el.classList.remove('is-active'); });
		if (btn) btn.classList.add('is-active');
	}
	function skCopyText(text, btn) {
		if (!navigator.clipboard) return;
		navigator.clipboard.writeText(text).then(function() {
			var orig = btn.innerText;
			btn.innerText = 'Tersalin!';
			setTimeout(function() { btn.innerText = orig; }, 1800);
		});
	}
	function skProcessPayment(e) {
		e.preventDefault();
		var name    = document.getElementById('skPayerName').value.trim();
		var contact = document.getElementById('skPayerContact').value.trim();
		var service = document.getElementById('skServiceType').value;
		var method  = document.getElementById('skPaymentMethod').value;
		var amount  = document.getElementById('skPayerAmount').value.trim();
		var notes   = document.getElementById('skPayerNotes').value.trim();
		if (!amount || Number(amount) < 1000) { alert('Silakan masukkan nominal pembayaran minimal Rp 1.000.'); return; }

		var formattedAmount = 'Rp ' + Number(amount).toLocaleString('id-ID');
		var info = SK_METHODS[method];

		document.getElementById('skDisplayAmount').innerText  = formattedAmount;
		document.getElementById('skDisplaySender').innerText  = name + ' (' + contact + ')';
		document.getElementById('skDisplayService').innerText = service;
		document.getElementById('skDisplayNotes').innerText   = notes ? notes : '- (Tanpa Catatan)';

		document.getElementById('skHiddenName').value    = name;
		document.getElementById('skHiddenContact').value = contact;
		document.getElementById('skHiddenService').value = service;
		document.getElementById('skHiddenMethod').value  = info.label;
		document.getElementById('skHiddenAmount').value  = amount;
		document.getElementById('skHiddenNotes').value   = notes ? notes : '-';

		var box = document.getElementById('skMethodDetails');
		if (info.type === 'qris') {
			box.innerHTML =
				'<p style="margin:0 0 8px;font-weight:700;">Scan QRIS Resmi Berikut:</p>' +
				'<img class="sk-pay-qris-img" src="' + info.img + '" alt="QRIS Media Samuderakepri">' +
				'<p style="font-size:13px;margin:8px 0 4px;"><strong>MEDIA SAMUDERAKEPRI</strong> • NMID: ID1026572506628</p>' +
				'<a class="sk-pay-copy-btn" href="' + info.img + '" download="QRIS-SamuderaKepri.png" target="_blank" rel="noopener">Unduh Gambar QRIS</a>';
		} else {
			box.innerHTML =
				'<p style="margin:0 0 4px;font-size:13.5px;opacity:.8;">Silakan transfer ke rekening <strong>' + info.label + '</strong>:</p>' +
				'<div class="sk-pay-acc-num">' + info.display + '</div>' +
				'<p style="margin:0 0 8px;font-size:14px;">a.n. <strong>Ronny Paslan</strong></p>' +
				'<button type="button" class="sk-pay-copy-btn" onclick="skCopyText(\'' + info.raw + '\', this)">Salin Nomor Rekening</button>';
		}

		var waText = 'Halo Redaksi SamuderaKepri, saya ingin konfirmasi pembayaran:%0A' +
			'- Nama: ' + encodeURIComponent(name) + '%0A' +
			'- Layanan: ' + encodeURIComponent(service) + '%0A' +
			'- Metode: ' + encodeURIComponent(info.label) + '%0A' +
			'- Nominal: ' + encodeURIComponent(formattedAmount) + '%0A' +
			'- Catatan: ' + encodeURIComponent(notes || '-');
		document.getElementById('skWaLink').href = 'https://wa.me/6281276520021?text=' + waText;

		var resBox = document.getElementById('skPaymentResult');
		resBox.style.display = 'block';
		resBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
	}
	</script>
	<?php
	return ob_get_clean();
} );
