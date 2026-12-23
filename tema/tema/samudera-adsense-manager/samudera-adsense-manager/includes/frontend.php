<?php
/**
 * Frontend — menampilkan iklan AdSense di posisi strategis
 */

if (!defined('ABSPATH')) exit;

function samudera_adsense_is_enabled() {
    return samudera_adsense_get('enabled', '1') === '1';
}

function samudera_adsense_resolve_client_id() {
    $raw = samudera_adsense_get('ad_client_id', '');
    if (empty($raw)) {
        $raw = samudera_adsense_get('publisher_id', 'ca-pub-9612998119666642');
    }
    if (function_exists('samudera_adsense_normalize_client_id')) {
        return samudera_adsense_normalize_client_id($raw);
    }
    $clean = trim((string) $raw);
    if ($clean === '' || $clean === 'pub-7288224777854175' || $clean === 'ca-pub-7288224777854175') {
        return 'ca-pub-9612998119666642';
    }
    if (strpos($clean, 'ca-pub-') === 0) {
        return $clean;
    }
    if (strpos($clean, 'pub-') === 0) {
        return 'ca-' . $clean;
    }
    return 'ca-pub-' . preg_replace('/[^0-9]/', '', $clean);
}

function samudera_adsense_inject_loader() {
    if (!samudera_adsense_is_enabled()) return;
    $lazy = samudera_adsense_get('lazy_load', '0');
    $client_id = samudera_adsense_resolve_client_id();

    if ($lazy === '1') {
        echo '<script>
        (function(){
            var samuderaAdLoaded = false;
            function loadAds() {
                if (samuderaAdLoaded) return;
                samuderaAdLoaded = true;
                var s = document.createElement("script");
                s.async = true;
                s.src = "https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . esc_js($client_id) . '";
                s.crossOrigin = "anonymous";
                document.head.appendChild(s);
            }
            if (window.addEventListener) {
                window.addEventListener("scroll", loadAds, { passive: true });
                window.addEventListener("mousemove", loadAds);
                window.addEventListener("touchstart", loadAds);
            }
            setTimeout(loadAds, 3000);
        })();
        </script>' . "\n";
    } else {
        echo '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . esc_attr($client_id) . '" crossorigin="anonymous"></script>' . "\n";
    }
}
add_action('wp_head', 'samudera_adsense_inject_loader', 1);

function samudera_adsense_render_ad($ad_key) {
    if (!samudera_adsense_is_enabled()) return '';
    $enabled = samudera_adsense_get($ad_key . '_enabled', '1');
    if ($enabled !== '1') return '';
    $slot = samudera_adsense_get($ad_key . '_slot', '');
    $custom = samudera_adsense_get($ad_key . '_custom', '');
    $ad_code = samudera_adsense_generate_ad_code($slot, $custom);
    if (empty($ad_code)) return '';
    $push = '';
    if (empty($custom)) {
        $push = samudera_adsense_push_script();
    }
    $html = '<div class="samudera-ad-unit" style="display:block;width:100%;max-width:100%;min-height:100px;margin:25px auto;text-align:center;overflow:hidden;clear:both;">'
          . '<div style="display:block;width:100%;min-height:100px;">'
          . $ad_code . $push
          . '</div></div>';
    return $html;
}

/* BERANDA — 3 IKLAN */

function samudera_adsense_is_home() {
    return (is_front_page() || is_home()) && !is_single() && !is_page() ||
           (is_page() && is_page_template('page-landing.php'));
}

function samudera_adsense_home_inject($content) {
    if (!samudera_adsense_is_home()) return $content;
    if (!samudera_adsense_is_enabled()) return $content;
    static $injected = false;
    if ($injected) return $content;
    $injected = true;
    $ad1 = samudera_adsense_render_ad('home_ad1');
    $ad2 = samudera_adsense_render_ad('home_ad2');
    $ad3 = samudera_adsense_render_ad('home_ad3');
    if (empty($ad1) && empty($ad2) && empty($ad3)) return $content;
    if (!empty($ad1)) {
        $content = samudera_adsense_inject_by_selector($content, $ad1, samudera_adsense_get('home_ad1_position', 'after_breaking'));
    }
    if (!empty($ad2)) {
        $content = samudera_adsense_inject_by_selector($content, $ad2, samudera_adsense_get('home_ad2_position', 'after_investigasi'));
    }
    if (!empty($ad3)) {
        $content = samudera_adsense_inject_by_selector($content, $ad3, samudera_adsense_get('home_ad3_position', 'before_pagination'));
    }
    return $content;
}
add_filter('the_content', 'samudera_adsense_home_inject', 999);

function samudera_adsense_inject_by_selector($content, $ad_html, $position) {
    $map = array(
        'after_breaking'    => 'sk-breaking-bar',
        'after_hero'        => 'sk-grid-2',
        'after_investigasi' => 'sk-investigasi-section',
        'before_pagination' => 'sk-pagination',
        'after_hukum'       => 'sk-section-header',
        'after_ekonomi'     => 'sk-section-header',
    );
    if ($position === 'before_pagination') {
        $pattern = '/(<div[^>]*class="[^"]*sk-pagination[^"]*")/i';
        if (preg_match($pattern, $content)) {
            return preg_replace($pattern, $ad_html . '$1', $content, 1);
        }
        return $content . $ad_html;
    }
    $class = isset($map[$position]) ? $map[$position] : '';
    if (empty($class)) return $content;
    $pattern = '/(<div[^>]*class="[^"]*' . preg_quote($class, '/') . '[^"]*"[^>]*>)(.*?)(<\/div>)/s';
    if (preg_match($pattern, $content, $matches, PREG_OFFSET_CAPTURE)) {
        $insert_pos = $matches[3][1] + strlen($matches[3][0]);
        return substr($content, 0, $insert_pos) . $ad_html . substr($content, $insert_pos);
    }
    return $content;
}

/* POSTINGAN — 3 IKLAN */

function samudera_adsense_single_inject($content) {
    if (!is_single() || !is_main_query()) return $content;
    if (!samudera_adsense_is_enabled()) return $content;
    if (get_post_type() !== 'post') return $content;
    $ad1 = samudera_adsense_render_ad('single_ad1');
    $ad2 = samudera_adsense_render_ad('single_ad2');
    $ad3 = samudera_adsense_render_ad('single_ad3');
    if (!empty($ad1)) {
        $pos1 = samudera_adsense_get('single_ad1_position', 'before_content');
        if ($pos1 !== 'after_title') {
            $content = $ad1 . $content;
        }
    }
    if (!empty($ad2)) {
        $pos2 = samudera_adsense_get('single_ad2_position', 'middle_content');
        $content = samudera_adsense_inject_middle_ad($content, $ad2, $pos2);
    }
    if (!empty($ad3)) {
        $content = $content . $ad3;
    }
    return $content;
}
add_filter('the_content', 'samudera_adsense_single_inject', 100);

function samudera_adsense_inject_middle_ad($content, $ad_html, $position) {
    if ($position === 'middle_content') {
        $paragraph_n = intval(samudera_adsense_get('middle_paragraph', '3'));
        return samudera_adsense_insert_after_paragraph($content, $ad_html, $paragraph_n);
    }
    if (preg_match('/after_paragraph_(\d+)/', $position, $m)) {
        return samudera_adsense_insert_after_paragraph($content, $ad_html, intval($m[1]));
    }
    return $content;
}

function samudera_adsense_insert_after_paragraph($content, $ad_html, $n) {
    $paragraphs = preg_split('/(<p[^>]*>.*?<\/p>)/i', $content, -1, PREG_SPLIT_DELIM_CAPTURE);
    if (count($paragraphs) < ($n * 2)) {
        $n = max(1, intval(count($paragraphs) / 4));
        $n = $n - ($n % 2);
        if ($n < 2) $n = 2;
    }
    $result = '';
    $p_count = 0;
    foreach ($paragraphs as $i => $chunk) {
        $result .= $chunk;
        if ($i % 2 === 1) {
            $p_count++;
            if ($p_count === $n) {
                $result .= $ad_html;
            }
        }
    }
    return $result;
}

function samudera_adsense_after_title() {
    if (!is_single() || !samudera_adsense_is_enabled()) return;
    if (samudera_adsense_get('single_ad1_position', 'before_content') !== 'after_title') return;
    echo samudera_adsense_render_ad('single_ad1');
}
add_action('samudera_after_title', 'samudera_adsense_after_title');

function samudera_adsense_before_comment() {
    if (!is_single() || !samudera_adsense_is_enabled()) return;
    if (samudera_adsense_get('single_ad3_position', 'after_content') === 'before_comment') {
        echo samudera_adsense_render_ad('single_ad3');
    }
}
add_action('samudera_before_comment_form', 'samudera_adsense_before_comment');

function samudera_adsense_after_comment() {
    if (!is_single() || !samudera_adsense_is_enabled()) return;
    if (samudera_adsense_get('single_ad3_position', 'after_content') === 'after_comment') {
        echo samudera_adsense_render_ad('single_ad3');
    }
}
add_action('samudera_after_comment_form', 'samudera_adsense_after_comment');

/* Fallback JS untuk beranda */

function samudera_adsense_footer_inject() {
    if (!samudera_adsense_is_home()) return;
    if (!samudera_adsense_is_enabled()) return;
    ?>
    <script>
    (function(){
        if (document.querySelector('.samudera-ad-injected')) return;
        var ad1 = <?php echo json_encode(samudera_adsense_render_ad('home_ad1')); ?>;
        var ad2 = <?php echo json_encode(samudera_adsense_render_ad('home_ad2')); ?>;
        var ad3 = <?php echo json_encode(samudera_adsense_render_ad('home_ad3')); ?>;
        var pos1 = <?php echo json_encode(samudera_adsense_get('home_ad1_position', 'after_breaking')); ?>;
        var pos2 = <?php echo json_encode(samudera_adsense_get('home_ad2_position', 'after_investigasi')); ?>;
        var pos3 = <?php echo json_encode(samudera_adsense_get('home_ad3_position', 'before_pagination')); ?>;
        var posMap = {
            'after_breaking': '.sk-breaking-bar',
            'after_hero': '.sk-grid.sk-grid-2',
            'after_investigasi': '.sk-investigasi-section',
            'after_hukum': '.sk-grid.sk-grid-3',
            'after_ekonomi': '.sk-grid.sk-grid-3',
            'before_pagination': '.sk-pagination'
        };
        function insertAd(adHtml, selector, position) {
            if (!adHtml || !selector) return null;
            var el = document.querySelector(selector);
            if (!el) return null;
            var div = document.createElement('div');
            div.className = 'samudera-ad-injected';
            div.style.cssText = 'display:block;width:100%;max-width:100%;min-height:100px;margin:25px auto;text-align:center;overflow:hidden;clear:both;';
            div.innerHTML = adHtml;
            var ins = div.querySelector('ins.adsbygoogle');
            if (ins) {
                ins.style.display = 'block';
                ins.style.width = '100%';
                ins.style.minHeight = '100px';
            }
            if (position === 'after') {
                el.parentNode.insertBefore(div, el.nextSibling);
            } else if (position === 'before') {
                el.parentNode.insertBefore(div, el);
            }
            return div;
        }
        function pushAd(container) {
            if (!container) return;
            function tryPush(attempts) {
                var width = container.offsetWidth;
                if (width > 0 && typeof window.adsbygoogle !== 'undefined') {
                    try { (adsbygoogle = window.adsbygoogle || []).push({}); } catch(e) {}
                } else if (attempts < 20) {
                    setTimeout(function(){ tryPush(attempts + 1); }, 150);
                }
            }
            tryPush(0);
        }
        var posType1 = (pos1 === 'before_pagination') ? 'before' : 'after';
        var posType2 = (pos2 === 'before_pagination') ? 'before' : 'after';
        var posType3 = (pos3 === 'before_pagination') ? 'before' : 'after';
        var sel1 = posMap[pos1] || '.sk-breaking-bar';
        var sel2 = posMap[pos2] || '.sk-investigasi-section';
        var sel3 = posMap[pos3] || '.sk-pagination';
        var c1 = insertAd(ad1, sel1, posType1);
        var c2 = insertAd(ad2, sel2, posType2);
        var c3 = insertAd(ad3, sel3, posType3);
        if (c1) pushAd(c1);
        if (c2) pushAd(c2);
        if (c3) pushAd(c3);
    })();
    </script>
    <?php
}
add_action('wp_footer', 'samudera_adsense_footer_inject');

function samudera_adsense_enqueue_styles() {
    if (!samudera_adsense_is_enabled()) return;
    echo '<style>
    .samudera-ad-unit {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100px;
        margin: 25px auto !important;
        text-align: center;
        overflow: hidden;
        clear: both;
    }
    .samudera-ad-unit > div {
        display: block !important;
        width: 100% !important;
        min-height: 100px;
    }
    .samudera-ad-unit ins.adsbygoogle {
        display: block !important;
        width: 100% !important;
        min-height: 100px;
        margin: 0 auto;
    }
    @media (max-width: 768px) {
        .samudera-ad-unit { margin: 15px auto !important; }
    }
    </style>';
}
add_action('wp_head', 'samudera_adsense_enqueue_styles', 99);