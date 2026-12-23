<?php

/**
 * SamuderaKepri - MetaProtector
 */
// === STRIP MICROFORMAT CLASSES (hentry, hcard, vcard, fn, n) + ROLE=MAIN ===
add_filter('post_class', function($classes) {
    return array_diff($classes, array('hentry', 'hcard', 'vcard', 'fn', 'n'));
}, 10, 1);

add_action('template_redirect', function() {
    if (is_admin()) return;
    ob_start(function($html) {
        // Strip microformat classes
        $html = preg_replace('/\sclass="([^"]*\s)vcard(\s[^"]*)?"/', ' class="$1$2"', $html);
        $html = preg_replace('/\sclass="([^"]*\s)hcard(\s[^"]*)?"/', ' class="$1$2"', $html);
        $html = preg_replace('/\sclass="vcard"/', '', $html);
        $html = preg_replace('/\sclass="hcard"/', '', $html);
        $html = preg_replace('/\sclass="([^"]*\s)fn(\s[^"]*)?"/', ' class="$1$2"', $html);
        $html = preg_replace('/\sclass="fn"/', '', $html);
        $html = preg_replace('/\sclass="([^"]*\s)n(\s[^"]*)?"/', ' class="$1$2"', $html);
        $html = preg_replace('/\sclass="n"/', '', $html);
        $html = preg_replace('/\sclass="\s*"/', '', $html);
        // Menu toggle aria-label
        $html = str_replace('class="menu-toggle"', 'class="menu-toggle" aria-label="Menu Utama"', $html);
        // Logo aria-label
        $html = preg_replace('/(<a[^>]*class="custom-logo-link"[^>]*)(>)/', '$1 aria-label="Beranda Samudera Kepri"$2', $html);

        // Tambahkan role="main" ke primary-content
        $html = str_replace('id="primary-content"', 'id="primary-content" role="main"', $html);
        
        return $html;
    });
});

// === PASTIKAN OUTPUT BUFFERING SELESAI ===
add_action('shutdown', function() {
    while (ob_get_level() > 0) {
        ob_end_flush();
    }
});

// === HAPUS DUPLIKAT ROBOTS & CANONICAL ===
remove_action('wp_head', 'wp_robots', 1);
add_filter('wp_robots', function($robots) {
    return array();
}, 1);
remove_action('wp_head', 'rel_canonical', 10);
add_filter('wpseo_canonical', '__return_false');
add_filter('wpseo_metadesc', '__return_false');
add_filter('wpseo_robots', function($robots) {
    return [];
}, 999);

// === HELPER: WWW CONSISTENCY ===
function samudera_kepri_ensure_www($url) {
    if (empty($url)) return $url;
    if (strpos($url, '://www.') === false && strpos($url, 'samuderakepri.co.id') !== false) {
        $url = preg_replace('#(https?://)(samuderakepri\.co\.id)#', '$1www.$2', $url);
    }
    return $url;
}

// === HELPER: CANONICAL URL ===
function samudera_kepri_get_canonical() {
    global $post, $wp_query, $wp;
    $canonical_url = '';

    if (is_front_page() || is_home()) {
        $canonical_url = home_url('/');
    } elseif (is_singular() && $post instanceof WP_Post) {
        $canonical_url = get_permalink($post->ID);
    } elseif (is_category()) {
        $canonical_url = get_category_link(get_query_var('cat'));
    } elseif (is_tag()) {
        $canonical_url = get_tag_link(get_query_var('tag_id'));
    } elseif (is_author()) {
        $canonical_url = get_author_posts_url(get_query_var('author'));
    } elseif (is_date()) {
        if (is_day()) {
            $canonical_url = get_day_link(get_query_var('year'), get_query_var('monthnum'), get_query_var('day'));
        } elseif (is_month()) {
            $canonical_url = get_month_link(get_query_var('year'), get_query_var('monthnum'));
        } elseif (is_year()) {
            $canonical_url = get_year_link(get_query_var('year'));
        }
    } elseif (is_search()) {
        $canonical_url = '';
    } else {
        $canonical_url = home_url('/' . trailingslashit($wp->request));
    }

    if ($canonical_url && is_paged()) {
        $canonical_url = preg_replace('#/page/\d+/?$#', '', $canonical_url);
        $canonical_url = rtrim($canonical_url, '/') . '/';
    }

    return $canonical_url ? esc_url(samudera_kepri_ensure_www($canonical_url)) : '';
}

// === HELPER: META DESCRIPTION ===
function samudera_kepri_get_description() {
    global $post;
    $desc = '';

    if (is_front_page() || is_home()) {
        $desc = 'Portal berita independen dan jurnalisme investigasi terpercaya di Kepulauan Riau (Kepri), menyajikan informasi akurat seputar hukum, pemerintahan, dan isu publik.';
    } elseif (is_singular('post') && $post instanceof WP_Post) {
        if (has_excerpt($post->ID)) {
            $desc = get_the_excerpt($post->ID);
        } else {
            $desc = wp_trim_words(strip_shortcodes($post->post_content), 25);
        }
    } elseif (is_singular('page') && $post instanceof WP_Post) {
        if (has_excerpt($post->ID)) {
            $desc = get_the_excerpt($post->ID);
        } else {
            $desc = wp_trim_words(strip_shortcodes($post->post_content), 30);
        }
    } elseif (is_category()) {
        $cat_desc = category_description(get_query_var('cat'));
        if (!empty($cat_desc) && trim(wp_strip_all_tags($cat_desc)) !== '') {
            $desc = $cat_desc;
        } else {
            $cat_name = single_cat_title('', false);
            $desc = 'Berita terkini seputar ' . $cat_name . ' di Kepulauan Riau (Kepri) - SamuderaKepri.co.id';
        }
    } elseif (is_tag()) {
        $tag_desc = tag_description(get_query_var('tag_id'));
        if (!empty($tag_desc) && trim(wp_strip_all_tags($tag_desc)) !== '') {
            $desc = $tag_desc;
        } else {
            $desc = 'Berita dan artikel dengan topik ' . single_tag_title('', false) . ' di Kepulauan Riau (Kepri) - SamuderaKepri.co.id';
        }
    } elseif (is_author()) {
        $desc = 'Artikel oleh ' . get_the_author_meta('display_name') . ' di SamuderaKepri.co.id - Portal berita Kepulauan Riau.';
    } elseif (is_search()) {
        $desc = 'Hasil pencarian untuk: ' . get_search_query() . ' di SamuderaKepri.co.id';
    } else {
        $desc = 'Portal berita independen dan jurnalisme investigasi terpercaya di Kepulauan Riau (Kepri).';
    }

    $clean_desc = trim(wp_strip_all_tags($desc));
    return mb_substr($clean_desc, 0, 160);
}

// === OUTPUT META TAGS ===
add_action('wp_head', function() {
    if (is_admin()) return;

    $canonical_url = samudera_kepri_get_canonical();
    if ($canonical_url) {
        echo '<link rel="canonical" href="' . $canonical_url . '" />' . "\n";
    }

    $desc = samudera_kepri_get_description();
    if (!empty($desc)) {
        echo '<meta name="description" content="' . esc_attr($desc) . '" />' . "\n";
    }

    $robots = array();
    if (is_front_page() || is_home()) {
        $robots[] = 'index';
        $robots[] = 'follow';
        $robots[] = 'max-image-preview:large';
        $robots[] = 'max-snippet:-1';
        $robots[] = 'max-video-preview:-1';
    } elseif (is_singular()) {
        $robots[] = 'index';
        $robots[] = 'follow';
        $robots[] = 'max-image-preview:large';
        $robots[] = 'max-snippet:-1';
        $robots[] = 'max-video-preview:-1';
    } elseif (is_category() || is_tag() || is_author()) {
        $robots[] = 'index';
        $robots[] = 'follow';
        $robots[] = 'max-image-preview:large';
    } elseif (is_search() || is_404() || is_date() || is_attachment() || is_paged()) {
        $robots[] = 'noindex';
        $robots[] = 'follow';
    } else {
        $robots[] = 'index';
        $robots[] = 'follow';
    }
    echo '<meta name="robots" content="' . esc_attr(implode(', ', $robots)) . '" />' . "\n";

    echo '<meta name="geo.region" content="ID-RI" />' . "\n";
    echo '<meta name="geo.placename" content="Kepulauan Riau" />' . "\n";
    echo '<meta name="geo.position" content="3.5987;108.4219" />' . "\n";
    echo '<meta name="ICBM" content="3.5987, 108.4219" />' . "\n";

    echo '<meta name="language" content="Indonesian" />' . "\n";
    echo '<meta http-equiv="content-language" content="id-ID" />' . "\n";

    if ($canonical_url) {
        echo '<link rel="alternate" hreflang="x-default" href="' . $canonical_url . '" />' . "\n";
    }

    $keywords = 'berita kepri, berita kepulauan riau, berita batam, berita tanjungpinang, samudera kepri, jurnalisme investigasi kepri';
    if (is_singular('post')) {
        $post_tags = get_the_tags();
        if ($post_tags && !is_wp_error($post_tags)) {
            $tag_names = array();
            foreach ($post_tags as $tag) {
                $tag_names[] = $tag->name;
            }
            if (!empty($tag_names)) {
                $keywords = implode(', ', $tag_names) . ', ' . $keywords;
            }
        }
    }
    echo '<meta name="keywords" content="' . esc_attr($keywords) . '" />' . "\n";

    echo '<meta name="theme-color" content="#1a1a2e" />' . "\n";
    echo '<meta name="news_keywords" content="' . esc_attr($keywords) . '" />' . "\n";
}, 1);
