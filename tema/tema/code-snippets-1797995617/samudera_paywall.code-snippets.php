<?php

/**
 * samudera_paywall
 */
// --- KODE PAYWALL SAMUDERA KEPRI (DIARAHKAN KE HALAMAN PEMBAYARAN) ---
function sk_paywall_page_shortcode( $atts, $content = null ) {
    $a = shortcode_atts( array(
        'harga' => '2000000', // Masukkan angka nominal tanpa titik (contoh: 2000000)
    ), $atts );

    $judul_berita = get_the_title();
    
    // Format keterangan otomatis yang nanti bisa dibawa/disalin pembaca
    $keterangan_catatan = "Pembayaran Akses Laporan: " . $judul_berita;
    
    // URL Halaman Pembayaran Utama
    $tautan_pembayaran = "https://www.samuderakepri.co.id/pembayaran/";

    $html = '<div style="background-color: #111827; color: white; padding: 25px; border-radius: 12px; border: 1px solid #374151; text-align: center; margin: 30px 0; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); font-family: sans-serif;">';
    $html .= '<span style="background-color: rgba(220, 38, 38, 0.2); color: #f87171; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; border: 1px solid rgba(239, 68, 68, 0.3);">🔒 KONTEN EKSKLUSIF BERBAYAR</span>';
    $html .= '<h3 style="color: white; margin-top: 15px; margin-bottom: 10px; font-weight: bold;">Buka Kunci Laporan Lengkap</h3>';
    $html .= '<p style="color: #9ca3af; font-size: 14px; margin-bottom: 15px;">Laporan investigasi dokumen negara dan data forensik ini dilindungi secara eksklusif. Dapatkan akses penuh sekarang.</p>';
    
    // Kotak info kecil untuk menampilkan judul artikel yang terkunci
    $html .= '<div style="background: #1f2937; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 13px; color: #e5e7eb; border: 1px dashed #4b5563;">';
    $html .= '<b>Artikel:</b> ' . esc_html($judul_berita) . '<br><b>Biaya Akses:</b> Rp ' . number_format((int)$a['harga'], 0, ',', '.');
    $html .= '</div>';

    $html .= '<a href="' . esc_url($tautan_pembayaran) . '" target="_blank" style="background-color: #ffcc00; color: #000; padding: 14px 24px; text-decoration: none; border-radius: 8px; font-weight: bold; display: block; transition: all 0.3s ease; font-size: 16px;">BUKA KUNCI LAPORAN SEKARANG</a>';
    $html .= '</div>';

    return $html;
}
add_shortcode( 'samudera_paywall', 'sk_paywall_page_shortcode' );
