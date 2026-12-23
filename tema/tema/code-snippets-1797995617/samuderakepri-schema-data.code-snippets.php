<?php

/**
 * SamuderaKepri - Schema Data
 */
function samudera_kepri_get_logo_url() {
    $logo_id = get_theme_mod('custom_logo');
    if ($logo_id) {
        $logo_data = wp_get_attachment_image_src($logo_id, 'full');
        if ($logo_data && !empty($logo_data[0])) {
            return $logo_data[0];
        }
    }
    $site_icon = get_site_icon_url(512);
    if ($site_icon) {
        return $site_icon;
    }
    return 'https://www.samuderakepri.co.id/wp-content/uploads/2026/07/SAMUDERAKEPRI.CO_.ID_.png';
}

function samudera_kepri_get_local_coverage() {
    $city_map = array(
        'batam'             => 'Batam',
        'tanjungpinang'      => 'Tanjungpinang',
        'karimun'           => 'Karimun',
        'bintan'            => 'Bintan',
        'lingga'            => 'Lingga',
        'natuna'            => 'Natuna',
        'anambas'           => 'Kepulauan Anambas',
        'kepulauan-anambas' => 'Kepulauan Anambas',
    );

    if (is_singular('post')) {
        $categories = get_the_category(get_the_ID());
        if (!empty($categories)) {
            foreach ($categories as $cat) {
                $slug = $cat->slug;
                if (isset($city_map[$slug])) {
                    return array(
                        'city'    => $city_map[$slug],
                        'region'  => 'Kepulauan Riau',
                        'country' => 'ID',
                    );
                }
            }
        }
    }

    return array(
        'city'    => 'Kepulauan Riau',
        'region'  => 'Kepulauan Riau',
        'country' => 'ID',
    );
}

add_action('wp_head', function() {
    if (is_admin()) return;
    global $post;

    $logo_url  = samudera_kepri_get_logo_url();
    $site_name = 'SamuderaKepri';
    $site_url  = function_exists('samudera_kepri_ensure_www') ? samudera_kepri_ensure_www(home_url('/')) : home_url('/');

    // WebSite + SearchAction Schema
    $website = [
        "@context" => "https://schema.org",
        "@type"    => "WebSite",
        "@id"      => $site_url . "#website",
        "url"      => $site_url,
        "name"     => $site_name,
        "alternateName" => "SamuderaKepri.co.id",
        "description" => "Portal berita independen dan jurnalisme investigasi terpercaya di Kepulauan Riau (Kepri).",
        "publisher" => ["@id" => $site_url . "#organization"],
        "potentialAction" => [
            [
                "@type" => "SearchAction",
                "target" => [
                    "@type" => "EntryPoint",
                    "urlTemplate" => esc_url($site_url . '?s={search_term_string}'),
                ],
                "query-input" => "required name=search_term_string"
            ]
        ],
        "inLanguage" => "id-ID"
    ];
    echo '<script type="application/ld+json">' . wp_json_encode($website, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";

    // Organization / NewsMediaOrganization Schema
    $organization = [
        "@context" => "https://schema.org",
        "@type"    => "NewsMediaOrganization",
        "@id"      => $site_url . "#organization",
        "name"     => $site_name,
        "alternateName" => "SamuderaKepri.co.id",
        "url"      => $site_url,
        "logo" => [
            "@type"  => "ImageObject",
            "url"    => $logo_url,
            "width"  => 512,
            "height" => 512
        ],
        "image" => $logo_url,
        "description" => "Portal berita independen dan jurnalisme investigasi terpercaya di Kepulauan Riau (Kepri).",
        "foundingDate" => "2013-01-01",
        "foundingLocation" => [
            "@type" => "Place",
            "name"  => "Kepulauan Riau, Indonesia"
        ],
        "areaServed" => [
            "@type" => "AdministrativeArea",
            "name"  => "Kepulauan Riau"
        ],
        "knowsLanguage" => "id-ID",
        "address" => [
            "@type" => "PostalAddress",
            "addressCountry" => [
                "@type" => "Country",
                "name"  => "ID"
            ],
            "addressRegion" => "Kepulauan Riau",
            "addressLocality" => "Tanjungpinang",
            "streetAddress" => "Jl. Sultan Machmud, Tanjungpinang",
            "postalCode" => "29122"
        ],
        "publishingPrinciples" => $site_url . 'redaksi/',
        "actionableFeedbackPolicy" => $site_url . 'redaksi/',
        "diversityPolicy" => $site_url . 'redaksi/',
        "sameAs" => [
            "https://www.facebook.com/samuderakepri",
            "https://www.instagram.com/samuderakepri",
            "https://twitter.com/samuderakepri",
            "https://www.youtube.com/@samuderakepri"
        ]
    ];
    echo '<script type="application/ld+json">' . wp_json_encode($organization, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";

    // NewsArticle Schema (single post only)
    if (is_singular('post') && $post instanceof WP_Post) {
        $clean_body      = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($post->post_content)));
        $permalink       = function_exists('samudera_kepri_ensure_www') ? samudera_kepri_ensure_www(get_permalink($post->ID)) : get_permalink($post->ID);
        $local_coverage  = samudera_kepri_get_local_coverage();

        $thumbnail_id = get_post_thumbnail_id($post->ID);
        if ($thumbnail_id) {
            $image_data  = wp_get_attachment_image_src($thumbnail_id, 'full');
            $image_url   = $image_data ? $image_data[0] : $logo_url;
            $image_width = $image_data ? $image_data[1] : 1200;
            $image_height = $image_data ? $image_data[2] : 630;
        } else {
            $image_url   = $logo_url;
            $image_width = 512;
            $image_height = 512;
        }

        $categories = get_the_category($post->ID);
        $section    = !empty($categories) ? $categories[0]->name : 'Berita';

        $article = [
            "@context" => "https://schema.org",
            "@type"    => "NewsArticle",
            "@id"      => $permalink . "#article",
            "headline" => get_the_title($post->ID),
            "description" => function_exists('samudera_kepri_get_description') ? samudera_kepri_get_description() : wp_strip_all_tags(get_the_excerpt($post->ID)),
            "articleBody" => mb_substr($clean_body, 0, 2000),
            "articleSection" => $section,
            "inLanguage" => "id-ID",
            "datePublished" => get_the_date('c', $post->ID),
            "dateModified" => get_the_modified_date('c', $post->ID),
            "author" => [
                "@type" => "Person",
                "@id"   => get_author_posts_url($post->post_author) . "#person",
                "name"  => get_the_author_meta('display_name', $post->post_author),
                "url"   => get_author_posts_url($post->post_author)
            ],
            "publisher" => ["@id" => $site_url . "#organization"],
            "copyrightHolder" => ["@id" => $site_url . "#organization"],
            "copyrightYear" => get_the_date('Y', $post->ID),
            "image" => [
                "@type"  => "ImageObject",
                "url"    => $image_url,
                "width"  => $image_width,
                "height" => $image_height
            ],
            "mainEntityOfPage" => [
                "@type" => "WebPage",
                "@id"   => $permalink
            ],
            "isAccessibleForFree" => true,
            "isPartOf" => [
                "@type" => "WebSite",
                "@id"   => $site_url . "#website"
            ],
            "contentLocation" => [
                "@type" => "Place",
                "name"  => $local_coverage['city'],
                "address" => [
                    "@type" => "PostalAddress",
                    "addressLocality" => $local_coverage['city'],
                    "addressRegion"   => $local_coverage['region'],
                    "addressCountry"  => $local_coverage['country']
                ]
            ],
            "about" => [
                "@type" => "Place",
                "name"  => "Kepulauan Riau",
                "description" => "Kepulauan Riau adalah provinsi di Indonesia yang terletak di sebelah selatan Singapura dan Semenanjung Malaya."
            ]
        ];

        $post_tags = get_the_tags($post->ID);
        if ($post_tags && !is_wp_error($post_tags)) {
            $keywords = array();
            foreach ($post_tags as $tag) {
                $keywords[] = $tag->name;
            }
            $article["keywords"] = implode(', ', $keywords);
        }

        echo '<script type="application/ld+json">' . wp_json_encode($article, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";

        // BreadcrumbList Schema (single post)
        $cat_name = !empty($categories) ? $categories[0]->name : 'Umum';
        $cat_link = !empty($categories) ? get_category_link($categories[0]->term_id) : $site_url;

        $items = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => $site_url],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $cat_name, 'item' => $cat_link],
            ['@type' => 'ListItem', 'position' => 3, 'name' => get_the_title($post->ID), 'item' => $permalink]
        ];

        $breadcrumb = [
            "@context" => "https://schema.org",
            "@type"    => "BreadcrumbList",
            "@id"      => $permalink . "#breadcrumb",
            "itemListElement" => $items
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($breadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }

    // BreadcrumbList untuk arsip
    if (is_category() || is_tag() || is_author()) {
        $archive_url = '';
        $archive_name = '';

        if (is_category()) {
            $archive_url = get_category_link(get_query_var('cat'));
            $archive_name = single_cat_title('', false);
        } elseif (is_tag()) {
            $archive_url = get_tag_link(get_query_var('tag_id'));
            $archive_name = single_tag_title('', false);
        } elseif (is_author()) {
            $archive_url = get_author_posts_url(get_query_var('author'));
            $archive_name = get_the_author_meta('display_name', get_query_var('author'));
        }

        if ($archive_url && $archive_name) {
            if (function_exists('samudera_kepri_ensure_www')) {
                $archive_url = samudera_kepri_ensure_www($archive_url);
            }

            $items = [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => $site_url],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $archive_name, 'item' => $archive_url]
            ];

            $breadcrumb = [
                "@context" => "https://schema.org",
                "@type"    => "BreadcrumbList",
                "@id"      => $archive_url . "#breadcrumb",
                "itemListElement" => $items
            ];
            echo '<script type="application/ld+json">' . wp_json_encode($breadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
        }
    }
}, 5);
