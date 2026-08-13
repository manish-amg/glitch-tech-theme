<?php
/**
 * Glitch Tech — functions.php
 * Core theme setup, enqueues, menus, security, DB tables, and includes.
 *
 * @package GlitchTech
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// =========================================================
// THEME SETUP
// =========================================================
function gt_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'custom-header' );
    add_theme_support( 'custom-background' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    load_theme_textdomain( 'glitch-tech', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'gt_theme_setup' );

// =========================================================
// IMAGE SIZES
// =========================================================
add_image_size( 'gt-hero',      1920, 1080, true );
add_image_size( 'gt-portfolio',  800,  600, true );
add_image_size( 'gt-card',       400,  300, true );
add_image_size( 'gt-square',     400,  400, true );

// =========================================================
// ENQUEUE SCRIPTS & STYLES
// =========================================================
function gt_enqueue_assets() {
    // Lenis smooth scroll — CDN
    wp_enqueue_script( 'lenis', 'https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.42/dist/lenis.min.js', [], null, false );

    // GSAP + ScrollTrigger — CDN
    wp_enqueue_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', [], null, false );
    wp_enqueue_script( 'gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', [ 'gsap' ], null, false );

    // Theme JS — footer deferred
    wp_enqueue_script( 'gt-glitch', get_template_directory_uri() . '/assets/js/glitch.js', [], '1.0.0', true );
    wp_enqueue_script( 'gt-animations', get_template_directory_uri() . '/assets/js/animations.js', [ 'gsap', 'gsap-scrolltrigger', 'lenis' ], '1.0.0', true );
    wp_enqueue_script( 'gt-main', get_template_directory_uri() . '/assets/js/main.js', [ 'gt-animations' ], '1.0.0', true );

    // Pass AJAX URL and nonce to JS
    wp_localize_script( 'gt-main', 'gtAjax', [
        'url'   => admin_url( 'admin-ajax.php' ),
        'nonce' => wp_create_nonce( 'gt_nonce' ),
    ] );

    // CSS — registered but loaded non-blocking via style_loader_tag filter below
    wp_enqueue_style( 'gt-main',   get_template_directory_uri() . '/assets/css/main.css',   [], '1.0.0' );
    wp_enqueue_style( 'gt-glitch', get_template_directory_uri() . '/assets/css/glitch.css', [ 'gt-main' ], '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'gt_enqueue_assets' );

// =========================================================
// NAVIGATION MENUS
// =========================================================
function gt_register_menus() {
    register_nav_menus( [
        'primary'  => __( 'Primary Navigation', 'glitch-tech' ),
        'footer-1' => __( 'Footer Column 1',    'glitch-tech' ),
        'footer-2' => __( 'Footer Column 2',    'glitch-tech' ),
        'social'   => __( 'Social Links',        'glitch-tech' ),
    ] );
}
add_action( 'after_setup_theme', 'gt_register_menus' );

// =========================================================
// SECURITY HARDENING
// =========================================================
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );

// Disable REST API user enumeration for non-admins
add_filter( 'rest_endpoints', function( $endpoints ) {
    if ( ! current_user_can( 'manage_options' ) ) {
        if ( isset( $endpoints['/wp/v2/users'] ) )   unset( $endpoints['/wp/v2/users'] );
        if ( isset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] ) ) unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
    }
    return $endpoints;
} );

// =========================================================
// CUSTOM ADMIN BRANDING
// =========================================================
add_action( 'login_enqueue_scripts', function() {
    echo '<style>
        #login h1 a { background-image: url(' . esc_url( get_template_directory_uri() ) . '/assets/images/logo.png); background-size: contain; width: 200px; height: 60px; }
        body.login { background: #000; }
        #loginform { background: #111; border: 1px solid #1E1E1E; border-radius: 8px; }
        #loginform input { background: #0A0A0A; border-color: #1E1E1E; color: #fff; }
        .wp-core-ui .button-primary { background: #FF3B3B !important; border-color: #FF3B3B !important; box-shadow: none !important; }
        .wp-core-ui .button-primary:hover { background: #ff5555 !important; }
    </style>';
} );

add_action( 'admin_head', function() {
    echo '<style>
        #wpadminbar { background: #000 !important; }
        #adminmenu, #adminmenuback, #adminmenuwrap { background: #0A0A0A !important; }
        #adminmenu a { color: #888 !important; }
        #adminmenu .wp-has-current-submenu .wp-submenu-head, #adminmenu .current a { color: #fff !important; }
    </style>';
} );

// =========================================================
// DATABASE TABLES — created on theme activation
// =========================================================
add_action( 'after_switch_theme', 'gt_create_tables' );
function gt_create_tables() {
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();

    // Leads from contact form
    $wpdb->query( "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}gt_leads (
        id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name       VARCHAR(255),
        email      VARCHAR(255),
        phone      VARCHAR(50),
        company    VARCHAR(255),
        service    VARCHAR(255),
        message    TEXT,
        budget     VARCHAR(100),
        ip         VARCHAR(50),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) $charset_collate" );

    // Onboarding submissions
    $wpdb->query( "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}gt_onboarding (
        id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        business_name    VARCHAR(255),
        industry         VARCHAR(255),
        website          VARCHAR(255),
        location         VARCHAR(255),
        company_size     VARCHAR(100),
        service_required VARCHAR(255),
        goals            TEXT,
        target_audience  TEXT,
        competitors      TEXT,
        timeline         VARCHAR(100),
        brand_colors     VARCHAR(255),
        brand_voice      VARCHAR(255),
        reference_sites  TEXT,
        budget           VARCHAR(100),
        how_found        VARCHAR(255),
        agreed           TINYINT(1) DEFAULT 0,
        status           VARCHAR(50) DEFAULT 'new',
        created_at       DATETIME DEFAULT CURRENT_TIMESTAMP
    ) $charset_collate" );
}

// =========================================================
// WIDGET AREAS
// =========================================================
function gt_register_sidebars() {
    register_sidebar( [
        'name'          => __( 'Blog Sidebar', 'glitch-tech' ),
        'id'            => 'blog-sidebar',
        'before_widget' => '<div class="gt-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="gt-widget-title">',
        'after_title'   => '</h4>',
    ] );
    register_sidebar( [
        'name'          => __( 'Footer Widgets', 'glitch-tech' ),
        'id'            => 'footer-widgets',
        'before_widget' => '<div class="gt-footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="gt-footer-widget-title">',
        'after_title'   => '</h4>',
    ] );
}
add_action( 'widgets_init', 'gt_register_sidebars' );

// =========================================================
// CUSTOM EXCERPT LENGTH
// =========================================================
add_filter( 'excerpt_length', function() { return 20; } );
add_filter( 'excerpt_more', function() { return '...'; } );

// =========================================================
// READING TIME HELPER
// =========================================================
function gt_reading_time( $post_id = null ) {
    $content   = get_post_field( 'post_content', $post_id );
    $word_count = str_word_count( strip_tags( $content ) );
    $minutes   = ceil( $word_count / 200 );
    return $minutes . ' ' . __( 'min read', 'glitch-tech' );
}

// =========================================================
// EDITOR STYLE
// =========================================================
add_action( 'after_setup_theme', function() {
    add_editor_style( 'assets/css/editor-style.css' );
} );

// =========================================================
// GOOGLE FONTS PRECONNECT
// =========================================================
add_action( 'wp_head', function() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}, 1 );

// =========================================================
// DEFER GLITCH.JS AND ANIMATIONS.JS
// =========================================================
add_filter( 'script_loader_tag', function( $tag, $handle, $src ) {
    $defer = [ 'gt-glitch', 'gt-animations' ];
    if ( in_array( $handle, $defer, true ) ) {
        return str_replace( ' src=', ' defer src=', $tag );
    }
    return $tag;
}, 10, 3 );

// =========================================================
// NON-BLOCKING CSS — load main.css + glitch.css as preload
// with noscript fallback to avoid FOUC (critical CSS is inlined)
// =========================================================
add_filter( 'style_loader_tag', function( $tag, $handle, $href, $media ) {
    $preload_handles = [ 'gt-main', 'gt-glitch' ];
    if ( in_array( $handle, $preload_handles, true ) ) {
        $preload = sprintf(
            '<link rel="preload" href="%s" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">' . "\n" .
            '<noscript><link rel="stylesheet" href="%s"></noscript>' . "\n",
            esc_url( $href ),
            esc_url( $href )
        );
        return $preload;
    }
    return $tag;
}, 10, 4 );

// =========================================================
// INCLUDES
// =========================================================
require_once get_template_directory() . '/inc/security.php';
require_once get_template_directory() . '/inc/seed-content.php'; // ONE-TIME: delete after running ?gt_seed=RUN once
require_once get_template_directory() . '/inc/theme-options.php';
require_once get_template_directory() . '/inc/cpt.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/ajax.php';
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/shortcodes.php';
require_once get_template_directory() . '/inc/notifications.php';
require_once get_template_directory() . '/inc/admin.php';
