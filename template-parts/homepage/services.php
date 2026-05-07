<?php
/**
 * Glitch Tech — Homepage Services Section
 * 6-service grid with icons, descriptions, hover effects.
 *
 * @package GlitchTech
 */

$services = [
    [
        'num'   => '01',
        'icon'  => 'digital',
        'title' => __( 'Digital Marketing', 'glitch-tech' ),
        'desc'  => __( 'Data-driven campaigns that put your brand in front of the right people, at the right time.', 'glitch-tech' ),
        'url'   => home_url( '/services/' ),
    ],
    [
        'num'   => '02',
        'icon'  => 'code',
        'title' => __( 'Web Development', 'glitch-tech' ),
        'desc'  => __( 'Custom websites and web apps built fast, secure, and optimized for Nepal\'s digital landscape.', 'glitch-tech' ),
        'url'   => home_url( '/services/' ),
    ],
    [
        'num'   => '03',
        'icon'  => 'brand',
        'title' => __( 'Brand Identity & Design', 'glitch-tech' ),
        'desc'  => __( 'Logos, visual systems, and brand guidelines that make you impossible to ignore.', 'glitch-tech' ),
        'url'   => home_url( '/services/' ),
    ],
    [
        'num'   => '04',
        'icon'  => 'social',
        'title' => __( 'Social Media Marketing', 'glitch-tech' ),
        'desc'  => __( 'Content, strategy, and community management across Facebook, Instagram, TikTok, and LinkedIn.', 'glitch-tech' ),
        'url'   => home_url( '/services/' ),
    ],
    [
        'num'   => '05',
        'icon'  => 'ads',
        'title' => __( 'Meta & Google Ads', 'glitch-tech' ),
        'desc'  => __( 'ROI-focused paid advertising — every rupee tracked, every conversion counted.', 'glitch-tech' ),
        'url'   => home_url( '/services/' ),
    ],
    [
        'num'   => '06',
        'icon'  => 'seo',
        'title' => __( 'SEO & Analytics', 'glitch-tech' ),
        'desc'  => __( 'Rank higher, get found faster. We optimize for Google Nepal and beyond.', 'glitch-tech' ),
        'url'   => home_url( '/services/' ),
    ],
];
?>

<section class="gt-section gt-bg-dark" id="services">
    <div class="gt-container">

        <!-- Section header -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:flex-end;margin-bottom:64px" class="gt-reveal">
            <div>
                <?php gt_section_tag( __( 'What We Do', 'glitch-tech' ) ); ?>
                <h2 class="gt-h2 gt-section-heading">
                    <?php esc_html_e( 'Services Built for', 'glitch-tech' ); ?><br>
                    <em style="font-style:normal;color:var(--gt-red)"><?php esc_html_e( 'Real Results', 'glitch-tech' ); ?></em>
                </h2>
            </div>
            <div>
                <p class="gt-body-lg" style="color:var(--gt-gray-400);margin-bottom:24px">
                    <?php esc_html_e( 'From strategy to execution — every service designed to grow your business in Nepal\'s competitive digital market.', 'glitch-tech' ); ?>
                </p>
                <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="gt-btn gt-btn-ghost gt-magnetic">
                    <?php esc_html_e( 'All Services →', 'glitch-tech' ); ?>
                </a>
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
                    <p class="gt-service-desc"><?php echo esc_html( $service['desc'] ); ?></p>
                    <a href="<?php echo esc_url( $service['url'] ); ?>" class="gt-service-arrow">
                        <?php esc_html_e( 'Learn more →', 'glitch-tech' ); ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
