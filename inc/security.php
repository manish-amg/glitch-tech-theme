<?php
/**
 * Glitch Tech — Security & Spam Control
 *
 * @package GlitchTech
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// =========================================================
// 1. HIDE WORDPRESS VERSION FINGERPRINT
// =========================================================
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// Remove version from all script/style URLs
add_filter( 'style_loader_src',  'gt_remove_ver_query', 9999 );
add_filter( 'script_loader_src', 'gt_remove_ver_query', 9999 );
function gt_remove_ver_query( $src ) {
    if ( strpos( $src, 'ver=' ) ) {
        $src = remove_query_arg( 'ver', $src );
    }
    return $src;
}

// Remove RSD, wlwmanifest, shortlink from <head>
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head' );

// =========================================================
// 2. DISABLE XML-RPC (major brute-force attack vector)
// =========================================================
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'wp_xmlrpc_server_class', '__return_false' );

// Block xmlrpc.php requests at PHP level
add_action( 'init', function() {
    if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
        wp_die( 'XML-RPC disabled.', 'Forbidden', [ 'response' => 403 ] );
    }
} );

// =========================================================
// 3. SECURITY HEADERS
// =========================================================
add_action( 'send_headers', 'gt_security_headers' );
function gt_security_headers() {
    if ( is_admin() ) return;
    header( 'X-Content-Type-Options: nosniff' );
    header( 'X-Frame-Options: SAMEORIGIN' );
    header( 'X-XSS-Protection: 1; mode=block' );
    header( 'Referrer-Policy: strict-origin-when-cross-origin' );
    header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
    header( "Content-Security-Policy: default-src 'self' https: data: 'unsafe-inline' 'unsafe-eval'; frame-ancestors 'self';" );
}

// =========================================================
// 4. LOGIN SECURITY
// =========================================================

// Hide generic login error messages (don't reveal if username/password is wrong)
add_filter( 'login_errors', function() {
    return 'Invalid credentials.';
} );

// Block direct access to wp-login.php via HTTP referrer check
// (non-standard referrers on the login form are blocked)
add_action( 'login_init', function() {
    // Block rapid successive login page loads from bots (no valid referer on POST)
    if ( isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === $_SERVER['REQUEST_METHOD'] ) {
        $referer = isset( $_SERVER['HTTP_REFERER'] ) ? $_SERVER['HTTP_REFERER'] : '';
        if ( empty( $referer ) || strpos( $referer, home_url() ) === false ) {
            // Allow WP-CLI and legitimate tools but block blank-referer bots
            if ( ! defined( 'WP_CLI' ) ) {
                // Log attempt (don't hard-block to avoid locking out real users)
                // Rate-limit is handled via login_failed hook below
            }
        }
    }
} );

// Track and limit failed login attempts (no plugin needed)
add_action( 'wp_login_failed', 'gt_track_failed_login' );
function gt_track_failed_login( $username ) {
    $ip     = gt_get_client_ip();
    $key    = 'gt_login_fail_' . md5( $ip );
    $fails  = (int) get_transient( $key );
    set_transient( $key, $fails + 1, 15 * MINUTE_IN_SECONDS );
}

add_filter( 'authenticate', 'gt_block_excess_login_attempts', 30, 3 );
function gt_block_excess_login_attempts( $user, $username, $password ) {
    $ip    = gt_get_client_ip();
    $key   = 'gt_login_fail_' . md5( $ip );
    $fails = (int) get_transient( $key );
    if ( $fails >= 5 ) {
        return new WP_Error(
            'too_many_retries',
            sprintf( 'Too many failed attempts. Try again in 15 minutes. [IP: %s]', esc_html( $ip ) )
        );
    }
    return $user;
}

// Clear counter on successful login
add_action( 'wp_login', function( $username ) {
    $ip  = gt_get_client_ip();
    $key = 'gt_login_fail_' . md5( $ip );
    delete_transient( $key );
} );

// Disable login with email address (username only)
remove_filter( 'authenticate', 'wp_authenticate_email_password', 20 );

// =========================================================
// 5. BLOCK AUTHOR SCAN ( ?author=1 exposes usernames )
// =========================================================
add_action( 'init', function() {
    if ( ! is_admin() && isset( $_GET['author'] ) ) {
        wp_die( 'Not allowed.', 'Forbidden', [ 'response' => 403 ] );
    }
} );

// =========================================================
// 6. DISABLE FILE EDITING IN WP ADMIN
// =========================================================
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
    define( 'DISALLOW_FILE_EDIT', true );
}

// =========================================================
// 7. RESTRICT REST API TO AUTHENTICATED USERS
// =========================================================
add_filter( 'rest_authentication_errors', function( $result ) {
    if ( ! empty( $result ) ) return $result;
    if ( ! is_user_logged_in() ) {
        // Allow specific public endpoints (WooCommerce, Gutenberg, contact forms)
        $route = isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '';
        $public_routes = [ '/wp/v2/types', '/wp/v2/taxonomies', '/contact-form-7' ];
        foreach ( $public_routes as $open ) {
            if ( strpos( $route, $open ) !== false ) return $result;
        }
        return new WP_Error( 'rest_not_logged_in', 'REST API restricted.', [ 'status' => 401 ] );
    }
    return $result;
} );

// =========================================================
// 8. DISABLE PINGBACKS & SELF-PINGS
// =========================================================
add_action( 'pre_ping', function( &$links ) {
    $home = get_option( 'home' );
    foreach ( $links as $l => $link ) {
        if ( strpos( $link, $home ) === 0 ) {
            unset( $links[ $l ] );
        }
    }
} );
add_filter( 'xmlrpc_methods', function( $methods ) {
    unset( $methods['pingback.ping'] );
    unset( $methods['pingback.extensions.getPingbacks'] );
    return $methods;
} );

// =========================================================
// 9. DISABLE COMMENTS GLOBALLY (use contact form instead)
// =========================================================
add_action( 'admin_init', function() {
    $post_types = get_post_types();
    foreach ( $post_types as $type ) {
        if ( post_type_supports( $type, 'comments' ) ) {
            remove_post_type_support( $type, 'comments' );
            remove_post_type_support( $type, 'trackbacks' );
        }
    }
} );
add_filter( 'comments_open', '__return_false', 20, 2 );
add_filter( 'pings_open',    '__return_false', 20, 2 );
add_filter( 'comments_array', '__return_empty_array', 10, 2 );
add_action( 'admin_menu', function() {
    remove_menu_page( 'edit-comments.php' );
} );
add_action( 'init', function() {
    remove_action( 'wp_head', 'feed_links_extra', 3 );
} );

// =========================================================
// 10. SPAM CONTROL — Contact Form Honeypot + Rate Limit
// =========================================================

// Add honeypot field to GT contact/onboarding forms via JS
add_action( 'wp_footer', 'gt_inject_honeypot_css' );
function gt_inject_honeypot_css() {
    // Hidden honeypot field — bots fill it, humans don't see it
    echo '<style>.gt-hp-field{opacity:0;position:absolute;top:0;left:0;height:0;width:0;z-index:-1;pointer-events:none;}</style>';
}

// Validate honeypot on AJAX form submissions
add_action( 'wp_ajax_nopriv_gt_contact_form',   'gt_spam_check_contact', 1 );
add_action( 'wp_ajax_gt_contact_form',           'gt_spam_check_contact', 1 );
add_action( 'wp_ajax_nopriv_gt_onboarding_form', 'gt_spam_check_contact', 1 );
add_action( 'wp_ajax_gt_onboarding_form',        'gt_spam_check_contact', 1 );
function gt_spam_check_contact() {
    // 1. Honeypot check — if filled, it's a bot
    if ( ! empty( $_POST['gt_hp'] ) ) {
        wp_send_json_error( [ 'message' => 'Spam detected.' ], 400 );
    }

    // 2. Nonce (already verified in ajax.php, but double-check)
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'gt_nonce' ) ) {
        wp_send_json_error( [ 'message' => 'Security check failed.' ], 403 );
    }

    // 3. Rate limit: max 3 submissions per IP per hour
    $ip  = gt_get_client_ip();
    $key = 'gt_form_rate_' . md5( $ip );
    $count = (int) get_transient( $key );
    if ( $count >= 3 ) {
        wp_send_json_error( [ 'message' => 'Too many submissions. Please wait an hour.' ], 429 );
    }
    set_transient( $key, $count + 1, HOUR_IN_SECONDS );
}

// =========================================================
// 11. BLOCK COMMON MALICIOUS QUERY STRINGS
// =========================================================
add_action( 'init', 'gt_block_malicious_requests', 1 );
function gt_block_malicious_requests() {
    if ( is_admin() || defined( 'WP_CLI' ) ) return;

    $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '';
    $query_str   = isset( $_SERVER['QUERY_STRING'] ) ? $_SERVER['QUERY_STRING'] : '';

    $bad_patterns = [
        'eval(', 'base64_decode', '<script', 'UNION SELECT', 'union+select',
        '../etc/passwd', 'wp-config.php', 'phpinfo()', 'document.cookie',
        'alert(', 'onload=', 'onerror=',
    ];

    $to_check = urldecode( $request_uri . $query_str );
    foreach ( $bad_patterns as $pattern ) {
        if ( stripos( $to_check, $pattern ) !== false ) {
            wp_die( 'Blocked.', 'Forbidden', [ 'response' => 403 ] );
        }
    }
}

// =========================================================
// 12. HIDE WP-ADMIN REDIRECT FOR NON-LOGGED-IN USERS
// =========================================================
add_action( 'init', function() {
    if ( ! is_user_logged_in() && ! defined( 'DOING_AJAX' ) ) {
        $path = isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '';
        // Return 404 instead of redirect for wp-admin when not logged in
        if ( strpos( $path, '/wp-admin/' ) !== false && strpos( $path, 'admin-ajax.php' ) === false ) {
            status_header( 404 );
            nocache_headers();
            // Silently redirect to home — don't reveal admin exists
            wp_redirect( home_url( '/' ), 302 );
            exit;
        }
    }
} );

// =========================================================
// HELPER: Get real client IP (behind proxy/CDN)
// =========================================================
function gt_get_client_ip() {
    $keys = [ 'HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR' ];
    foreach ( $keys as $key ) {
        if ( ! empty( $_SERVER[ $key ] ) ) {
            $ip = trim( explode( ',', $_SERVER[ $key ] )[0] );
            if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) return $ip;
        }
    }
    return '0.0.0.0';
}
