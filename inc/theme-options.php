<?php
/**
 * Glitch Tech — Theme Options (WordPress Settings API)
 * Fully dynamic: every homepage section, footer, and SEO field is editable here.
 *
 * @package GlitchTech
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// =========================================================
// HELPER — gt_option()
// =========================================================
function gt_option( $key, $default = '' ) {
    $val = get_option( $key );
    return ( $val !== false && $val !== '' ) ? $val : $default;
}

// =========================================================
// REGISTER ALL SETTINGS
// =========================================================
function gt_register_settings() {

    $text_fields = [
        // Contact
        'gt_phone', 'gt_whatsapp', 'gt_email', 'gt_address_1', 'gt_address_2', 'gt_maps_url',
        // Social
        'gt_social_facebook', 'gt_social_instagram', 'gt_social_linkedin',
        'gt_social_tiktok', 'gt_social_youtube',
        // Hero
        'gt_hero_tag', 'gt_hero_line1', 'gt_hero_line2', 'gt_hero_subtext',
        'gt_hero_cta1_text', 'gt_hero_cta1_url', 'gt_hero_cta2_text', 'gt_hero_cta2_url',
        'gt_hero_trust_1', 'gt_hero_trust_2', 'gt_hero_trust_3',
        // Stats
        'gt_stat_1_num', 'gt_stat_1_suffix', 'gt_stat_1_label',
        'gt_stat_2_num', 'gt_stat_2_suffix', 'gt_stat_2_label',
        'gt_stat_3_num', 'gt_stat_3_suffix', 'gt_stat_3_label',
        'gt_stat_4_num', 'gt_stat_4_suffix', 'gt_stat_4_label',
        // Services section
        'gt_services_tag', 'gt_services_heading1', 'gt_services_heading2',
        'gt_services_intro', 'gt_services_url',
        // Individual services (6)
        'gt_service_1_icon', 'gt_service_1_title', 'gt_service_1_desc', 'gt_service_1_url',
        'gt_service_2_icon', 'gt_service_2_title', 'gt_service_2_desc', 'gt_service_2_url',
        'gt_service_3_icon', 'gt_service_3_title', 'gt_service_3_desc', 'gt_service_3_url',
        'gt_service_4_icon', 'gt_service_4_title', 'gt_service_4_desc', 'gt_service_4_url',
        'gt_service_5_icon', 'gt_service_5_title', 'gt_service_5_desc', 'gt_service_5_url',
        'gt_service_6_icon', 'gt_service_6_title', 'gt_service_6_desc', 'gt_service_6_url',
        // Process section
        'gt_process_tag', 'gt_process_heading1', 'gt_process_heading2',
        'gt_process_1_num', 'gt_process_1_title', 'gt_process_1_desc',
        'gt_process_2_num', 'gt_process_2_title', 'gt_process_2_desc',
        'gt_process_3_num', 'gt_process_3_title', 'gt_process_3_desc',
        'gt_process_4_num', 'gt_process_4_title', 'gt_process_4_desc',
        'gt_process_5_num', 'gt_process_5_title', 'gt_process_5_desc',
        // Portfolio section
        'gt_portfolio_section_tag', 'gt_portfolio_section_heading1', 'gt_portfolio_section_heading2',
        'gt_portfolio_section_count',
        // Testimonials section
        'gt_testimonials_tag', 'gt_testimonials_heading1', 'gt_testimonials_heading2',
        // CTA section
        'gt_cta_tag', 'gt_cta_headline1', 'gt_cta_headline2', 'gt_cta_subtext',
        'gt_cta_trust_1', 'gt_cta_trust_2', 'gt_cta_trust_3',
        'gt_cta_btn1_text', 'gt_cta_btn1_url', 'gt_cta_btn2_text', 'gt_cta_btn2_url',
        // Blog
        'gt_blog_section_tag', 'gt_blog_intro',
        // About page — hero
        'gt_about_tag', 'gt_about_h1_line1', 'gt_about_h1_line2', 'gt_about_founded',
        // About page — mission section
        'gt_about_mission_tag', 'gt_about_mission_h2',
        'gt_about_mission_cta_text', 'gt_about_mission_cta_url',
        // About page — team section
        'gt_about_team_tag', 'gt_about_team_h2',
        // About page — values (4)
        'gt_about_value_1_icon', 'gt_about_value_1_title', 'gt_about_value_1_desc',
        'gt_about_value_2_icon', 'gt_about_value_2_title', 'gt_about_value_2_desc',
        'gt_about_value_3_icon', 'gt_about_value_3_title', 'gt_about_value_3_desc',
        'gt_about_value_4_icon', 'gt_about_value_4_title', 'gt_about_value_4_desc',
        // SEO / Analytics
        'gt_ga_id', 'gt_gsc_meta',
    ];

    foreach ( $text_fields as $field ) {
        register_setting( 'gt_options_group', $field, 'sanitize_text_field' );
    }

    // Textarea fields
    foreach ( [ 'gt_hero_subtext', 'gt_services_intro', 'gt_cta_subtext', 'gt_blog_intro',
                'gt_about_tagline', 'gt_about_mission_p1', 'gt_about_mission_p2',
                'gt_footer_tagline' ] as $f ) {
        register_setting( 'gt_options_group', $f, 'sanitize_textarea_field' );
    }

    // Integer / attachment ID fields
    foreach ( [ 'gt_og_image_id', 'gt_hero_bg_id', 'gt_about_team_photo_id' ] as $f ) {
        register_setting( 'gt_options_group', $f, 'absint' );
    }
}
add_action( 'admin_init', 'gt_register_settings' );

// =========================================================
// MENU PAGE
// =========================================================
function gt_add_options_page() {
    add_options_page(
        __( 'Glitch Tech Settings', 'glitch-tech' ),
        __( 'Glitch Tech Settings', 'glitch-tech' ),
        'manage_options',
        'glitch-tech-settings',
        'gt_render_options_page'
    );
}
add_action( 'admin_menu', 'gt_add_options_page' );

// =========================================================
// ENQUEUE WP MEDIA + SETTINGS PAGE SCRIPTS
// =========================================================
add_action( 'admin_enqueue_scripts', function( $hook ) {
    if ( 'settings_page_glitch-tech-settings' !== $hook ) return;
    wp_enqueue_media();
    wp_enqueue_script( 'gt-admin-settings', get_template_directory_uri() . '/assets/js/admin-settings.js', [ 'jquery' ], '1.0.0', true );
} );

// =========================================================
// GA4 OUTPUT
// =========================================================
function gt_output_ga4() {
    $ga_id = gt_option( 'gt_ga_id' );
    if ( ! $ga_id ) return;
    ?>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga_id ); ?>"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '<?php echo esc_js( $ga_id ); ?>');
    </script>
    <?php
}
add_action( 'wp_head', 'gt_output_ga4' );

// =========================================================
// GOOGLE SEARCH CONSOLE META
// =========================================================
function gt_output_gsc_meta() {
    $meta = gt_option( 'gt_gsc_meta' );
    if ( $meta ) {
        echo '<meta name="google-site-verification" content="' . esc_attr( $meta ) . '">' . "\n";
    }
}
add_action( 'wp_head', 'gt_output_gsc_meta' );

// =========================================================
// HELPERS FOR SETTINGS PAGE RENDERING
// =========================================================

/** Render a standard text input row */
function gt_settings_text( $label, $key, $type = 'text', $placeholder = '', $desc = '' ) {
    $val = gt_option( $key );
    echo '<tr>';
    echo '<th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th>';
    echo '<td>';
    echo '<input type="' . esc_attr( $type ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '" class="regular-text" placeholder="' . esc_attr( $placeholder ) . '">';
    if ( $desc ) echo '<p class="description">' . esc_html( $desc ) . '</p>';
    echo '</td></tr>';
}

/** Render a textarea row */
function gt_settings_textarea( $label, $key, $rows = 3, $desc = '' ) {
    $val = gt_option( $key );
    echo '<tr>';
    echo '<th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th>';
    echo '<td>';
    echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="' . (int) $rows . '" class="large-text">' . esc_textarea( $val ) . '</textarea>';
    if ( $desc ) echo '<p class="description">' . esc_html( $desc ) . '</p>';
    echo '</td></tr>';
}

/** Render a media picker row */
function gt_settings_media( $label, $key, $desc = '' ) {
    $id  = absint( gt_option( $key ) );
    $url = $id ? wp_get_attachment_image_url( $id, 'thumbnail' ) : '';
    echo '<tr>';
    echo '<th scope="row"><label for="' . esc_attr( $key ) . '_btn">' . esc_html( $label ) . '</label></th>';
    echo '<td>';
    echo '<div class="gt-media-picker" data-key="' . esc_attr( $key ) . '">';
    echo '<input type="hidden" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $id ) . '" class="gt-media-id">';
    echo '<div class="gt-media-preview" style="margin-bottom:8px;">';
    if ( $url ) {
        echo '<img src="' . esc_url( $url ) . '" style="max-width:200px;height:auto;border-radius:4px;border:1px solid #ddd;">';
    }
    echo '</div>';
    echo '<button type="button" id="' . esc_attr( $key ) . '_btn" class="button gt-media-select">' . esc_html__( 'Select Image', 'glitch-tech' ) . '</button>';
    if ( $id ) {
        echo ' <button type="button" class="button gt-media-remove">' . esc_html__( 'Remove', 'glitch-tech' ) . '</button>';
    }
    if ( $desc ) echo '<p class="description">' . esc_html( $desc ) . '</p>';
    echo '</div>';
    echo '</td></tr>';
}

// =========================================================
// SETTINGS PAGE RENDER
// =========================================================
function gt_render_options_page() {
    if ( ! current_user_can( 'manage_options' ) ) return;

    $active_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'general';

    $tabs = [
        'general'      => __( '🏢 General', 'glitch-tech' ),
        'homepage'     => __( '🏠 Homepage', 'glitch-tech' ),
        'services'     => __( '⚙️ Services', 'glitch-tech' ),
        'process'      => __( '📋 Process', 'glitch-tech' ),
        'cta'          => __( '🎯 CTA Section', 'glitch-tech' ),
        'about'        => __( 'ℹ️ About Page', 'glitch-tech' ),
        'seo'          => __( '🔍 SEO & Analytics', 'glitch-tech' ),
    ];
    ?>
    <div class="wrap">
        <h1 style="display:flex;align-items:center;gap:12px;">
            <span style="background:#FF3B3B;color:#fff;padding:4px 10px;border-radius:4px;font-size:13px;font-weight:700;letter-spacing:1px;">GT</span>
            <?php esc_html_e( 'Glitch Tech Settings', 'glitch-tech' ); ?>
        </h1>

        <!-- Tab Navigation -->
        <nav class="nav-tab-wrapper" style="margin-bottom:0">
            <?php foreach ( $tabs as $tab => $label ) : ?>
                <a href="<?php echo esc_url( admin_url( 'options-general.php?page=glitch-tech-settings&tab=' . $tab ) ); ?>"
                   class="nav-tab <?php echo $active_tab === $tab ? 'nav-tab-active' : ''; ?>">
                    <?php echo esc_html( $label ); ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <form method="post" action="options.php" style="background:#fff;border:1px solid #c3c4c7;border-top:none;padding:24px;margin-top:0;border-radius:0 0 4px 4px;">
            <?php settings_fields( 'gt_options_group' ); ?>

            <?php if ( 'general' === $active_tab ) : ?>

                <h2><?php esc_html_e( 'Contact Information', 'glitch-tech' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php
                    gt_settings_text( 'Email Address', 'gt_email', 'email', 'hello@theglitchtech.com', 'Primary contact email displayed in the footer.' );
                    gt_settings_text( 'Phone Number', 'gt_phone', 'text', '+977 9800000000', 'Shown in footer and client confirmation emails.' );
                    gt_settings_text( 'WhatsApp Number', 'gt_whatsapp', 'text', '9779800000000', 'Digits only with country code (e.g. 9779812345678). Enables the floating WhatsApp button.' );
                    gt_settings_text( 'Address Line 1', 'gt_address_1', 'text', 'Lalitpur-10, Kathmandu Valley, Nepal' );
                    gt_settings_text( 'Address Line 2', 'gt_address_2', 'text', '' );
                    gt_settings_text( 'Google Maps Embed URL', 'gt_maps_url', 'url', 'https://www.google.com/maps/embed?...' );
                    ?>
                </table>

                <h2><?php esc_html_e( 'Social Media Links', 'glitch-tech' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php
                    gt_settings_text( 'Facebook URL',  'gt_social_facebook',  'url', 'https://facebook.com/...' );
                    gt_settings_text( 'Instagram URL', 'gt_social_instagram', 'url', 'https://instagram.com/...' );
                    gt_settings_text( 'LinkedIn URL',  'gt_social_linkedin',  'url', 'https://linkedin.com/company/...' );
                    gt_settings_text( 'TikTok URL',    'gt_social_tiktok',    'url', 'https://tiktok.com/@...' );
                    gt_settings_text( 'YouTube URL',   'gt_social_youtube',   'url', 'https://youtube.com/@...' );
                    ?>
                </table>

                <h2><?php esc_html_e( 'Footer', 'glitch-tech' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php gt_settings_textarea( 'Footer Tagline', 'gt_footer_tagline', 2, 'Short brand description shown below the logo in the footer.' ); ?>
                </table>

                <h2><?php esc_html_e( 'Blog', 'glitch-tech' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php
                    gt_settings_text( 'Blog Section Tag', 'gt_blog_section_tag', 'text', '// Insights & Ideas' );
                    gt_settings_textarea( 'Blog Intro Text', 'gt_blog_intro', 2, 'Shown on the blog archive page.' );
                    ?>
                </table>

                <p class="description">
                    <?php
                    printf(
                        /* translators: %s: URL to About tab */
                        esc_html__( 'About page content (hero, mission, values, team headings) is managed in the %s tab.', 'glitch-tech' ),
                        '<a href="' . esc_url( admin_url( 'options-general.php?page=glitch-tech-settings&tab=about' ) ) . '">' . esc_html__( 'ℹ️ About Page', 'glitch-tech' ) . '</a>'
                    );
                    ?>
                </p>

            <?php elseif ( 'homepage' === $active_tab ) : ?>

                <h2><?php esc_html_e( 'Hero Section', 'glitch-tech' ); ?></h2>
                <p class="description" style="margin-bottom:16px"><?php esc_html_e( 'Controls the full-screen hero on the homepage.', 'glitch-tech' ); ?></p>
                <table class="form-table" role="presentation">
                    <?php
                    gt_settings_media( 'Hero Background Image', 'gt_hero_bg_id', 'Recommended: 1920×1080px WebP. If empty, the animated grid background is used.' );
                    gt_settings_text( 'Tag Line', 'gt_hero_tag', 'text', 'Kathmandu\'s Creative Agency', 'Small text above the headline.' );
                    gt_settings_text( 'Headline Line 1', 'gt_hero_line1', 'text', 'We Break', 'First line of the hero headline.' );
                    gt_settings_text( 'Headline Line 2 (Red)', 'gt_hero_line2', 'text', 'the Boring.', 'Second line — displayed in red with glitch effect.' );
                    gt_settings_textarea( 'Subheadline', 'gt_hero_subtext', 2, 'The paragraph below the headline.' );
                    gt_settings_text( 'CTA Button 1 Text', 'gt_hero_cta1_text', 'text', 'See Our Work' );
                    gt_settings_text( 'CTA Button 1 URL', 'gt_hero_cta1_url', 'url', '/work/' );
                    gt_settings_text( 'CTA Button 2 Text', 'gt_hero_cta2_text', 'text', 'Start a Project' );
                    gt_settings_text( 'CTA Button 2 URL', 'gt_hero_cta2_url', 'url', '/contact/' );
                    gt_settings_text( 'Trust Signal 1', 'gt_hero_trust_1', 'text', '50+ Clients', 'Small trust signal shown below the CTAs.' );
                    gt_settings_text( 'Trust Signal 2', 'gt_hero_trust_2', 'text', '120+ Projects' );
                    gt_settings_text( 'Trust Signal 3', 'gt_hero_trust_3', 'text', 'Based in Lalitpur' );
                    ?>
                </table>

                <h2><?php esc_html_e( 'Stats Section', 'glitch-tech' ); ?></h2>
                <p class="description" style="margin-bottom:16px"><?php esc_html_e( 'The animated counter numbers shown in the stats bar.', 'glitch-tech' ); ?></p>
                <table class="form-table" role="presentation">
                    <?php
                    for ( $i = 1; $i <= 4; $i++ ) :
                        $defaults = [
                            1 => [ '50', '+', 'Clients Served' ],
                            2 => [ '120', '+', 'Projects Delivered' ],
                            3 => [ '3', '+', 'Years of Glitch' ],
                            4 => [ '98', '%', 'Client Satisfaction' ],
                        ];
                        $d = $defaults[ $i ];
                    ?>
                    <tr>
                        <th scope="row"><?php echo esc_html( sprintf( __( 'Stat %d', 'glitch-tech' ), $i ) ); ?></th>
                        <td>
                            <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
                                <div>
                                    <label style="display:block;font-size:11px;color:#666;margin-bottom:4px"><?php esc_html_e( 'Number', 'glitch-tech' ); ?></label>
                                    <input type="text" name="gt_stat_<?php echo $i; ?>_num" value="<?php echo esc_attr( gt_option( 'gt_stat_' . $i . '_num', $d[0] ) ); ?>" style="width:80px" placeholder="<?php echo esc_attr( $d[0] ); ?>">
                                </div>
                                <div>
                                    <label style="display:block;font-size:11px;color:#666;margin-bottom:4px"><?php esc_html_e( 'Suffix', 'glitch-tech' ); ?></label>
                                    <input type="text" name="gt_stat_<?php echo $i; ?>_suffix" value="<?php echo esc_attr( gt_option( 'gt_stat_' . $i . '_suffix', $d[1] ) ); ?>" style="width:60px" placeholder="+">
                                </div>
                                <div style="flex:1;min-width:160px;">
                                    <label style="display:block;font-size:11px;color:#666;margin-bottom:4px"><?php esc_html_e( 'Label', 'glitch-tech' ); ?></label>
                                    <input type="text" name="gt_stat_<?php echo $i; ?>_label" value="<?php echo esc_attr( gt_option( 'gt_stat_' . $i . '_label', $d[2] ) ); ?>" class="regular-text" placeholder="<?php echo esc_attr( $d[2] ); ?>">
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endfor; ?>
                </table>

                <h2><?php esc_html_e( 'Portfolio Section', 'glitch-tech' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php
                    gt_settings_text( 'Section Tag', 'gt_portfolio_section_tag', 'text', '// Selected Work' );
                    gt_settings_text( 'Heading Line 1', 'gt_portfolio_section_heading1', 'text', 'We Build Things' );
                    gt_settings_text( 'Heading Line 2 (Accent)', 'gt_portfolio_section_heading2', 'text', 'That Matter' );
                    gt_settings_text( 'Items to Show', 'gt_portfolio_section_count', 'number', '6', 'Number of portfolio items to display. Default: 6.' );
                    ?>
                </table>

                <h2><?php esc_html_e( 'Testimonials Section', 'glitch-tech' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php
                    gt_settings_text( 'Section Tag', 'gt_testimonials_tag', 'text', '// Client Stories' );
                    gt_settings_text( 'Heading Line 1', 'gt_testimonials_heading1', 'text', 'What Our Clients' );
                    gt_settings_text( 'Heading Line 2 (Accent)', 'gt_testimonials_heading2', 'text', 'Actually Say' );
                    ?>
                </table>

            <?php elseif ( 'services' === $active_tab ) : ?>

                <h2><?php esc_html_e( 'Services Section Header', 'glitch-tech' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php
                    gt_settings_text( 'Section Tag', 'gt_services_tag', 'text', '// What We Do' );
                    gt_settings_text( 'Heading Line 1', 'gt_services_heading1', 'text', 'Services Built for' );
                    gt_settings_text( 'Heading Line 2 (Red)', 'gt_services_heading2', 'text', 'Real Results' );
                    gt_settings_textarea( 'Intro Text', 'gt_services_intro', 2, 'Shown beside the heading.' );
                    gt_settings_text( '"All Services" Button URL', 'gt_services_url', 'url', '/services/' );
                    ?>
                </table>

                <h2><?php esc_html_e( 'Individual Services (Homepage Grid)', 'glitch-tech' ); ?></h2>
                <p class="description" style="margin-bottom:16px">
                    <?php esc_html_e( 'Edit each service card displayed on the homepage. Leave URL blank to use /services/ by default. Icon is a keyword: digital, code, brand, social, ads, seo.', 'glitch-tech' ); ?>
                </p>
                <?php
                $default_services = [
                    1 => [ 'digital', 'Digital Marketing',       'Data-driven campaigns that put your brand in front of the right people, at the right time.',                   '/services/' ],
                    2 => [ 'code',    'Web Development',         'Custom websites and web apps built fast, secure, and optimized for Nepal\'s digital landscape.',                '/services/' ],
                    3 => [ 'brand',   'Brand Identity & Design', 'Logos, visual systems, and brand guidelines that make you impossible to ignore.',                              '/services/' ],
                    4 => [ 'social',  'Social Media Marketing',  'Content, strategy, and community management across Facebook, Instagram, TikTok, and LinkedIn.',                '/services/' ],
                    5 => [ 'ads',     'Meta & Google Ads',       'ROI-focused paid advertising — every rupee tracked, every conversion counted.',                                '/services/' ],
                    6 => [ 'seo',     'SEO & Analytics',         'Rank higher, get found faster. We optimize for Google Nepal and beyond.',                                      '/services/' ],
                ];
                for ( $i = 1; $i <= 6; $i++ ) :
                    $d = $default_services[ $i ];
                    echo '<h3 style="margin:24px 0 8px;padding-top:16px;border-top:1px solid #eee">' . esc_html( sprintf( __( 'Service %d', 'glitch-tech' ), $i ) ) . '</h3>';
                    echo '<table class="form-table" role="presentation" style="margin-top:0">';
                    gt_settings_text( sprintf( __( 'Service %d Icon', 'glitch-tech' ), $i ), 'gt_service_' . $i . '_icon', 'text', $d[0] );
                    gt_settings_text( sprintf( __( 'Service %d Title', 'glitch-tech' ), $i ), 'gt_service_' . $i . '_title', 'text', $d[1] );
                    gt_settings_textarea( sprintf( __( 'Service %d Description', 'glitch-tech' ), $i ), 'gt_service_' . $i . '_desc', 2 );
                    gt_settings_text( sprintf( __( 'Service %d URL', 'glitch-tech' ), $i ), 'gt_service_' . $i . '_url', 'url', $d[3] );
                    echo '</table>';
                endfor;

            elseif ( 'process' === $active_tab ) : ?>

                <h2><?php esc_html_e( 'Process Section Header', 'glitch-tech' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php
                    gt_settings_text( 'Section Tag', 'gt_process_tag', 'text', '// How We Work' );
                    gt_settings_text( 'Heading Line 1', 'gt_process_heading1', 'text', 'Our Process,' );
                    gt_settings_text( 'Heading Line 2 (Red)', 'gt_process_heading2', 'text', 'Your Results' );
                    ?>
                </table>

                <h2><?php esc_html_e( 'Process Steps (up to 5)', 'glitch-tech' ); ?></h2>
                <?php
                $default_steps = [
                    1 => [ '01', 'Discover', 'Deep research into your market, audience, and goals.' ],
                    2 => [ '02', 'Design',   'Visual direction that sets you apart from your competitors.' ],
                    3 => [ '03', 'Build',    'Development and integration with precision and speed.' ],
                    4 => [ '04', 'Launch',   'Full QA testing, performance audit, and go-live.' ],
                    5 => [ '05', 'Grow',     'Ongoing optimization, reporting, and scaling.' ],
                ];
                for ( $i = 1; $i <= 5; $i++ ) :
                    $d = $default_steps[ $i ];
                    echo '<h3 style="margin:24px 0 8px;padding-top:16px;border-top:1px solid #eee">' . esc_html( sprintf( __( 'Step %d', 'glitch-tech' ), $i ) ) . '</h3>';
                    echo '<table class="form-table" role="presentation" style="margin-top:0">';
                    gt_settings_text( sprintf( __( 'Step %d Number', 'glitch-tech' ), $i ), 'gt_process_' . $i . '_num', 'text', $d[0] );
                    gt_settings_text( sprintf( __( 'Step %d Title', 'glitch-tech' ), $i ), 'gt_process_' . $i . '_title', 'text', $d[1] );
                    gt_settings_textarea( sprintf( __( 'Step %d Description', 'glitch-tech' ), $i ), 'gt_process_' . $i . '_desc', 2 );
                    echo '</table>';
                endfor;

            elseif ( 'cta' === $active_tab ) : ?>

                <h2><?php esc_html_e( 'CTA Section (Bottom of Homepage)', 'glitch-tech' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php
                    gt_settings_text( 'Section Tag', 'gt_cta_tag', 'text', 'Ready to Break the Boring?' );
                    gt_settings_text( 'Headline Line 1', 'gt_cta_headline1', 'text', "Let's Build Something" );
                    gt_settings_text( 'Headline Line 2 (Red, Glitch Effect)', 'gt_cta_headline2', 'text', 'Unforgettable.' );
                    gt_settings_textarea( 'Subtext', 'gt_cta_subtext', 2 );
                    gt_settings_text( 'Trust Signal 1', 'gt_cta_trust_1', 'text', 'No lock-in contracts' );
                    gt_settings_text( 'Trust Signal 2', 'gt_cta_trust_2', 'text', 'Response within 24hrs' );
                    gt_settings_text( 'Trust Signal 3', 'gt_cta_trust_3', 'text', 'Based in Kathmandu' );
                    gt_settings_text( 'Button 1 Text', 'gt_cta_btn1_text', 'text', 'Start a Project →' );
                    gt_settings_text( 'Button 1 URL', 'gt_cta_btn1_url', 'url', '/contact/' );
                    gt_settings_text( 'Button 2 Text', 'gt_cta_btn2_text', 'text', 'View Our Work' );
                    gt_settings_text( 'Button 2 URL', 'gt_cta_btn2_url', 'url', '/work/' );
                    ?>
                </table>

            <?php elseif ( 'about' === $active_tab ) : ?>

                <h2><?php esc_html_e( 'About Page — Hero Section', 'glitch-tech' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php
                    gt_settings_text( 'Section Tag', 'gt_about_tag', 'text', 'Who We Are' );
                    gt_settings_text( 'Headline Line 1', 'gt_about_h1_line1', 'text', "Kathmandu's Most" );
                    gt_settings_text( 'Headline Line 2 (Red)', 'gt_about_h1_line2', 'text', 'Ambitious Agency' );
                    gt_settings_textarea( 'Hero Tagline / Intro', 'gt_about_tagline', 2, 'Short paragraph below the hero headline. Also used in schema markup.' );
                    gt_settings_text( 'Year Founded', 'gt_about_founded', 'text', '2021', 'Used in JSON-LD schema.' );
                    ?>
                </table>

                <h2><?php esc_html_e( 'Mission Section', 'glitch-tech' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php
                    gt_settings_text( 'Section Tag', 'gt_about_mission_tag', 'text', 'Our Mission' );
                    gt_settings_text( 'Mission Heading', 'gt_about_mission_h2', 'text', "We exist to elevate Nepal's creative economy" );
                    gt_settings_textarea( 'Mission Paragraph 1', 'gt_about_mission_p1', 3 );
                    gt_settings_textarea( 'Mission Paragraph 2', 'gt_about_mission_p2', 3 );
                    gt_settings_text( 'CTA Button Text', 'gt_about_mission_cta_text', 'text', 'Work With Us →' );
                    gt_settings_text( 'CTA Button URL', 'gt_about_mission_cta_url', 'url', '/contact/' );
                    ?>
                </table>

                <h2><?php esc_html_e( 'Values (4 Cards)', 'glitch-tech' ); ?></h2>
                <p class="description" style="margin-bottom:16px"><?php esc_html_e( 'The four value cards displayed beside the mission text. Use a single emoji for the icon field.', 'glitch-tech' ); ?></p>
                <?php
                $default_values = [
                    1 => [ '⚡', 'Speed',       'We move fast. Your campaigns launch on time, every time.' ],
                    2 => [ '🎯', 'Precision',   "Every decision is data-backed. We don't guess; we measure." ],
                    3 => [ '🔥', 'Boldness',    'We challenge safe and predictable. Bold brands win.' ],
                    4 => [ '🤝', 'Partnership', 'Your success is ours. We treat your business like our own.' ],
                ];
                for ( $i = 1; $i <= 4; $i++ ) :
                    $d = $default_values[ $i ];
                    echo '<h3 style="margin:24px 0 8px;padding-top:16px;border-top:1px solid #eee">' . esc_html( sprintf( __( 'Value %d', 'glitch-tech' ), $i ) ) . '</h3>';
                    echo '<table class="form-table" role="presentation" style="margin-top:0">';
                    gt_settings_text( sprintf( __( 'Icon (emoji)', 'glitch-tech' ), $i ), 'gt_about_value_' . $i . '_icon', 'text', $d[0] );
                    gt_settings_text( sprintf( __( 'Title', 'glitch-tech' ), $i ), 'gt_about_value_' . $i . '_title', 'text', $d[1] );
                    gt_settings_text( sprintf( __( 'Description', 'glitch-tech' ), $i ), 'gt_about_value_' . $i . '_desc', 'text', $d[2] );
                    echo '</table>';
                endfor;
                ?>

                <h2><?php esc_html_e( 'Team Section Headings', 'glitch-tech' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php
                    gt_settings_text( 'Section Tag', 'gt_about_team_tag', 'text', 'The Team' );
                    gt_settings_text( 'Heading', 'gt_about_team_h2', 'text', 'Meet the People Behind the Glitch' );
                    ?>
                </table>

            <?php elseif ( 'seo' === $active_tab ) : ?>

                <h2><?php esc_html_e( 'SEO & Open Graph', 'glitch-tech' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php
                    gt_settings_media( 'Default OG Image', 'gt_og_image_id', 'Recommended: 1200×630px. Used as the default social sharing image when a page has no featured image.' );
                    ?>
                </table>

                <h2><?php esc_html_e( 'Analytics', 'glitch-tech' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php
                    gt_settings_text( 'Google Analytics 4 ID', 'gt_ga_id', 'text', 'G-XXXXXXXXXX', 'Your GA4 Measurement ID. Leave blank to disable.' );
                    gt_settings_text( 'Google Search Console Verification', 'gt_gsc_meta', 'text', 'verification-code-here', 'Only the content value from the meta tag (not the full tag).' );
                    ?>
                </table>

            <?php endif; ?>

            <?php submit_button( __( 'Save Settings', 'glitch-tech' ), 'primary', 'submit', true, [ 'style' => 'background:#FF3B3B;border-color:#cc2f2f;' ] ); ?>
        </form>
    </div>
    <?php
}
