<?php

/**
 * SamuderaKepri - Social Meta
 */
add_filter('jetpack_enable_open_graph', '__return_false', 99);
add_filter('jetpack_enable_opengraph', '__return_false', 99);
add_filter('jetpack_disable_jetpack_open_graph', '__return_true', 99);

add_filter('wpseo_frontend_presenter', function($presenters) {
    if (!is_array($presenters)) return $presenters;
    return array_filter($presenters, function($p) {
        $class = is_object($p) ? get_class($p) : (string)$p;
        if (strpos($class, 'Open_Graph') !== false || strpos($class, 'Twitter') !== false) {
            return false;
        }
        return true;
    });
});

add_action('wp_head', function() {
    if (is_admin()) return;
    global $post;

    $logo_url       = 'https://www.samuderakepri.co.id/wp-content/uploads/2026/07/SAMUDERAKEPRI.CO_.ID_.png';
    $site_name      = 'SamuderaKepri';
    $twitter_handle = '@samuderakepri';
    $fb_app_id      = '1503315447254972';

    if (function_exists('samudera_kepri_get_canonical')) {
        $permalink = samudera_kepri_get_canonical();
    } else {
        $permalink = esc_url(home_url('/'));
    }

    if (function_exists('samudera_kepri_get_description')) {
        $description = samudera_kepri_get_description();
    } else {
        $description = 'Portal berita independen dan jurnalisme investigasi terpercaya di Kepulauan Riau (Kepri).';
    }

    // Single Post
    if (is_singular('post') && $post instanceof WP_Post) {
        $title       = esc_attr(get_the_title($post->ID));
        $author_name = esc_attr(get_the_author_meta('display_name', $post->post_author));
        $author_url  = function_exists('samudera_kepri_ensure_www') ? samudera_kepri_ensure_www(get_author_posts_url($post->post_author)) : esc_url(get_author_posts_url($post->post_author));
        $pub_date    = get_the_date('c', $post->ID);
        $mod_date    = get_the_modified_date('c', $post->ID);

        if (has_post_thumbnail($post->ID)) {
            $thumb_id     = get_post_thumbnail_id($post->ID);
            $img_data     = wp_get_attachment_image_src($thumb_id, 'full');
            $image_url    = esc_url($img_data[0]);
            $image_width  = $img_data[1] ?: 1200;
            $image_height = $img_data[2] ?: 630;
            $image_alt    = esc_attr(get_the_title($post->ID));
        } else {
            $image_url    = esc_url($logo_url);
            $image_width  = 512;
            $image_height = 512;
            $image_alt    = $site_name;
        }

        $categories = get_the_category($post->ID);
        $section    = !empty($categories) ? esc_attr($categories[0]->name) : 'Berita';

        // Open Graph
        echo '<meta property="og:type" content="article" />' . "\n";
        echo '<meta property="og:title" content="' . $title . '" />' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($description) . '" />' . "\n";
        echo '<meta property="og:image" content="' . $image_url . '" />' . "\n";
        echo '<meta property="og:image:width" content="' . $image_width . '" />' . "\n";
        echo '<meta property="og:image:height" content="' . $image_height . '" />' . "\n";
        echo '<meta property="og:image:alt" content="' . $image_alt . '" />' . "\n";
        echo '<meta property="og:url" content="' . $permalink . '" />' . "\n";
        echo '<meta property="og:site_name" content="' . $site_name . '" />' . "\n";
        echo '<meta property="og:locale" content="id_ID" />' . "\n";
        echo '<meta property="fb:app_id" content="' . $fb_app_id . '" />' . "\n";
        echo '<meta property="og:updated_time" content="' . $mod_date . '" />' . "\n";
        echo '<meta property="article:published_time" content="' . $pub_date . '" />' . "\n";
        echo '<meta property="article:modified_time" content="' . $mod_date . '" />' . "\n";
        echo '<meta property="article:author" content="' . $author_url . '" />' . "\n";
        echo '<meta property="article:section" content="' . $section . '" />' . "\n";

        $post_tags = get_the_tags($post->ID);
        if ($post_tags && !is_wp_error($post_tags)) {
            foreach ($post_tags as $tag) {
                echo '<meta property="article:tag" content="' . esc_attr($tag->name) . '" />' . "\n";
            }
        }

        // Twitter Card
        echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
        echo '<meta name="twitter:site" content="' . $twitter_handle . '" />' . "\n";
        echo '<meta name="twitter:creator" content="' . $twitter_handle . '" />' . "\n";
        echo '<meta name="twitter:title" content="' . $title . '" />' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($description) . '" />' . "\n";
        echo '<meta name="twitter:image" content="' . $image_url . '" />' . "\n";
        echo '<meta name="twitter:image:alt" content="' . $image_alt . '" />' . "\n";

    // Homepage & Other Pages
    } else {
        $is_front = is_front_page();
        $title    = $is_front ? $site_name . ' — Portal Berita & Jurnalisme Investigasi Kepri' : esc_attr(wp_get_document_title());

        echo '<meta property="og:type" content="website" />' . "\n";
        echo '<meta property="og:title" content="' . $title . '" />' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($description) . '" />' . "\n";
        echo '<meta property="og:image" content="' . esc_url($logo_url) . '" />' . "\n";
        echo '<meta property="og:image:width" content="512" />' . "\n";
        echo '<meta property="og:image:height" content="512" />' . "\n";
        echo '<meta property="og:url" content="' . $permalink . '" />' . "\n";
        echo '<meta property="og:site_name" content="' . $site_name . '" />' . "\n";
        echo '<meta property="og:locale" content="id_ID" />' . "\n";
        echo '<meta property="fb:app_id" content="' . $fb_app_id . '" />' . "\n";

        echo '<meta name="twitter:card" content="summary" />' . "\n";
        echo '<meta name="twitter:site" content="' . $twitter_handle . '" />' . "\n";
        echo '<meta name="twitter:title" content="' . $title . '" />' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($description) . '" />' . "\n";
        echo '<meta name="twitter:image" content="' . esc_url($logo_url) . '" />' . "\n";
    }
}, 2);
