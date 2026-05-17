<?php
/**
 * Glitch Tech — Custom SEO System
 * Outputs title, meta, OG, Twitter card, JSON-LD schema, canonical, robots.
 *
 * @package GlitchTech
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Remove default wp_head title (we control it)
remove_action( 'wp_head', '_wp_render_title_tag', 1 );

// =========================================================
// TITLE TAG — respects per-post override
// =========================================================
add_filter( 'pre_get_document_title', 'gt_seo_title' );
function gt_seo_title( $title ) {
    $suffix = ' | Glitch Tech — Digital Marketing Agency Nepal';

    // Per-post SEO title override
    if ( is_singular() ) {
        $override = get_post_meta( get_the_ID(), '_gt_seo_title', true );
        if ( $override ) return sanitize_text_field( $override );
    }

    if ( is_front_page() ) return 'Glitch Tech Pvt. Ltd. — We Break the Boring | Kathmandu\'s Creative Agency';
    if ( is_singular() )   return get_the_title() . $suffix;
    if ( is_category() )   return single_cat_title( '', false ) . ' — Blog' . $suffix;
    if ( is_tag() )        return single_tag_title( '', false ) . ' — Articles' . $suffix;
    if ( is_search() )     return 'Search: ' . get_search_query() . $suffix;
    if ( is_404() )        return '404 — Page Not Found' . $suffix;
    if ( is_archive() )    return get_the_archive_title() . $suffix;
    return $title;
}

// =========================================================
// META DESCRIPTION — respects per-post override
// =========================================================
function gt_meta_description() {
    // Per-post override
    if ( is_singular() ) {
        $override = get_post_meta( get_the_ID(), '_gt_seo_description', true );
        if ( $override ) return sanitize_text_field( $override );
    }

    if ( is_front_page() ) {
        return 'Glitch Tech is Kathmandu\'s boldest creative digital agency — specializing in web development, branding, social media marketing, Meta & Google Ads, and SEO. Based in Lalitpur, Nepal.';
    }
    if ( is_singular() ) {
        global $post;
        if ( has_excerpt( $post ) ) return wp_strip_all_tags( get_the_excerpt( $post ) );
        return wp_trim_words( wp_strip_all_tags( get_the_content() ), 25, '...' );
    }
    if ( is_page_template( 'page-services.php' ) ) {
        return 'Explore Glitch Tech\'s full range of services: digital marketing, web development, brand identity, social media, Meta & Google Ads, and SEO across Nepal.';
    }
    if ( is_page_template( 'page-contact.php' ) ) {
        return 'Get in touch with Glitch Tech — Lalitpur, Kathmandu. Start your project brief or contact us directly at hello@theglitchtech.com.';
    }
    return 'Glitch Tech Pvt. Ltd. — Kathmandu\'s creative digital marketing agency. We Break the Boring.';
}

// =========================================================
// HEAD OUTPUT — all SEO tags
// =========================================================
function gt_output_seo_tags() {
    $description = gt_meta_description();
    $canonical   = gt_get_canonical();
    $og_image    = gt_get_og_image();
    $title       = wp_get_document_title();
    ?>

<!-- Glitch Tech SEO -->
<meta name="description" content="<?php echo esc_attr( $description ); ?>">
<link rel="canonical" href="<?php echo esc_url( $canonical ); ?>">

<!-- Robots -->
<?php gt_robots_meta(); ?>

<!-- Open Graph -->
<meta property="og:type"        content="<?php echo is_singular( 'post' ) ? 'article' : 'website'; ?>">
<meta property="og:title"       content="<?php echo esc_attr( $title ); ?>">
<meta property="og:description" content="<?php echo esc_attr( $description ); ?>">
<meta property="og:url"         content="<?php echo esc_url( $canonical ); ?>">
<meta property="og:site_name"   content="Glitch Tech Pvt. Ltd.">
<meta property="og:locale"      content="en_US">
<?php if ( $og_image ) : ?>
<meta property="og:image"       content="<?php echo esc_url( $og_image ); ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<?php endif; ?>

<!-- Twitter Card -->
<meta name="twitter:card"        content="summary_large_image">
<meta name="twitter:title"       content="<?php echo esc_attr( $title ); ?>">
<meta name="twitter:description" content="<?php echo esc_attr( $description ); ?>">
<?php if ( $og_image ) : ?>
<meta name="twitter:image"       content="<?php echo esc_url( $og_image ); ?>">
<?php endif; ?>

<!-- JSON-LD Schema -->
<?php gt_schema_org(); ?>

<?php
}
add_action( 'wp_head', 'gt_output_seo_tags', 1 );

// =========================================================
// CANONICAL URL
// =========================================================
function gt_get_canonical() {
    if ( is_singular() ) return get_permalink();
    if ( is_front_page() ) return home_url( '/' );
    if ( is_home() ) return get_permalink( get_option( 'page_for_posts' ) );
    if ( is_category() ) return get_category_link( get_queried_object_id() );
    if ( is_tag() ) return get_tag_link( get_queried_object_id() );
    if ( is_archive() ) return get_post_type_archive_link( get_post_type() );
    return home_url( add_query_arg( [] ) );
}

// =========================================================
// OG IMAGE
// =========================================================
function gt_get_og_image() {
    // 1. Per-post custom OG image
    if ( is_singular() ) {
        $custom_id = (int) get_post_meta( get_the_ID(), '_gt_seo_og_image_id', true );
        if ( $custom_id ) {
            $img = wp_get_attachment_image_src( $custom_id, 'full' );
            if ( $img ) return $img[0];
        }
        // 2. Post featured image
        if ( has_post_thumbnail() ) {
            $img = wp_get_attachment_image_src( get_post_thumbnail_id(), 'gt-hero' );
            if ( $img ) return $img[0];
        }
    }
    // 3. Default OG image from theme settings
    $og_id = (int) gt_option( 'gt_og_image_id' );
    if ( $og_id ) {
        $img = wp_get_attachment_image_src( $og_id, 'full' );
        if ( $img ) return $img[0];
    }
    return get_template_directory_uri() . '/assets/images/og-default.jpg';
}

// =========================================================
// ROBOTS META — respects per-post noindex setting
// =========================================================
function gt_robots_meta() {
    $noindex = false;
    if ( is_singular() ) {
        $noindex = (bool) get_post_meta( get_the_ID(), '_gt_seo_noindex', true );
    }
    if ( $noindex || is_search() || is_404() || ( is_archive() && ! have_posts() ) ) {
        echo '<meta name="robots" content="noindex, follow">' . "\n";
    } else {
        echo '<meta name="robots" content="index, follow">' . "\n";
    }
}

// =========================================================
// JSON-LD SCHEMA
// =========================================================
function gt_schema_org() {
    $schemas = [];

    // LocalBusiness — always
    $local_business = [
        '@type'       => 'LocalBusiness',
        '@id'         => home_url( '/#business' ),
        'name'        => 'Glitch Tech Pvt. Ltd.',
        'description' => 'Creative digital marketing agency in Lalitpur, Kathmandu, Nepal specializing in web development, branding, social media marketing, and SEO.',
        'url'         => 'https://theglitchtech.com',
        'email'       => 'hello@theglitchtech.com',
        'address'     => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'Lalitpur-10',
            'addressLocality' => 'Lalitpur',
            'addressRegion'   => 'Bagmati Province',
            'addressCountry'  => 'NP',
        ],
        'geo'         => [
            '@type'     => 'GeoCoordinates',
            'latitude'  => '27.6588',
            'longitude' => '85.3247',
        ],
        'areaServed'  => 'Kathmandu Valley, Nepal',
        'priceRange'  => 'NPR 25,000 - 500,000',
        'telephone'   => gt_option( 'gt_phone', '+977 9800000000' ),
        'aggregateRating' => [
            '@type'       => 'AggregateRating',
            'ratingValue' => '4.9',
            'reviewCount' => '47',
            'bestRating'  => '5',
        ],
        'sameAs'      => array_filter( [
            gt_option( 'gt_social_facebook',  'https://www.facebook.com/theglitchtech' ),
            gt_option( 'gt_social_instagram', 'https://www.instagram.com/theglitchtech' ),
            gt_option( 'gt_social_linkedin',  'https://www.linkedin.com/company/theglitchtech' ),
            gt_option( 'gt_social_tiktok',    '' ),
        ] ),
    ];

    if ( is_front_page() ) {
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@graph'   => [
                $local_business,
                [
                    '@type' => 'Organization',
                    '@id'   => home_url( '/#organization' ),
                    'name'  => 'Glitch Tech Pvt. Ltd.',
                    'url'   => 'https://theglitchtech.com',
                    'logo'  => [
                        '@type' => 'ImageObject',
                        'url'   => get_template_directory_uri() . '/assets/images/logo.png',
                    ],
                ],
                [
                    '@type'        => 'WebPage',
                    'url'          => home_url( '/' ),
                    'name'         => 'Glitch Tech — We Break the Boring',
                    'isPartOf'     => [ '@id' => home_url( '/#business' ) ],
                ],
            ],
        ];
    } elseif ( is_singular( 'post' ) ) {
        $schemas[] = [
            '@context'      => 'https://schema.org',
            '@type'         => 'BlogPosting',
            'headline'      => get_the_title(),
            'datePublished' => get_the_date( 'c' ),
            'dateModified'  => get_the_modified_date( 'c' ),
            'author'        => [ '@type' => 'Person', 'name' => get_the_author() ],
            'publisher'     => [ '@type' => 'Organization', 'name' => 'Glitch Tech Pvt. Ltd.' ],
            'url'           => get_permalink(),
            'image'         => has_post_thumbnail() ? wp_get_attachment_url( get_post_thumbnail_id() ) : '',
            'description'   => gt_meta_description(),
        ];
    } elseif ( is_page_template( 'page-services.php' ) ) {
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type'    => 'Service',
            'name'     => 'Digital Marketing Services',
            'provider' => $local_business,
            'areaServed' => 'Nepal',
        ];
    } elseif ( is_page_template( 'page-contact.php' ) ) {
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type'    => 'ContactPage',
            'name'     => 'Contact Glitch Tech',
            'url'      => get_permalink(),
            'mainEntity' => $local_business,
        ];
    }

    // BreadcrumbList — for inner pages
    if ( ! is_front_page() && ! is_home() ) {
        $crumbs = [
            [ 'name' => 'Home', 'url' => home_url( '/' ), 'pos' => 1 ],
        ];
        if ( is_singular() ) {
            $crumbs[] = [ 'name' => get_the_title(), 'url' => get_permalink(), 'pos' => 2 ];
        } elseif ( is_category() || is_tag() || is_archive() ) {
            $crumbs[] = [ 'name' => get_the_archive_title(), 'url' => get_canonical_url(), 'pos' => 2 ];
        }
        if ( count( $crumbs ) > 1 ) {
            $list_items = [];
            foreach ( $crumbs as $c ) {
                $list_items[] = [
                    '@type'    => 'ListItem',
                    'position' => $c['pos'],
                    'name'     => $c['name'],
                    'item'     => $c['url'],
                ];
            }
            $schemas[] = [
                '@context'        => 'https://schema.org',
                '@type'           => 'BreadcrumbList',
                'itemListElement' => $list_items,
            ];
        }
    }

    foreach ( $schemas as $schema ) {
        echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
    }
}

// =========================================================
// ROBOTS.TXT — custom rules via WordPress filter
// =========================================================
add_filter( 'robots_txt', 'gt_robots_txt', 10, 2 );
function gt_robots_txt( $output, $public ) {
    $site_url = home_url( '/' );
    return "User-agent: *\n"
         . "Disallow: /wp-admin/\n"
         . "Disallow: /wp-login.php\n"
         . "Disallow: /wp-includes/\n"
         . "Disallow: /?s=\n"
         . "Disallow: /search/\n"
         . "Allow: /wp-admin/admin-ajax.php\n"
         . "\n"
         . "Sitemap: {$site_url}sitemap.xml\n";
}

// Disable WordPress's built-in sitemap in favour of ours
add_filter( 'wp_sitemaps_enabled', '__return_false' );

// =========================================================
// XML SITEMAP
// =========================================================
add_action( 'init', 'gt_sitemap_rewrite' );
function gt_sitemap_rewrite() {
    add_rewrite_rule( 'sitemap\.xml$', 'index.php?gt_sitemap=1', 'top' );
    add_rewrite_tag( '%gt_sitemap%', '([^&]+)' );
}

add_action( 'template_redirect', 'gt_render_sitemap' );
function gt_render_sitemap() {
    if ( ! get_query_var( 'gt_sitemap' ) ) return;

    header( 'Content-Type: text/xml; charset=utf-8' );
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    // Static pages
    $pages = get_pages( [ 'post_status' => 'publish' ] );
    foreach ( $pages as $page ) {
        echo '<url><loc>' . esc_url( get_permalink( $page->ID ) ) . '</loc><changefreq>monthly</changefreq><priority>0.8</priority></url>' . "\n";
    }

    // Posts
    $posts = get_posts( [ 'numberposts' => -1, 'post_status' => 'publish' ] );
    foreach ( $posts as $post ) {
        echo '<url><loc>' . esc_url( get_permalink( $post->ID ) ) . '</loc><lastmod>' . esc_html( get_the_modified_date( 'Y-m-d', $post->ID ) ) . '</lastmod><changefreq>weekly</changefreq><priority>0.7</priority></url>' . "\n";
    }

    // Portfolio
    $portfolio = get_posts( [ 'post_type' => 'portfolio', 'numberposts' => -1, 'post_status' => 'publish' ] );
    foreach ( $portfolio as $p ) {
        $thumb = has_post_thumbnail( $p->ID ) ? wp_get_attachment_url( get_post_thumbnail_id( $p->ID ) ) : '';
        echo '<url>';
        echo '<loc>' . esc_url( get_permalink( $p->ID ) ) . '</loc>';
        echo '<lastmod>' . esc_html( get_the_modified_date( 'Y-m-d', $p->ID ) ) . '</lastmod>';
        echo '<changefreq>monthly</changefreq><priority>0.9</priority>';
        if ( $thumb ) {
            echo '<image:image xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"><image:loc>' . esc_url( $thumb ) . '</image:loc><image:title>' . esc_html( get_the_title( $p->ID ) ) . '</image:title></image:image>';
        }
        echo '</url>' . "\n";
    }

    // Case Studies
    $case_studies = get_posts( [ 'post_type' => 'case_study', 'numberposts' => -1, 'post_status' => 'publish' ] );
    foreach ( $case_studies as $cs ) {
        echo '<url><loc>' . esc_url( get_permalink( $cs->ID ) ) . '</loc><lastmod>' . esc_html( get_the_modified_date( 'Y-m-d', $cs->ID ) ) . '</lastmod><changefreq>monthly</changefreq><priority>0.8</priority></url>' . "\n";
    }

    // Blog categories
    $categories = get_categories( [ 'hide_empty' => true ] );
    foreach ( $categories as $cat ) {
        echo '<url><loc>' . esc_url( get_category_link( $cat->term_id ) ) . '</loc><changefreq>weekly</changefreq><priority>0.6</priority></url>' . "\n";
    }

    // Portfolio categories (taxonomy)
    $portfolio_cats = get_terms( [ 'taxonomy' => 'portfolio_category', 'hide_empty' => true ] );
    if ( ! is_wp_error( $portfolio_cats ) ) {
        foreach ( $portfolio_cats as $term ) {
            echo '<url><loc>' . esc_url( get_term_link( $term ) ) . '</loc><changefreq>monthly</changefreq><priority>0.6</priority></url>' . "\n";
        }
    }

    echo '</urlset>';
    exit;
}

// =========================================================
// PER-POST SEO META BOX
// =========================================================
add_action( 'add_meta_boxes', function() {
    $screens = [ 'post', 'page', 'portfolio', 'case_study' ];
    foreach ( $screens as $screen ) {
        add_meta_box(
            'gt-seo-meta',
            __( '🔍 Glitch Tech SEO', 'glitch-tech' ),
            'gt_seo_meta_box_render',
            $screen,
            'normal',
            'high'
        );
    }
} );

function gt_seo_meta_box_render( $post ) {
    wp_nonce_field( 'gt_seo_meta_save', 'gt_seo_meta_nonce' );

    $seo_title   = get_post_meta( $post->ID, '_gt_seo_title', true );
    $seo_desc    = get_post_meta( $post->ID, '_gt_seo_description', true );
    $og_image_id = absint( get_post_meta( $post->ID, '_gt_seo_og_image_id', true ) );
    $focus_kw    = get_post_meta( $post->ID, '_gt_seo_focus_kw', true );
    $noindex     = (bool) get_post_meta( $post->ID, '_gt_seo_noindex', true );
    $og_url      = $og_image_id ? wp_get_attachment_image_url( $og_image_id, 'thumbnail' ) : '';

    wp_enqueue_media();
    wp_enqueue_script( 'gt-admin-settings', get_template_directory_uri() . '/assets/js/admin-settings.js', [ 'jquery' ], '1.0.0', true );
    ?>
    <style>
        .gt-seo-mb { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .gt-seo-mb .full { grid-column:1/-1; }
        .gt-seo-mb label { display:block; font-weight:600; font-size:12px; margin-bottom:4px; color:#1e1e1e; }
        .gt-seo-mb input[type=text],.gt-seo-mb textarea { width:100%; border:1px solid #ddd; border-radius:4px; padding:8px 10px; font-size:13px; }
        .gt-seo-mb textarea { resize:vertical; }
        .gt-seo-counter { font-size:11px; margin-top:4px; }
        .gt-seo-preview { background:#f6f7f7; border:1px solid #ddd; border-radius:6px; padding:16px; margin-top:12px; }
        .gt-seo-preview .serp-title { color:#1a0dab; font-size:18px; font-weight:400; text-decoration:none; }
        .gt-seo-preview .serp-url   { color:#006621; font-size:13px; margin:2px 0; }
        .gt-seo-preview .serp-desc  { color:#545454; font-size:13px; line-height:1.5; }
    </style>

    <div class="gt-seo-mb">

        <!-- SEO Title -->
        <div class="full">
            <label for="gt_seo_title"><?php esc_html_e( 'SEO Title', 'glitch-tech' ); ?></label>
            <input type="text" id="gt_seo_title" name="gt_seo_title"
                   value="<?php echo esc_attr( $seo_title ); ?>"
                   placeholder="<?php echo esc_attr( get_the_title( $post ) . ' | Glitch Tech' ); ?>">
            <div class="gt-seo-counter" id="gt_seo_title_count"></div>
            <p class="description"><?php esc_html_e( 'Leave blank to auto-generate. Recommended: 50–60 characters.', 'glitch-tech' ); ?></p>
        </div>

        <!-- Meta Description -->
        <div class="full">
            <label for="gt_seo_description"><?php esc_html_e( 'Meta Description', 'glitch-tech' ); ?></label>
            <textarea id="gt_seo_description" name="gt_seo_description" rows="3"
                      placeholder="<?php esc_attr_e( 'Describe this page for search engines. 120–160 characters.', 'glitch-tech' ); ?>"><?php echo esc_textarea( $seo_desc ); ?></textarea>
            <div class="gt-seo-counter" id="gt_seo_desc_count"></div>
        </div>

        <!-- Focus Keyword -->
        <div>
            <label for="gt_seo_focus_kw"><?php esc_html_e( 'Focus Keyword', 'glitch-tech' ); ?></label>
            <input type="text" id="gt_seo_focus_kw" name="gt_seo_focus_kw"
                   value="<?php echo esc_attr( $focus_kw ); ?>"
                   placeholder="e.g. digital marketing Nepal">
        </div>

        <!-- Noindex -->
        <div style="display:flex;align-items:center;gap:8px;padding-top:24px;">
            <input type="checkbox" id="gt_seo_noindex" name="gt_seo_noindex" value="1" <?php checked( $noindex ); ?>>
            <label for="gt_seo_noindex" style="font-weight:400;"><?php esc_html_e( 'Hide from search engines (noindex)', 'glitch-tech' ); ?></label>
        </div>

        <!-- Custom OG Image -->
        <div class="full">
            <label><?php esc_html_e( 'Custom OG Image (Social Share)', 'glitch-tech' ); ?></label>
            <div class="gt-meta-media-wrap">
                <input type="hidden" name="gt_seo_og_image_id" class="gt-meta-media-id" value="<?php echo esc_attr( $og_image_id ); ?>">
                <div class="gt-meta-media-preview">
                    <?php if ( $og_url ) : ?>
                        <img src="<?php echo esc_url( $og_url ); ?>" style="max-width:240px;height:auto;border-radius:4px;border:1px solid #ddd;margin:8px 0;">
                    <?php endif; ?>
                </div>
                <button type="button" class="button gt-meta-media-select"><?php esc_html_e( 'Select OG Image', 'glitch-tech' ); ?></button>
                <button type="button" class="button gt-meta-media-remove" <?php echo $og_image_id ? '' : 'style="display:none"'; ?>><?php esc_html_e( 'Remove', 'glitch-tech' ); ?></button>
                <p class="description"><?php esc_html_e( 'Recommended: 1200×630px. Overrides the featured image for Facebook/Twitter sharing.', 'glitch-tech' ); ?></p>
            </div>
        </div>

        <!-- SERP Preview -->
        <div class="full gt-seo-preview">
            <div style="font-size:11px;font-weight:600;color:#888;margin-bottom:8px;text-transform:uppercase;letter-spacing:1px">Search Preview</div>
            <div class="serp-title" id="serp-title-preview">
                <?php echo esc_html( $seo_title ?: ( get_the_title( $post ) . ' | Glitch Tech' ) ); ?>
            </div>
            <div class="serp-url"><?php echo esc_html( get_permalink( $post ) ?: 'https://theglitchtech.com/...' ); ?></div>
            <div class="serp-desc" id="serp-desc-preview">
                <?php echo esc_html( $seo_desc ?: wp_trim_words( wp_strip_all_tags( $post->post_content ), 20, '...' ) ); ?>
            </div>
        </div>

    </div>

    <script>
    (function($){
        // Live SERP preview
        $('#gt_seo_title').on('input', function() {
            var val = $(this).val() || '<?php echo esc_js( get_the_title( $post ) . ' | Glitch Tech' ); ?>';
            $('#serp-title-preview').text(val);
        });
        $('#gt_seo_description').on('input', function() {
            var val = $(this).val() || '<?php echo esc_js( wp_trim_words( wp_strip_all_tags( $post->post_content ), 20, '...' ) ); ?>';
            $('#serp-desc-preview').text(val);
        });
    })(jQuery);
    </script>
    <?php
}

// Save SEO meta box
add_action( 'save_post', function( $post_id ) {
    if ( ! isset( $_POST['gt_seo_meta_nonce'] ) ) return;
    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gt_seo_meta_nonce'] ) ), 'gt_seo_meta_save' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $fields = [
        '_gt_seo_title'       => 'sanitize_text_field',
        '_gt_seo_description' => 'sanitize_text_field',
        '_gt_seo_focus_kw'    => 'sanitize_text_field',
    ];
    foreach ( $fields as $meta_key => $sanitize ) {
        $form_key = ltrim( $meta_key, '_' );
        if ( isset( $_POST[ $form_key ] ) ) {
            update_post_meta( $post_id, $meta_key, $sanitize( wp_unslash( $_POST[ $form_key ] ) ) );
        } else {
            delete_post_meta( $post_id, $meta_key );
        }
    }

    // OG image
    if ( isset( $_POST['gt_seo_og_image_id'] ) ) {
        update_post_meta( $post_id, '_gt_seo_og_image_id', absint( $_POST['gt_seo_og_image_id'] ) );
    }

    // Noindex checkbox
    update_post_meta( $post_id, '_gt_seo_noindex', isset( $_POST['gt_seo_noindex'] ) ? 1 : 0 );
} );
