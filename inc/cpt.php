<?php
/**
 * Glitch Tech — Custom Post Types & Taxonomies
 * Registers: portfolio, case_study, team_member, testimonial
 * Taxonomies: portfolio_category, industry
 *
 * @package GlitchTech
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// =========================================================
// PORTFOLIO CPT
// =========================================================
function gt_register_portfolio_cpt() {
    $labels = [
        'name'               => __( 'Portfolio',         'glitch-tech' ),
        'singular_name'      => __( 'Project',           'glitch-tech' ),
        'add_new'            => __( 'Add New Project',   'glitch-tech' ),
        'add_new_item'       => __( 'Add New Project',   'glitch-tech' ),
        'edit_item'          => __( 'Edit Project',      'glitch-tech' ),
        'new_item'           => __( 'New Project',       'glitch-tech' ),
        'view_item'          => __( 'View Project',      'glitch-tech' ),
        'search_items'       => __( 'Search Projects',   'glitch-tech' ),
        'not_found'          => __( 'No projects found', 'glitch-tech' ),
        'menu_name'          => __( 'Portfolio',         'glitch-tech' ),
        'all_items'          => __( 'All Projects',      'glitch-tech' ),
    ];
    register_post_type( 'portfolio', [
        'labels'      => $labels,
        'public'      => true,
        'has_archive' => true,
        'rewrite'     => [ 'slug' => 'work' ],
        'supports'    => [ 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ],
        'menu_icon'   => 'dashicons-portfolio',
        'show_in_rest'=> true,
    ] );
}
add_action( 'init', 'gt_register_portfolio_cpt' );

// =========================================================
// CASE STUDY CPT
// =========================================================
function gt_register_case_study_cpt() {
    $labels = [
        'name'          => __( 'Case Studies',           'glitch-tech' ),
        'singular_name' => __( 'Case Study',             'glitch-tech' ),
        'add_new'       => __( 'Add New Case Study',     'glitch-tech' ),
        'edit_item'     => __( 'Edit Case Study',        'glitch-tech' ),
        'menu_name'     => __( 'Case Studies',           'glitch-tech' ),
        'all_items'     => __( 'All Case Studies',       'glitch-tech' ),
    ];
    register_post_type( 'case_study', [
        'labels'      => $labels,
        'public'      => true,
        'has_archive' => true,
        'rewrite'     => [ 'slug' => 'case-studies' ],
        'supports'    => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
        'menu_icon'   => 'dashicons-analytics',
        'show_in_rest'=> true,
    ] );
}
add_action( 'init', 'gt_register_case_study_cpt' );

// =========================================================
// TEAM MEMBER CPT
// =========================================================
function gt_register_team_cpt() {
    $labels = [
        'name'          => __( 'Team',            'glitch-tech' ),
        'singular_name' => __( 'Team Member',     'glitch-tech' ),
        'add_new'       => __( 'Add Team Member', 'glitch-tech' ),
        'edit_item'     => __( 'Edit Member',     'glitch-tech' ),
        'menu_name'     => __( 'Team',            'glitch-tech' ),
    ];
    register_post_type( 'team_member', [
        'labels'      => $labels,
        'public'      => true,
        'has_archive' => false,
        'supports'    => [ 'title', 'thumbnail', 'editor' ],
        'menu_icon'   => 'dashicons-groups',
        'show_in_rest'=> true,
    ] );
}
add_action( 'init', 'gt_register_team_cpt' );

// =========================================================
// TESTIMONIAL CPT
// =========================================================
function gt_register_testimonial_cpt() {
    $labels = [
        'name'          => __( 'Testimonials',      'glitch-tech' ),
        'singular_name' => __( 'Testimonial',       'glitch-tech' ),
        'add_new'       => __( 'Add Testimonial',   'glitch-tech' ),
        'edit_item'     => __( 'Edit Testimonial',  'glitch-tech' ),
        'menu_name'     => __( 'Testimonials',      'glitch-tech' ),
    ];
    register_post_type( 'testimonial', [
        'labels'      => $labels,
        'public'      => true,
        'has_archive' => false,
        'supports'    => [ 'title', 'editor' ],
        'menu_icon'   => 'dashicons-format-quote',
        'show_in_rest'=> true,
    ] );
}
add_action( 'init', 'gt_register_testimonial_cpt' );

// =========================================================
// TAXONOMIES
// =========================================================
function gt_register_taxonomies() {
    // Portfolio Category
    register_taxonomy( 'portfolio_category', 'portfolio', [
        'labels'       => [
            'name'          => __( 'Project Categories', 'glitch-tech' ),
            'singular_name' => __( 'Project Category',  'glitch-tech' ),
            'all_items'     => __( 'All Categories',     'glitch-tech' ),
        ],
        'hierarchical' => true,
        'rewrite'      => [ 'slug' => 'work-category' ],
        'show_in_rest' => true,
    ] );

    // Industry (for Case Studies)
    register_taxonomy( 'industry', 'case_study', [
        'labels'       => [
            'name'          => __( 'Industries',  'glitch-tech' ),
            'singular_name' => __( 'Industry',    'glitch-tech' ),
            'all_items'     => __( 'All Industries', 'glitch-tech' ),
        ],
        'hierarchical' => true,
        'rewrite'      => [ 'slug' => 'industry' ],
        'show_in_rest' => true,
    ] );
}
add_action( 'init', 'gt_register_taxonomies' );

// =========================================================
// META BOXES — Custom fields for all CPTs
// =========================================================
function gt_register_meta_boxes() {
    // Portfolio fields
    add_meta_box( 'gt-portfolio-meta', __( 'Project Details', 'glitch-tech' ), 'gt_portfolio_meta_box', 'portfolio', 'normal', 'high' );
    // Case Study fields
    add_meta_box( 'gt-case-study-meta', __( 'Case Study Details', 'glitch-tech' ), 'gt_case_study_meta_box', 'case_study', 'normal', 'high' );
    // Team Member fields
    add_meta_box( 'gt-team-meta', __( 'Team Member Details', 'glitch-tech' ), 'gt_team_meta_box', 'team_member', 'normal', 'high' );
    // Testimonial fields
    add_meta_box( 'gt-testimonial-meta', __( 'Testimonial Details', 'glitch-tech' ), 'gt_testimonial_meta_box', 'testimonial', 'normal', 'high' );
    // Service page meta (for pages using service template)
    add_meta_box( 'gt-service-meta', __( 'Service Page Details', 'glitch-tech' ), 'gt_service_meta_box', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'gt_register_meta_boxes' );

// --- Portfolio Meta Box ---
function gt_portfolio_meta_box( $post ) {
    wp_nonce_field( 'gt_portfolio_save', 'gt_portfolio_nonce' );
    $fields = [
        'client_name'   => __( 'Client Name', 'glitch-tech' ),
        'project_url'   => __( 'Project URL', 'glitch-tech' ),
        'services_used' => __( 'Services Used (comma-separated)', 'glitch-tech' ),
        'year_completed'=> __( 'Year Completed', 'glitch-tech' ),
        'challenge'     => __( 'Challenge', 'glitch-tech' ),
        'solution'      => __( 'Solution', 'glitch-tech' ),
        'results'       => __( 'Results', 'glitch-tech' ),
    ];
    gt_render_meta_fields( $post->ID, $fields );
}

// --- Case Study Meta Box ---
function gt_case_study_meta_box( $post ) {
    wp_nonce_field( 'gt_case_study_save', 'gt_case_study_nonce' );
    $fields = [
        'client'           => __( 'Client', 'glitch-tech' ),
        'industry'         => __( 'Industry', 'glitch-tech' ),
        'challenge'        => __( 'Challenge', 'glitch-tech' ),
        'solution'         => __( 'Solution', 'glitch-tech' ),
        'results_headline' => __( 'Results Headline', 'glitch-tech' ),
        'results_stats'    => __( 'Results Stats (JSON)', 'glitch-tech' ),
    ];
    gt_render_meta_fields( $post->ID, $fields );
}

// --- Team Member Meta Box ---
function gt_team_meta_box( $post ) {
    wp_nonce_field( 'gt_team_save', 'gt_team_nonce' );
    $fields = [
        'role'         => __( 'Role / Title', 'glitch-tech' ),
        'linkedin_url' => __( 'LinkedIn URL', 'glitch-tech' ),
        'twitter_url'  => __( 'Twitter URL', 'glitch-tech' ),
        'bio_short'    => __( 'Short Bio', 'glitch-tech' ),
    ];
    gt_render_meta_fields( $post->ID, $fields );
}

// --- Testimonial Meta Box ---
function gt_testimonial_meta_box( $post ) {
    wp_nonce_field( 'gt_testimonial_save', 'gt_testimonial_nonce' );
    $fields = [
        'client_name'     => __( 'Client Name', 'glitch-tech' ),
        'company'         => __( 'Company', 'glitch-tech' ),
        'role'            => __( 'Role / Title', 'glitch-tech' ),
        'rating'          => __( 'Rating (1–5)', 'glitch-tech' ),
        'client_image_url'=> __( 'Client Image URL', 'glitch-tech' ),
        'video_url'       => __( 'Video Testimonial URL (YouTube/Vimeo embed)', 'glitch-tech' ),
    ];
    gt_render_meta_fields( $post->ID, $fields );
}

// --- Service Page Meta Box ---
function gt_service_meta_box( $post ) {
    // Only show for pages using the service template
    $template = get_post_meta( $post->ID, '_wp_page_template', true );
    if ( 'single-service.php' !== $template && 'page-services.php' !== $template ) {
        echo '<p style="color:#888;font-size:13px;">' . esc_html__( 'Assign the "Service Detail" page template to enable these fields.', 'glitch-tech' ) . '</p>';
        return;
    }
    wp_nonce_field( 'gt_service_save', 'gt_service_nonce' );
    $fields = [
        'service_icon'   => __( 'Service Icon (SVG/emoji)', 'glitch-tech' ),
        'service_tagline'=> __( 'Service Tagline', 'glitch-tech' ),
        'service_process'=> __( 'Process Steps (JSON: [{"step":"01","title":"...","desc":"..."}])', 'glitch-tech' ),
        'service_pricing'=> __( 'Pricing Tiers (JSON: [{"name":"...","price":"...","features":[]}])', 'glitch-tech' ),
        'service_faq'    => __( 'FAQs (JSON: [{"q":"...","a":"..."}])', 'glitch-tech' ),
    ];
    gt_render_meta_fields( $post->ID, $fields );
}

// Shared helper to render branded meta fields
function gt_render_meta_fields( $post_id, $fields ) {
    echo '<div style="font-family: -apple-system, BlinkMacSystemFont, sans-serif; padding: 8px 0;">';
    foreach ( $fields as $key => $label ) {
        $value = get_post_meta( $post_id, '_gt_' . $key, true );
        $long  = in_array( $key, [ 'challenge', 'solution', 'results', 'results_stats', 'bio_short', 'service_process', 'service_pricing', 'service_faq', 'goals', 'target_audience' ], true );
        echo '<div style="margin-bottom: 16px;">';
        echo '<label style="display:block;font-weight:600;margin-bottom:6px;font-size:13px;color:#1e1e1e">' . esc_html( $label ) . '</label>';
        if ( $long ) {
            echo '<textarea name="gt_' . esc_attr( $key ) . '" rows="3" style="width:100%;padding:8px 12px;border:1px solid #ddd;border-radius:4px;font-size:13px;resize:vertical">' . esc_textarea( $value ) . '</textarea>';
        } else {
            echo '<input type="text" name="gt_' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" style="width:100%;padding:8px 12px;border:1px solid #ddd;border-radius:4px;font-size:13px">';
        }
        echo '</div>';
    }
    echo '</div>';
}

// =========================================================
// SAVE META BOXES
// =========================================================
function gt_save_meta( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $all_fields = [
        // Portfolio
        'client_name', 'project_url', 'services_used', 'year_completed', 'challenge', 'solution', 'results',
        // Case Study extras
        'industry', 'results_headline', 'results_stats',
        // Team
        'role', 'linkedin_url', 'twitter_url', 'bio_short',
        // Testimonial
        'company', 'rating', 'client_image_url', 'video_url',
        // Service page
        'service_icon', 'service_tagline',
        // shared
        'client', 'client_name_t',
    ];

    foreach ( $all_fields as $field ) {
        $key = 'gt_' . $field;
        if ( isset( $_POST[ $key ] ) ) {
            update_post_meta( $post_id, '_gt_' . $field, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
        }
    }
    // Long text fields (JSON + textarea)
    foreach ( [ 'challenge', 'solution', 'results', 'results_stats', 'bio_short', 'service_process', 'service_pricing', 'service_faq', 'goals', 'target_audience' ] as $field ) {
        $key = 'gt_' . $field;
        if ( isset( $_POST[ $key ] ) ) {
            update_post_meta( $post_id, '_gt_' . $field, wp_kses_post( wp_unslash( $_POST[ $key ] ) ) );
        }
    }
}
add_action( 'save_post', 'gt_save_meta' );
