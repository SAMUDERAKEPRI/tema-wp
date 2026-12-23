<?php

/**
 * SamuderaKepri - Sitemap Manager
 */
if (!is_admin()) {
    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
    if (strpos($uri, 'sitemap') !== false) {
        if (!defined('LSCACHE_NO_CACHE')) {
            define('LSCACHE_NO_CACHE', true);
        }
    }
}

add_filter('redirect_canonical', function($redirect_url, $requested_url) {
    $path = parse_url($requested_url, PHP_URL_PATH);
    if ($path && strpos($path, 'sitemap') !== false) {
        return false;
    }
    return $redirect_url;
}, 10, 2);

function samudera_kepri_sitemap_headers() {
    if (function_exists('apache_setenv')) @apache_setenv('no-gzip', 1);
    @ini_set('zlib.output_compression', 'Off');
    if (ob_get_length()) @ob_clean();
    header('X-LiteSpeed-Cache: no');
    header('X-Robots-Tag: noindex');
    header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: Wed, 11 Jan 1984 05:00:00 GMT');
    header('Content-Type: application/xml; charset=UTF-8');
}

function samudera_kepri_count_published_posts() {
    $count = wp_count_posts('post');
    return isset($count->publish) ? (int)$count->publish : 0;
}

function samudera_kepri_sitemap_url($path = '/') {
    $home = home_url($path);
    if (strpos($home, '://www.') === false && strpos($home, 'samuderakepri.co.id') !== false) {
        $home = preg_replace('#(https?://)(samuderakepri\.co\.id)#', '$1www.$2', $home);
    }
    return $home;
}

add_action('init', function() {
    if (is_admin() || (defined('DOING_AJAX') && DOING_AJAX)) return;

    $request_uri = isset($_SERVER['REQUEST_URI']) ? parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
    $request_uri = rtrim($request_uri, '/');
    if (empty($request_uri)) {
        $request_uri = '/';
    }

    $per_page = 1000;
    $total_posts = samudera_kepri_count_published_posts();
    $total_pages = max(1, ceil($total_posts / $per_page));

    // Sitemap Index
    if ($request_uri === '/sitemap.xml' || $request_uri === 'sitemap.xml') {
        samudera_kepri_sitemap_headers();

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        for ($i = 1; $i <= $total_pages; $i++) {
            echo "  <sitemap>\n";
            echo '    <loc>' . esc_url(samudera_kepri_sitemap_url('/sitemap-posts-' . $i . '.xml')) . '</loc>' . "\n";
            echo '    <lastmod>' . date('c') . '</lastmod>' . "\n";
            echo "  </sitemap>\n";
        }

        echo "  <sitemap>\n";
        echo '    <loc>' . esc_url(samudera_kepri_sitemap_url('/sitemap-pages.xml')) . '</loc>' . "\n";
        echo '    <lastmod>' . date('c') . '</lastmod>' . "\n";
        echo "  </sitemap>\n";

        echo "  <sitemap>\n";
        echo '    <loc>' . esc_url(samudera_kepri_sitemap_url('/sitemap-taxonomies.xml')) . '</loc>' . "\n";
        echo '    <lastmod>' . date('c') . '</lastmod>' . "\n";
        echo "  </sitemap>\n";

        echo "  <sitemap>\n";
        echo '    <loc>' . esc_url(samudera_kepri_sitemap_url('/news-sitemap.xml')) . '</loc>' . "\n";
        echo '    <lastmod>' . date('c') . '</lastmod>' . "\n";
        echo "  </sitemap>\n";

        echo '</sitemapindex>';
        exit;
    }

    // Posts Sitemap
    if (preg_match('#^/sitemap-posts-(\d+)\.xml$#', $request_uri, $matches) || preg_match('#^sitemap-posts-(\d+)\.xml$#', $request_uri, $matches)) {
        $page_num = (int)$matches[1];
        if ($page_num < 1 || $page_num > $total_pages) {
            $page_num = 1;
        }

        samudera_kepri_sitemap_headers();

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        $posts = get_posts([
            'numberposts'            => $per_page,
            'offset'                 => ($page_num - 1) * $per_page,
            'orderby'                => 'date',
            'order'                  => 'DESC',
            'post_type'              => 'post',
            'post_status'            => 'publish',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false
        ]);

        if (!empty($posts)) {
            foreach ($posts as $post) {
                $permalink = get_permalink($post);
                if (function_exists('samudera_kepri_ensure_www')) {
                    $permalink = samudera_kepri_ensure_www($permalink);
                }
                echo "  <url>\n";
                echo '    <loc>' . esc_url($permalink) . '</loc>' . "\n";
                echo '    <lastmod>' . get_the_modified_date('c', $post) . '</lastmod>' . "\n";
                echo "  </url>\n";
            }
        }
        echo '</urlset>';
        exit;
    }

    // Pages Sitemap
    if ($request_uri === '/sitemap-pages.xml' || $request_uri === 'sitemap-pages.xml') {
        samudera_kepri_sitemap_headers();

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        $pages = get_posts([
            'numberposts'            => 200,
            'post_type'              => 'page',
            'post_status'            => 'publish',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false
        ]);

        if (!empty($pages)) {
            foreach ($pages as $page) {
                $permalink = get_permalink($page);
                if (function_exists('samudera_kepri_ensure_www')) {
                    $permalink = samudera_kepri_ensure_www($permalink);
                }
                echo "  <url>\n";
                echo '    <loc>' . esc_url($permalink) . '</loc>' . "\n";
                echo '    <lastmod>' . get_the_modified_date('c', $page) . '</lastmod>' . "\n";
                echo "  </url>\n";
            }
        }
        echo '</urlset>';
        exit;
    }

    // Taxonomies Sitemap
    if ($request_uri === '/sitemap-taxonomies.xml' || $request_uri === 'sitemap-taxonomies.xml') {
        samudera_kepri_sitemap_headers();

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        $categories = get_categories([
            'taxonomy'   => 'category',
            'hide_empty' => true,
            'number'     => 500
        ]);
        if (!empty($categories)) {
            foreach ($categories as $cat) {
                $cat_link = get_category_link($cat->term_id);
                if (function_exists('samudera_kepri_ensure_www')) {
                    $cat_link = samudera_kepri_ensure_www($cat_link);
                }
                echo "  <url>\n";
                echo '    <loc>' . esc_url($cat_link) . '</loc>' . "\n";
                echo '    <lastmod>' . date('c') . '</lastmod>' . "\n";
                echo "  </url>\n";
            }
        }

        $tags = get_tags([
            'taxonomy'   => 'post_tag',
            'hide_empty' => true,
            'number'     => 500
        ]);
        if (!empty($tags)) {
            foreach ($tags as $tag) {
                $tag_link = get_tag_link($tag->term_id);
                if (function_exists('samudera_kepri_ensure_www')) {
                    $tag_link = samudera_kepri_ensure_www($tag_link);
                }
                echo "  <url>\n";
                echo '    <loc>' . esc_url($tag_link) . '</loc>' . "\n";
                echo '    <lastmod>' . date('c') . '</lastmod>' . "\n";
                echo "  </url>\n";
            }
        }
        echo '</urlset>';
        exit;
    }

    // News Sitemap
    if ($request_uri === '/news-sitemap.xml' || $request_uri === 'news-sitemap.xml') {
        samudera_kepri_sitemap_headers();

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
        echo '        xmlns:news="http://www.google.com/schemas/sitemap-news/0.9">' . "\n";

        $posts = get_posts([
            'numberposts'            => 1000,
            'post_type'              => 'post',
            'post_status'            => 'publish',
            'date_query'             => [
                [
                    'column' => 'post_date',
                    'after'  => '48 hours ago'
                ]
            ],
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false
        ]);

        if (!empty($posts)) {
            foreach ($posts as $post) {
                $permalink = get_permalink($post);
                if (function_exists('samudera_kepri_ensure_www')) {
                    $permalink = samudera_kepri_ensure_www($permalink);
                }
                $permalink = esc_url($permalink);
                $pub_date  = mysql2date('c', $post->post_date_gmt, false);
                $title     = esc_html(get_the_title($post));

                echo "  <url>\n";
                echo "    <loc>{$permalink}</loc>\n";
                echo "    <news:news>\n";
                echo "      <news:publication>\n";
                echo "        <news:name>SamuderaKepri</news:name>\n";
                echo "        <news:language>id</news:language>\n";
                echo "      </news:publication>\n";
                echo "      <news:publication_date>{$pub_date}</news:publication_date>\n";
                echo "      <news:title>{$title}</news:title>\n";
                echo "    </news:news>\n";
                echo "  </url>\n";
            }
        }
        echo '</urlset>';
        exit;
    }
}, 0);
