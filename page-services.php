<?php
/**
 * Glitch Tech — Services Page Template
 * Template Name: Services Page
 * Full service listing with descriptions, feature lists, and FAQ.
 *
 * @package GlitchTech
 */

get_header();

$services = [
    [
        'num'      => '01',
        'icon'     => 'digital',
        'title'    => __( 'Digital Marketing', 'glitch-tech' ),
        'desc'     => __( 'Data-driven digital marketing campaigns that deliver measurable results. We combine creative strategy with performance analytics to put your brand in front of the exact audience that converts — across search, social, email, and content channels.', 'glitch-tech' ),
        'features' => [
            __( 'Comprehensive digital marketing strategy & roadmap', 'glitch-tech' ),
            __( 'Email marketing campaigns with high open rates', 'glitch-tech' ),
            __( 'Content marketing & blog strategy for Nepal market', 'glitch-tech' ),
            __( 'Performance tracking via Google Analytics 4', 'glitch-tech' ),
            __( 'Monthly reporting with actionable insights', 'glitch-tech' ),
            __( 'A/B testing for continuous optimization', 'glitch-tech' ),
        ],
    ],
    [
        'num'      => '02',
        'icon'     => 'code',
        'title'    => __( 'Web Development', 'glitch-tech' ),
        'desc'     => __( 'Custom websites and web applications built for speed, security, and conversions. We don\'t use generic templates — every site is architected for your specific goals, optimized for Nepal\'s internet infrastructure, and designed to grow with your business.', 'glitch-tech' ),
        'features' => [
            __( 'Custom WordPress development (no page builders)', 'glitch-tech' ),
            __( 'E-commerce with WooCommerce + payment gateway integration', 'glitch-tech' ),
            __( 'Core Web Vitals optimization (LCP, FID, CLS)', 'glitch-tech' ),
            __( 'Mobile-first responsive design', 'glitch-tech' ),
            __( 'Security hardening & SSL/HTTPS setup', 'glitch-tech' ),
            __( 'Ongoing maintenance & hosting support', 'glitch-tech' ),
        ],
    ],
    [
        'num'      => '03',
        'icon'     => 'brand',
        'title'    => __( 'Brand Identity & Design', 'glitch-tech' ),
        'desc'     => __( 'Your brand is more than a logo — it\'s the entire perception your audience holds. We craft visual identities from scratch: logo systems, color palettes, typography, brand voice, and design guidelines that make your business impossible to ignore in a crowded market.', 'glitch-tech' ),
        'features' => [
            __( 'Logo design with full concept development', 'glitch-tech' ),
            __( 'Complete visual identity system & brand guidelines', 'glitch-tech' ),
            __( 'Business card, letterhead & stationery design', 'glitch-tech' ),
            __( 'Social media branding kit (templates & assets)', 'glitch-tech' ),
            __( 'Brand voice & messaging framework', 'glitch-tech' ),
            __( 'Packaging & print design', 'glitch-tech' ),
        ],
    ],
    [
        'num'      => '04',
        'icon'     => 'social',
        'title'    => __( 'Social Media Marketing', 'glitch-tech' ),
        'desc'     => __( 'Consistent, high-quality social media presence across the platforms that matter for your business. We handle strategy, content creation, scheduling, community management, and reporting — so you can focus on running your business.', 'glitch-tech' ),
        'features' => [
            __( 'Social media strategy tailored to Nepal\'s platforms', 'glitch-tech' ),
            __( 'Daily/weekly content creation (posts, Reels, Stories)', 'glitch-tech' ),
            __( 'Facebook, Instagram, TikTok & LinkedIn management', 'glitch-tech' ),
            __( 'Community management & audience engagement', 'glitch-tech' ),
            __( 'Influencer outreach & collaboration', 'glitch-tech' ),
            __( 'Monthly analytics reports & growth insights', 'glitch-tech' ),
        ],
    ],
    [
        'num'      => '05',
        'icon'     => 'ads',
        'title'    => __( 'Meta & Google Ads', 'glitch-tech' ),
        'desc'     => __( 'ROI-focused paid advertising that tracks every rupee from click to conversion. We build and manage campaigns on Meta (Facebook & Instagram) and Google — combining precise targeting with compelling creative to maximize your ad spend.', 'glitch-tech' ),
        'features' => [
            __( 'Facebook & Instagram campaign setup and management', 'glitch-tech' ),
            __( 'Google Search, Display & Shopping campaigns', 'glitch-tech' ),
            __( 'Audience research & lookalike targeting', 'glitch-tech' ),
            __( 'Ad creative design (static, video, carousel)', 'glitch-tech' ),
            __( 'Conversion tracking & pixel implementation', 'glitch-tech' ),
            __( 'Weekly optimization & performance reporting', 'glitch-tech' ),
        ],
    ],
    [
        'num'      => '06',
        'icon'     => 'seo',
        'title'    => __( 'SEO & Analytics', 'glitch-tech' ),
        'desc'     => __( 'Rank higher on Google Nepal for the searches that matter. Our SEO approach covers technical foundations, on-page optimization, local SEO for Kathmandu businesses, and content strategy — all backed by data-driven analytics and transparent reporting.', 'glitch-tech' ),
        'features' => [
            __( 'Technical SEO audit & optimization', 'glitch-tech' ),
            __( 'Keyword research targeting Nepal-specific queries', 'glitch-tech' ),
            __( 'On-page optimization (meta, schema, content)', 'glitch-tech' ),
            __( 'Google My Business setup & optimization', 'glitch-tech' ),
            __( 'Local SEO for Kathmandu & Lalitpur', 'glitch-tech' ),
            __( 'Monthly ranking reports & competitor tracking', 'glitch-tech' ),
        ],
    ],
];

$faqs = [
    [
        'q' => __( 'How much do your services cost?', 'glitch-tech' ),
        'a' => __( 'Our pricing starts at NPR 25,000/month for focused campaigns and goes up based on scope, channels, and deliverables. We offer custom packages tailored to your goals and budget. Contact us for a free consultation and custom quote.', 'glitch-tech' ),
    ],
    [
        'q' => __( 'How long before I see results?', 'glitch-tech' ),
        'a' => __( 'Paid ads (Meta & Google) typically show results within 2–4 weeks. SEO takes 3–6 months for significant organic ranking improvements. Social media growth accelerates noticeably within 30–60 days with consistent content. We set realistic expectations from day one.', 'glitch-tech' ),
    ],
    [
        'q' => __( 'Do you work with businesses outside Kathmandu?', 'glitch-tech' ),
        'a' => __( 'Absolutely. While we\'re based in Lalitpur, we work with clients across Nepal — Pokhara, Chitwan, Butwal, Dharan, and beyond. Our digital services are location-independent and we offer remote onboarding and communication.', 'glitch-tech' ),
    ],
    [
        'q' => __( 'What\'s the minimum contract commitment?', 'glitch-tech' ),
        'a' => __( 'We recommend a minimum 3-month engagement for digital marketing and SEO to see meaningful results, but we don\'t lock you into long-term contracts. Our retainer clients continue because of results, not obligation.', 'glitch-tech' ),
    ],
    [
        'q' => __( 'Do you provide reports and updates on progress?', 'glitch-tech' ),
        'a' => __( 'Yes — every client gets a monthly performance report covering key metrics relevant to their service (traffic, conversions, rankings, engagement, ad spend ROI). We also offer bi-weekly check-in calls for active retainer clients.', 'glitch-tech' ),
    ],
];
?>

<!-- Page Hero -->
<section class="gt-section-sm gt-bg-dark gt-scanlines" style="padding-top:140px">
    <div class="gt-container">
        <?php gt_breadcrumbs(); ?>
        <div style="margin-top:32px;max-width:800px">
            <?php gt_section_tag( __( 'What We Do', 'glitch-tech' ) ); ?>
            <h1 class="gt-h1 gt-section-heading gt-reveal">
                <?php esc_html_e( 'Services That', 'glitch-tech' ); ?><br>
                <span style="color:var(--gt-red)"><?php esc_html_e( 'Drive Growth', 'glitch-tech' ); ?></span>
            </h1>
            <p class="gt-body-lg gt-reveal" style="color:var(--gt-gray-400);max-width:560px;margin-top:20px">
                <?php esc_html_e( 'Full-stack digital services from Nepal\'s most innovative creative agency. We make it simple: you set the goal, we build the strategy, we deliver the results.', 'glitch-tech' ); ?>
            </p>
        </div>
    </div>
</section>

<!-- Services Listing -->
<?php foreach ( $services as $i => $service ) : ?>
<section class="gt-service-full <?php echo $i % 2 === 1 ? 'gt-bg-dark' : ''; ?>" id="service-<?php echo esc_attr( sanitize_title( $service['title'] ) ); ?>">
    <div class="gt-container">
        <div class="gt-service-full-grid">

            <!-- Text side -->
            <div class="gt-reveal-<?php echo $i % 2 === 0 ? 'left' : 'right'; ?>">
                <div class="gt-service-num-large"><?php echo esc_html( $service['num'] ); ?></div>
                <div class="gt-service-icon" style="color:var(--gt-cyan);width:56px;height:56px;margin-bottom:20px">
                    <?php echo gt_icon( $service['icon'], 56 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </div>
                <h2 class="gt-h2" style="margin-bottom:20px"><?php echo esc_html( $service['title'] ); ?></h2>
                <p style="color:var(--gt-gray-400);line-height:1.8;font-size:16px;margin-bottom:32px"><?php echo esc_html( $service['desc'] ); ?></p>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="gt-btn gt-btn-primary gt-magnetic">
                    <?php esc_html_e( 'Start This Service →', 'glitch-tech' ); ?>
                </a>
            </div>

            <!-- Features side -->
            <div class="gt-reveal-<?php echo $i % 2 === 0 ? 'right' : 'left'; ?>">
                <div style="background:var(--gt-card);border:1px solid var(--gt-border);border-radius:8px;padding:40px">
                    <h4 style="font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:3px;text-transform:uppercase;color:var(--gt-cyan);margin-bottom:24px">
                        <?php esc_html_e( 'What\'s Included', 'glitch-tech' ); ?>
                    </h4>
                    <ul class="gt-feature-list">
                        <?php foreach ( $service['features'] as $feature ) : ?>
                            <li><?php echo esc_html( $feature ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>
<?php endforeach; ?>

<!-- FAQ Section -->
<section class="gt-section gt-bg-dark">
    <div class="gt-container-sm">

        <div style="text-align:center;margin-bottom:64px" class="gt-reveal">
            <?php gt_section_tag( __( 'Common Questions', 'glitch-tech' ) ); ?>
            <h2 class="gt-h2"><?php esc_html_e( 'Frequently Asked', 'glitch-tech' ); ?></h2>
        </div>

        <div class="gt-reveal">
            <?php foreach ( $faqs as $faq ) : ?>
                <div class="gt-faq-item">
                    <button class="gt-faq-question">
                        <?php echo esc_html( $faq['q'] ); ?>
                        <span aria-hidden="true">+</span>
                    </button>
                    <div class="gt-faq-answer">
                        <?php echo esc_html( $faq['a'] ); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<!-- Bottom CTA -->
<?php get_template_part( 'template-parts/homepage/cta' ); ?>

<?php get_footer(); ?>
