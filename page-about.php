<?php
/**
 * Glitch Tech — About Page Template
 * Template Name: About Page
 * Team, mission, values sections.
 * All content editable via Settings → Glitch Tech Settings.
 *
 * @package GlitchTech
 */

get_header();

$team_members = get_posts( [
    'post_type'      => 'team_member',
    'posts_per_page' => 8,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
] );

// About hero options
$about_tag      = gt_option( 'gt_about_tag',      __( 'Who We Are', 'glitch-tech' ) );
$about_h1_line1 = gt_option( 'gt_about_h1_line1', __( 'We Create', 'glitch-tech' ) );
$about_h1_line2 = gt_option( 'gt_about_h1_line2', __( 'What Matters', 'glitch-tech' ) );
$about_tagline  = gt_option( 'gt_about_tagline',   __( 'Glitch Tech is a Nepal-based digital marketing and technology agency that revolves around people — understanding audiences before writing a single piece of strategy. We build marketing plans and products centered on people, designed to be impactful and leave a lasting impression on the brand.', 'glitch-tech' ) );

// Mission section options
$mission_tag    = gt_option( 'gt_about_mission_tag', __( 'What Sets Us Apart', 'glitch-tech' ) );
$mission_h2     = gt_option( 'gt_about_mission_h2',  __( '10+ years of research-based marketing and development, built for Nepal', 'glitch-tech' ) );
$mission_p1     = gt_option( 'gt_about_mission_p1',  __( "We're a dedicated digital marketing agency — not a generalist shop bolting marketing onto other services. That focus shows up in how we work: dedicated performance reporting with real data analysis, industry-standard tools and techniques, and a strategic support system that stays with a brand long after launch.", 'glitch-tech' ) );
$mission_p2     = gt_option( 'gt_about_mission_p2',  __( "Every plan starts with research, not assumptions — audience behavior, market context, and platform data shape the strategy before a single creative is made. That's how we've delivered 60+ websites, 20+ apps, and campaigns for 60+ clients across Nepal's government, education, healthcare, real estate, hospitality, and tech sectors.", 'glitch-tech' ) );
$mission_cta    = gt_option( 'gt_about_mission_cta_text', __( 'Work With Us →', 'glitch-tech' ) );
$mission_cta_url = gt_option( 'gt_about_mission_cta_url', home_url( '/contact/' ) );

// Team section options
$team_tag = gt_option( 'gt_about_team_tag', __( 'The Team', 'glitch-tech' ) );
$team_h2  = gt_option( 'gt_about_team_h2',  __( 'Meet the People Behind the Glitch', 'glitch-tech' ) );

// What Sets Us Apart — stored as gt_about_value_N_icon/title/desc (from GT Company Profile)
$default_values = [
    1 => [ '🎯', __( 'Dedicated Digital Marketing Agency', 'glitch-tech' ), __( "Marketing is not a side offering — it's the entire discipline we've built around for over a decade.", 'glitch-tech' ) ],
    2 => [ '📊', __( 'Dedicated Reporting with Data Analysis', 'glitch-tech' ), __( 'Every campaign ships with real KPI tracking, reach and engagement data, and trend analysis you can act on.', 'glitch-tech' ) ],
    3 => [ '🛠️', __( 'Industry Standard Tools & Techniques', 'glitch-tech' ), __( 'We run on the same professional-grade platforms and workflows used by top-tier agencies worldwide.', 'glitch-tech' ) ],
    4 => [ '⏱️', __( '10+ Years of Industry Experience', 'glitch-tech' ), __( 'A decade of campaigns across government, education, health, real estate, and tech in the Nepali market.', 'glitch-tech' ) ],
    5 => [ '🤝', __( 'Strategic Support System', 'glitch-tech' ), __( "We stay embedded as a long-term partner, not a vendor that disappears after the invoice is paid.", 'glitch-tech' ) ],
    6 => [ '🔬', __( 'Research-Based Marketing', 'glitch-tech' ), __( 'Strategy starts with real audience and market research — not guesswork or copy-paste templates.', 'glitch-tech' ) ],
];

$values = [];
for ( $i = 1; $i <= 6; $i++ ) {
    $icon  = gt_option( 'gt_about_value_' . $i . '_icon',  $default_values[ $i ][0] );
    $title = gt_option( 'gt_about_value_' . $i . '_title', $default_values[ $i ][1] );
    $desc  = gt_option( 'gt_about_value_' . $i . '_desc',  $default_values[ $i ][2] );
    if ( $title ) {
        $values[] = compact( 'icon', 'title', 'desc' );
    }
}
?>

<!-- Hero -->
<section class="gt-section-sm gt-bg-dark gt-scanlines" style="padding-top:140px">
    <div class="gt-container">
        <?php gt_breadcrumbs(); ?>
        <div style="margin-top:32px;max-width:760px">
            <?php gt_section_tag( $about_tag ); ?>
            <h1 class="gt-h1 gt-reveal">
                <?php echo esc_html( $about_h1_line1 ); ?><br>
                <span style="color:var(--gt-red)"><?php echo esc_html( $about_h1_line2 ); ?></span>
            </h1>
            <?php if ( $about_tagline ) : ?>
                <p class="gt-body-lg gt-reveal" style="color:var(--gt-gray-400);margin-top:20px;max-width:560px">
                    <?php echo esc_html( $about_tagline ); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Stats Banner -->
<?php get_template_part( 'template-parts/homepage/stats' ); ?>

<!-- Mission & Values -->
<section class="gt-section">
    <div class="gt-container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center">
            <div class="gt-reveal-left">
                <?php gt_section_tag( $mission_tag ); ?>
                <h2 class="gt-h2" style="margin-bottom:24px"><?php echo esc_html( $mission_h2 ); ?></h2>
                <?php if ( $mission_p1 ) : ?>
                    <p style="color:var(--gt-gray-400);line-height:1.8;margin-bottom:20px">
                        <?php echo esc_html( $mission_p1 ); ?>
                    </p>
                <?php endif; ?>
                <?php if ( $mission_p2 ) : ?>
                    <p style="color:var(--gt-gray-400);line-height:1.8;margin-bottom:32px">
                        <?php echo esc_html( $mission_p2 ); ?>
                    </p>
                <?php endif; ?>
                <?php if ( $mission_cta && $mission_cta_url ) : ?>
                    <a href="<?php echo esc_url( $mission_cta_url ); ?>" class="gt-btn gt-btn-primary gt-magnetic">
                        <?php echo esc_html( $mission_cta ); ?>
                    </a>
                <?php endif; ?>
            </div>
            <?php if ( ! empty( $values ) ) : ?>
            <div class="gt-reveal-right">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                    <?php foreach ( $values as $value ) : ?>
                        <div class="gt-card">
                            <div style="font-size:32px;margin-bottom:12px" aria-hidden="true"><?php echo esc_html( $value['icon'] ); ?></div>
                            <h4 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:600;margin-bottom:8px"><?php echo esc_html( $value['title'] ); ?></h4>
                            <p style="font-size:13px;color:var(--gt-gray-400);line-height:1.6"><?php echo esc_html( $value['desc'] ); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Team Section -->
<?php if ( ! empty( $team_members ) ) : ?>
<section class="gt-section gt-bg-dark">
    <div class="gt-container">

        <div style="text-align:center;margin-bottom:64px" class="gt-reveal">
            <?php gt_section_tag( $team_tag ); ?>
            <h2 class="gt-h2"><?php echo esc_html( $team_h2 ); ?></h2>
        </div>

        <div class="gt-team-grid" data-stagger>
            <?php foreach ( $team_members as $member ) : ?>
                <div class="gt-team-card">
                    <div class="gt-team-photo">
                        <?php if ( has_post_thumbnail( $member->ID ) ) : ?>
                            <?php echo get_the_post_thumbnail( $member->ID, 'gt-square', [ 'loading' => 'lazy', 'alt' => esc_attr( get_the_title( $member->ID ) ) ] ); ?>
                        <?php else : ?>
                            <div style="width:100%;height:100%;background:var(--gt-card-2);display:flex;align-items:center;justify-content:center" aria-hidden="true">
                                <span style="font-size:48px;color:var(--gt-border-2)">👤</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="gt-team-name"><?php echo esc_html( get_the_title( $member->ID ) ); ?></div>
                    <div class="gt-team-role"><?php echo esc_html( get_post_meta( $member->ID, '_gt_role', true ) ); ?></div>
                    <?php $linkedin = get_post_meta( $member->ID, '_gt_linkedin_url', true ); if ( $linkedin ) : ?>
                        <a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer"
                           style="color:var(--gt-cyan);font-size:12px;font-family:'JetBrains Mono',monospace;letter-spacing:1px;margin-top:8px;display:inline-block">
                            LinkedIn →
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
<?php endif; ?>

<!-- CTA -->
<?php get_template_part( 'template-parts/homepage/cta' ); ?>

<?php get_footer(); ?>
