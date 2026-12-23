<?php
/**
 * Plugin Name: SK Share Buttons
 * Plugin URI: https://samuderakepri.co.id
 * Description: Tombol bagikan ke Facebook, Twitter, Tumblr, LinkedIn, WhatsApp, Telegram. Judul, link, dan tag otomatis terisi. SEO-friendly & accessible.
 * Version: 1.1.0
 * Author: Samudera Kepri Dev
 * License: GPL2
 */

if (!defined('ABSPATH')) exit;

class SK_Share_Buttons {

    public function __construct() {
        add_filter('the_content', array($this, 'add_share_buttons'));
        add_action('wp_head', array($this, 'add_styles'), 100);
    }

    public function add_share_buttons($content) {
        if (!is_single() || is_admin()) return $content;

        $title = get_the_title();
        $url = get_permalink();
        $tags_array = get_the_tags();
        $hashtags = '';

        if ($tags_array && !is_wp_error($tags_array)) {
            $tag_names = array();
            foreach ($tags_array as $tag) {
                $clean = preg_replace('/\s+/', '', $tag->name);
                $tag_names[] = $clean;
            }
            $hashtags = implode(',', $tag_names);
        }

        $enc_title = rawurlencode($title);
        $enc_url = rawurlencode($url);
        $enc_tags = rawurlencode($hashtags);
        $enc_desc = rawurlencode(wp_strip_all_tags(wp_trim_words(get_the_content(), 30)));

        $fb_url = "https://www.facebook.com/sharer/sharer.php?u={$enc_url}";
        $tw_url = "https://twitter.com/intent/tweet?text={$enc_title}&url={$enc_url}&hashtags={$enc_tags}";
        $tumblr_url = "https://www.tumblr.com/widgets/share/tool?posttype=link&canonicalUrl={$enc_url}&title={$enc_title}&caption={$enc_desc}&tags={$enc_tags}";
        $linkedin_url = "https://www.linkedin.com/sharing/share-offsite/?url={$enc_url}";
        $wa_url = "https://api.whatsapp.com/send?text={$enc_title}%20{$enc_url}";
        $tg_url = "https://t.me/share/url?url={$enc_url}&text={$enc_title}";

        $buttons = '<div class="sk-share-wrap" role="region" aria-label="Bagikan berita">';
        $buttons .= '<div class="sk-share-label">📤 Bagikan Berita Ini:</div>';
        $buttons .= '<div class="sk-share-buttons">';

        $buttons .= '<a href="' . $fb_url . '" target="_blank" rel="noopener noreferrer nofollow" class="sk-share-btn sk-share-fb" aria-label="Bagikan ke Facebook"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg><span>Facebook</span></a>';

        $buttons .= '<a href="' . $tw_url . '" target="_blank" rel="noopener noreferrer nofollow" class="sk-share-btn sk-share-tw" aria-label="Bagikan ke Twitter"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg><span>Twitter</span></a>';

        $buttons .= '<a href="' . $tumblr_url . '" target="_blank" rel="noopener noreferrer nofollow" class="sk-share-btn sk-share-tm" aria-label="Bagikan ke Tumblr"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M14.563 24c-5.093 0-7.219-3.672-7.219-6.375V9.354H5V6.063C8.531 5.531 9.708 3.375 9.844.5h2.875v4.875h3.875v3.979h-3.875v7.594c0 1.312.625 2.094 2.125 2.094h1.875V24z"/></svg><span>Tumblr</span></a>';

        $buttons .= '<a href="' . $linkedin_url . '" target="_blank" rel="noopener noreferrer nofollow" class="sk-share-btn sk-share-li" aria-label="Bagikan ke LinkedIn"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg><span>LinkedIn</span></a>';

        $buttons .= '<a href="' . $wa_url . '" target="_blank" rel="noopener noreferrer nofollow" class="sk-share-btn sk-share-wa" aria-label="Bagikan ke WhatsApp"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg><span>WhatsApp</span></a>';

        $buttons .= '<a href="' . $tg_url . '" target="_blank" rel="noopener noreferrer nofollow" class="sk-share-btn sk-share-tg" aria-label="Bagikan ke Telegram"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.679-1.8-1.187-.782-.418-1.214.26-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.329-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.218.325-.441.893-.668 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg><span>Telegram</span></a>';

        $buttons .= '<button type="button" class="sk-share-btn sk-share-copy" aria-label="Salin link berita" data-url="' . esc_attr($url) . '"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/></svg><span>Salin Link</span></button>';

        $buttons .= '</div></div>';

        return $buttons . $content . $buttons;
    }

    public function add_styles() {
        if (!is_single()) return;
        echo '<style id="sk-share-css">
.sk-share-wrap{margin:20px 0;padding:15px 0;border-top:1px solid #e0e0e0;border-bottom:1px solid #e0e0e0}
.sk-share-label{font-size:14px;font-weight:700;color:#333;margin-bottom:10px}
.sk-share-buttons{display:flex;flex-wrap:wrap;gap:8px}
.sk-share-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:6px;font-size:13px;font-weight:700;color:#fff !important;text-decoration:none !important;transition:opacity .2s,transform .2s;line-height:1;border:none;cursor:pointer;font-family:inherit}
.sk-share-btn:hover{opacity:.9;transform:translateY(-1px);color:#fff !important}
.sk-share-btn:focus{outline:2px solid #333;outline-offset:2px}
.sk-share-btn svg{flex-shrink:0}
.sk-share-fb{background:#0d5fc5}
.sk-share-tw{background:#000}
.sk-share-tm{background:#001935}
.sk-share-li{background:#084d96}
.sk-share-wa{background:#0e7a3e}
.sk-share-tg{background:#006699}
.sk-share-copy{background:#444}
.sk-share-copy.copied{background:#1a8a3e}
@media(max-width:768px){.sk-share-btn span{display:none}.sk-share-btn{padding:10px 12px}.sk-share-btn svg{width:20px;height:20px}}
</style>' . "\n";
        echo '<script>
document.addEventListener("DOMContentLoaded",function(){
document.querySelectorAll(".sk-share-copy").forEach(function(btn){
btn.addEventListener("click",function(){
var url=btn.getAttribute("data-url");
var orig=btn.innerHTML;
function showCopied(){btn.innerHTML="✅ Tersalin";btn.classList.add("copied");setTimeout(function(){btn.innerHTML=orig;btn.classList.remove("copied")},2000)}
if(navigator.clipboard){navigator.clipboard.writeText(url).then(showCopied).catch(function(){fallbackCopy(url,showCopied)})}
else{fallbackCopy(url,showCopied)}
function fallbackCopy(url,cb){var ta=document.createElement("textarea");ta.value=url;ta.style.position="fixed";ta.style.opacity="0";document.body.appendChild(ta);ta.select();try{document.execCommand("copy");cb()}catch(e){}document.body.removeChild(ta)}
});
});
});
</script>' . "\n";
    }
}

new SK_Share_Buttons();
