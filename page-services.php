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
        'icon'     => 'social',
        'title'    => __( 'Social Media Marketing & Management', 'glitch-tech' ),
        'desc'     => __( "We build connection, trust, brand awareness, and relationship with your target audience across the platforms that matter — Facebook, Instagram, LinkedIn, TikTok, and YouTube. Every plan starts with research into your audience before a single post is planned.", 'glitch-tech' ),
        'features' => [
            __( 'Social media strategy & platform selection', 'glitch-tech' ),
            __( 'Day-to-day social media management', 'glitch-tech' ),
            __( 'Campaign planning — sales, awareness, and reach drives', 'glitch-tech' ),
            __( 'Social media consulting & audience research', 'glitch-tech' ),
            __( 'KPI tracking — engagement rate, reach, demographics', 'glitch-tech' ),
            __( 'Direct, analyzed, and decisive performance reporting', 'glitch-tech' ),
        ],
    ],
    [
        'num'      => '02',
        'icon'     => 'brand',
        'title'    => __( 'Content Creation & Production', 'glitch-tech' ),
        'desc'     => __( 'Build your brand distinctly vivid and powerful in comparison to competitors. Our production work spans everything from quick social content to full television commercials — shot, edited, and delivered in-house.', 'glitch-tech' ),
        'features' => [
            __( 'Motion graphics & animated ads', 'glitch-tech' ),
            __( 'TVCs (television commercials)', 'glitch-tech' ),
            __( 'GIFs & short-form animated content', 'glitch-tech' ),
            __( 'Interviews & podcast production', 'glitch-tech' ),
            __( 'Professional photoshoots', 'glitch-tech' ),
            __( 'Print support — posters, standees, brochures', 'glitch-tech' ),
        ],
    ],
    [
        'num'      => '03',
        'icon'     => 'brand',
        'title'    => __( 'Logo & Visual Identity', 'glitch-tech' ),
        'desc'     => __( 'We\'ve built full brand identities for organizations across healthcare, education, logistics, fintech, and travel — including Purbanchal Cancer Hospital, B&C Medical College, Roaming Nepal, Namaste Pay, and Kidorama. A logo is the starting point; the system around it is what makes a brand recognizable.', 'glitch-tech' ),
        'features' => [
            __( 'Logo design with full concept development', 'glitch-tech' ),
            __( 'Complete visual identity systems', 'glitch-tech' ),
            __( 'Brand guideline documentation', 'glitch-tech' ),
            __( 'Social media branding kits', 'glitch-tech' ),
            __( 'Business card, letterhead & stationery design', 'glitch-tech' ),
            __( 'Packaging & print collateral', 'glitch-tech' ),
        ],
    ],
    [
        'num'      => '04',
        'icon'     => 'seo',
        'title'    => __( 'Search Marketing — SEO & SEM', 'glitch-tech' ),
        'desc'     => __( "If you're not maximizing search opportunities now, your competitors will take away your possibilities. Our search marketing work spans organic SEO to drive long-term traffic and paid search for immediate, locally-targeted conversions.", 'glitch-tech' ),
        'features' => [
            __( 'Keyword research & competitive analysis', 'glitch-tech' ),
            __( 'On-page & technical SEO optimization', 'glitch-tech' ),
            __( 'Backlink building', 'glitch-tech' ),
            __( 'Google Search & Display campaign management', 'glitch-tech' ),
            __( 'Local targeting for Nepal-based searches', 'glitch-tech' ),
            __( 'Lead management & reporting — data compilation, organization, and analysis', 'glitch-tech' ),
        ],
    ],
    [
        'num'      => '05',
        'icon'     => 'code',
        'title'    => __( 'Website & App Design, Development & Maintenance', 'glitch-tech' ),
        'desc'     => __( 'Building simple, secured, beautiful, and user-friendly platforms. We\'ve shipped 60+ websites and 20+ apps — from travel booking platforms like Roaming Nepal to consumer apps like Kidorama — and stay on for ongoing maintenance after launch.', 'glitch-tech' ),
        'features' => [
            __( 'Custom website design & development', 'glitch-tech' ),
            __( 'Mobile app design & development', 'glitch-tech' ),
            __( 'Security hardening & SSL/HTTPS setup', 'glitch-tech' ),
            __( 'Mobile-first responsive design', 'glitch-tech' ),
            __( 'Ongoing maintenance & support', 'glitch-tech' ),
            __( 'Hosting setup & management', 'glitch-tech' ),
        ],
    ],
];

$faqs = [
    [
        'q' => __( 'What services does Glitch Tech offer?', 'glitch-tech' ),
        'a' => __( 'Glitch Tech is a Nepal-based digital marketing and technology agency offering social media marketing & management, content production (motion graphics, TVC, photoshoots, podcasts), logo & visual identity design, SEO & SEM, and website/app design, development & maintenance.', 'glitch-tech' ),
    ],
    [
        'q' => __( 'How long before I see results?', 'glitch-tech' ),
        'a' => __( 'Paid search and social ads typically show measurable results within 2–4 weeks. SEO takes 3–6 months for significant organic ranking improvements. Social media growth accelerates noticeably within 30–60 days of consistent, research-based content. We set realistic expectations from day one and report on real KPIs throughout.', 'glitch-tech' ),
    ],
    [
        'q' => __( 'Do you work with businesses outside Kathmandu?', 'glitch-tech' ),
        'a' => __( "Yes. Our client list spans Kathmandu, Butwal, and clients operating nationally — including government bodies like Nepal Tourism Board and Nepal Airlines. Our digital services are location-independent, and we've run regional campaigns (e.g. eChulo in Butwal) alongside national ones.", 'glitch-tech' ),
    ],
    [
        'q' => __( 'What industries has Glitch Tech worked with?', 'glitch-tech' ),
        'a' => __( 'Government & NGOs, education, healthcare, real estate, automobile, hospitality & tourism, product manufacturing, and technology — with 60+ clients including Nepal Airlines, King\'s College, Purbanchal Cancer Hospital, Brihat Group, and Roaming Nepal.', 'glitch-tech' ),
    ],
    [
        'q' => __( 'Do you provide reports and updates on progress?', 'glitch-tech' ),
        'a' => __( 'Yes — every client gets performance reporting covering metrics relevant to their service: reach, engagement, conversions, rankings, or ad spend ROI, with trend analysis compared against past performance and industry benchmarks.', 'glitch-tech' ),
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
