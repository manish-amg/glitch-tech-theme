<?php
/**
 * Glitch Tech — About Page Template
 * Template Name: About Page
 * Team, mission, values sections.
 *
 * @package GlitchTech
 */

get_header();

$team_members = get_posts( [
    'post_type'      => 'team_member',
    'posts_per_page' => 8,
    'post_status'    => 'publish',
] );

$values = [
    [ 'icon' => '⚡', 'title' => __( 'Speed', 'glitch-tech' ),       'desc' => __( 'We move fast. Your campaigns launch on time, every time.', 'glitch-tech' ) ],
    [ 'icon' => '🎯', 'title' => __( 'Precision', 'glitch-tech' ),   'desc' => __( 'Every decision is data-backed. We don\'t guess; we measure.', 'glitch-tech' ) ],
    [ 'icon' => '🔥', 'title' => __( 'Boldness', 'glitch-tech' ),    'desc' => __( 'We challenge safe and predictable. Bold brands win.', 'glitch-tech' ) ],
    [ 'icon' => '🤝', 'title' => __( 'Partnership', 'glitch-tech' ), 'desc' => __( 'Your success is ours. We treat your business like our own.', 'glitch-tech' ) ],
];
?>

<!-- Hero -->
<section class="gt-section-sm gt-bg-dark gt-scanlines" style="padding-top:140px">
    <div class="gt-container">
        <?php gt_breadcrumbs(); ?>
        <div style="margin-top:32px;max-width:760px">
            <?php gt_section_tag( __( 'Who We Are', 'glitch-tech' ) ); ?>
            <h1 class="gt-h1 gt-reveal">
                <?php esc_html_e( 'Kathmandu\'s Most', 'glitch-tech' ); ?><br>
                <span style="color:var(--gt-red)"><?php esc_html_e( 'Ambitious Agency', 'glitch-tech' ); ?></span>
            </h1>
            <p class="gt-body-lg gt-reveal" style="color:var(--gt-gray-400);margin-top:20px;max-width:560px">
                <?php esc_html_e( 'Founded in Lalitpur, Glitch Tech exists to break the pattern of boring, forgettable marketing. We combine creative audacity with data precision to build brands that dominate.', 'glitch-tech' ); ?>
            </p>
        </div>
    </div>
</section>

<!-- Stats Banner -->
<?php get_template_part( 'template-parts/homepage/stats' ); ?>

<!-- Mission & Story -->
<section class="gt-section">
    <div class="gt-container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center">
            <div class="gt-reveal-left">
                <?php gt_section_tag( __( 'Our Mission', 'glitch-tech' ) ); ?>
                <h2 class="gt-h2" style="margin-bottom:24px"><?php esc_html_e( 'We exist to elevate Nepal\'s creative economy', 'glitch-tech' ); ?></h2>
                <p style="color:var(--gt-gray-400);line-height:1.8;margin-bottom:20px">
                    <?php esc_html_e( 'Nepal\'s businesses deserve world-class digital marketing. For too long, local brands have settled for cookie-cutter solutions from agencies that don\'t understand the Nepali market, culture, or digital behavior.', 'glitch-tech' ); ?>
                </p>
                <p style="color:var(--gt-gray-400);line-height:1.8;margin-bottom:32px">
                    <?php esc_html_e( 'We\'re changing that. Glitch Tech combines international-grade strategy with deep local knowledge — building campaigns and brands that resonate with Nepali audiences while competing on a global standard.', 'glitch-tech' ); ?>
                </p>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="gt-btn gt-btn-primary gt-magnetic">
                    <?php esc_html_e( 'Work With Us →', 'glitch-tech' ); ?>
                </a>
            </div>
            <div class="gt-reveal-right">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                    <?php foreach ( $values as $value ) : ?>
                        <div class="gt-card">
                            <div style="font-size:32px;margin-bottom:12px"><?php echo $value['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
                            <h4 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:600;margin-bottom:8px"><?php echo esc_html( $value['title'] ); ?></h4>
                            <p style="font-size:13px;color:var(--gt-gray-400);line-height:1.6"><?php echo esc_html( $value['desc'] ); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<?php if ( ! empty( $team_members ) ) : ?>
<section class="gt-section gt-bg-dark">
    <div class="gt-container">

        <div style="text-align:center;margin-bottom:64px" class="gt-reveal">
            <?php gt_section_tag( __( 'The Team', 'glitch-tech' ) ); ?>
            <h2 class="gt-h2"><?php esc_html_e( 'Meet the People Behind the Glitch', 'glitch-tech' ); ?></h2>
        </div>

        <div class="gt-team-grid" data-stagger>
            <?php foreach ( $team_members as $member ) : ?>
                <div class="gt-team-card">
                    <div class="gt-team-photo">
                        <?php if ( has_post_thumbnail( $member->ID ) ) : ?>
                            <?php echo get_the_post_thumbnail( $member->ID, 'gt-square', [ 'loading' => 'lazy', 'alt' => esc_attr( get_the_title( $member->ID ) ) ] ); ?>
                        <?php else : ?>
                            <div style="width:100%;height:100%;background:var(--gt-card-2);display:flex;align-items:center;justify-content:center">
                                <span style="font-size:48px;color:var(--gt-border-2)">👤</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="gt-team-name"><?php echo esc_html( get_the_title( $member->ID ) ); ?></div>
                    <div class="gt-team-role"><?php echo esc_html( get_post_meta( $member->ID, '_gt_role', true ) ); ?></div>
                    <?php
                    $linkedin = get_post_meta( $member->ID, '_gt_linkedin_url', true );
                    if ( $linkedin ) :
                    ?>
                        <a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--gt-cyan);font-size:12px;font-family:'JetBrains Mono',monospace;letter-spacing:1px;margin-top:8px;display:inline-block">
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
