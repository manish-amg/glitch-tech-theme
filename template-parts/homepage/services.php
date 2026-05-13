<?php
/**
 * Glitch Tech — Homepage Services Section
 * All content editable via Settings → Glitch Tech Settings → Services tab.
 * Automatically pulls from pages using the Service Detail template if available,
 * otherwise falls back to the manually configured service cards.
 *
 * @package GlitchTech
 */

$section_tag = gt_option( 'gt_services_tag',      '// What We Do' );
$heading1    = gt_option( 'gt_services_heading1',  __( 'Services Built for', 'glitch-tech' ) );
$heading2    = gt_option( 'gt_services_heading2',  __( 'Real Results',       'glitch-tech' ) );
$intro       = gt_option( 'gt_services_intro',     __( "From strategy to execution — every service designed to grow your business in Nepal's competitive digital market.", 'glitch-tech' ) );
$all_url     = gt_option( 'gt_services_url',       home_url( '/services/' ) );

// --- Try to pull from Service pages (pages with single-service.php template) ---
$service_pages = get_posts( [
    'post_type'              => 'page',
    'posts_per_page'         => 6,
    'post_status'            => 'publish',
    'orderby'                => 'menu_order',
    'order'                  => 'ASC',
    'meta_key'               => '_wp_page_template',
    'meta_value'             => 'single-service.php',
    'no_found_rows'          => true,
    'update_post_meta_cache' => false,
    'update_post_term_cache' => false,
] );

if ( ! empty( $service_pages ) ) {
    // Build from actual service pages
    $services = [];
    $nums     = [ '01', '02', '03', '04', '05', '06' ];
    foreach ( $service_pages as $idx => $sp ) {
        $icon = get_post_meta( $sp->ID, '_gt_service_icon', true ) ?: 'digital';
        $services[] = [
            'num'   => $nums[ $idx ] ?? '0' . ( $idx + 1 ),
            'icon'  => $icon,
            'title' => get_the_title( $sp ),
            'desc'  => get_the_excerpt( $sp ),
            'url'   => get_permalink( $sp ),
        ];
    }
} else {
    // Fall back to manually configured service cards from Theme Options
    $default_services = [
        1 => [ 'digital', __( 'Digital Marketing',       'glitch-tech' ), __( 'Data-driven campaigns that put your brand in front of the right people, at the right time.', 'glitch-tech' ) ],
        2 => [ 'code',    __( 'Web Development',         'glitch-tech' ), __( "Custom websites and web apps built fast, secure, and optimized for Nepal's digital landscape.", 'glitch-tech' ) ],
        3 => [ 'brand',   __( 'Brand Identity & Design', 'glitch-tech' ), __( 'Logos, visual systems, and brand guidelines that make you impossible to ignore.', 'glitch-tech' ) ],
        4 => [ 'social',  __( 'Social Media Marketing',  'glitch-tech' ), __( 'Content, strategy, and community management across Facebook, Instagram, TikTok, and LinkedIn.', 'glitch-tech' ) ],
        5 => [ 'ads',     __( 'Meta & Google Ads',       'glitch-tech' ), __( 'ROI-focused paid advertising — every rupee tracked, every conversion counted.', 'glitch-tech' ) ],
        6 => [ 'seo',     __( 'SEO & Analytics',         'glitch-tech' ), __( 'Rank higher, get found faster. We optimize for Google Nepal and beyond.', 'glitch-tech' ) ],
    ];
    $nums     = [ '01', '02', '03', '04', '05', '06' ];
    $services = [];
    for ( $i = 1; $i <= 6; $i++ ) {
        $d       = $default_services[ $i ];
        $icon    = gt_option( 'gt_service_' . $i . '_icon',  $d[0] );
        $title   = gt_option( 'gt_service_' . $i . '_title', $d[1] );
        $desc    = gt_option( 'gt_service_' . $i . '_desc',  $d[2] );
        $svc_url = gt_option( 'gt_service_' . $i . '_url',   $all_url );
        if ( $title ) {
            $services[] = [
                'num'   => $nums[ $i - 1 ],
                'icon'  => $icon,
                'title' => $title,
                'desc'  => $desc,
                'url'   => $svc_url,
            ];
        }
    }
}

if ( empty( $services ) ) return;
?>

<section class="gt-section gt-bg-dark" id="services">
    <div class="gt-container">

        <!-- Section header -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:flex-end;margin-bottom:64px" class="gt-reveal">
            <div>
                <?php gt_section_tag( $section_tag ); ?>
                <h2 class="gt-h2 gt-section-heading">
                    <?php echo esc_html( $heading1 ); ?><br>
                    <em style="font-style:normal;color:var(--gt-red)"><?php echo esc_html( $heading2 ); ?></em>
                </h2>
            </div>
            <div>
                <?php if ( $intro ) : ?>
                    <p class="gt-body-lg" style="color:var(--gt-gray-400);margin-bottom:24px">
                        <?php echo esc_html( $intro ); ?>
                    </p>
                <?php endif; ?>
                <?php if ( $all_url ) : ?>
                    <a href="<?php echo esc_url( $all_url ); ?>" class="gt-btn gt-btn-ghost gt-magnetic">
                        <?php esc_html_e( 'All Services →', 'glitch-tech' ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Services grid -->
        <div class="gt-services-grid" data-stagger>
            <?php foreach ( $services as $service ) : ?>
                <div class="gt-service-item gt-glitch-border">
                    <div class="gt-service-num"><?php echo esc_html( $service['num'] ); ?></div>
                    <div class="gt-service-icon">
                        <?php echo gt_icon( $service['icon'], 48 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </div>
                    <h3 class="gt-service-title"><?php echo esc_html( $service['title'] ); ?></h3>
                    <?php if ( $service['desc'] ) : ?>
                        <p class="gt-service-desc"><?php echo esc_html( $service['desc'] ); ?></p>
                    <?php endif; ?>
                    <?php if ( $service['url'] ) : ?>
                        <a href="<?php echo esc_url( $service['url'] ); ?>" class="gt-service-arrow">
                            <?php esc_html_e( 'Learn more →', 'glitch-tech' ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
