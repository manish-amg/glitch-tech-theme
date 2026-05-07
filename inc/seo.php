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
// TITLE TAG
// =========================================================
add_filter( 'pre_get_document_title', 'gt_seo_title' );
function gt_seo_title( $title ) {
    $suffix = ' | Glitch Tech — Digital Marketing Agency Nepal';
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
// META DESCRIPTION
// =========================================================
function gt_meta_description() {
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
    if ( is_singular() && has_post_thumbnail() ) {
        $img = wp_get_attachment_image_src( get_post_thumbnail_id(), 'gt-hero' );
        return $img ? $img[0] : '';
    }
    return get_template_directory_uri() . '/assets/images/og-default.jpg';
}

// =========================================================
// ROBOTS META
// =========================================================
function gt_robots_meta() {
    if ( is_search() || is_404() || ( is_archive() && ! have_posts() ) ) {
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
        'sameAs'      => [
            'https://www.facebook.com/theglitchtech',
            'https://www.instagram.com/theglitchtech',
            'https://www.linkedin.com/company/theglitchtech',
        ],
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

    foreach ( $schemas as $schema ) {
        echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
    }
}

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
    $portfolio = get_posts( [ 'post_type' => 'portfolio', 'numberposts' => -1 ] );
    foreach ( $portfolio as $p ) {
        echo '<url><loc>' . esc_url( get_permalink( $p->ID ) ) . '</loc><changefreq>monthly</changefreq><priority>0.9</priority></url>' . "\n";
    }

    // Case Studies
    $case_studies = get_posts( [ 'post_type' => 'case_study', 'numberposts' => -1 ] );
    foreach ( $case_studies as $cs ) {
        echo '<url><loc>' . esc_url( get_permalink( $cs->ID ) ) . '</loc><changefreq>monthly</changefreq><priority>0.8</priority></url>' . "\n";
    }

    echo '</urlset>';
    exit;
}
