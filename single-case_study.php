<?php
/**
 * Glitch Tech — Single Case Study Template
 * Challenge → Solution → Results sections with stats.
 *
 * @package GlitchTech
 */

get_header();

$post_id        = get_the_ID();
$client         = get_post_meta( $post_id, '_gt_client', true );
$industry       = get_post_meta( $post_id, '_gt_industry', true );
$challenge      = get_post_meta( $post_id, '_gt_challenge', true );
$solution       = get_post_meta( $post_id, '_gt_solution', true );
$results_headline = get_post_meta( $post_id, '_gt_results_headline', true );
$results_stats  = get_post_meta( $post_id, '_gt_results_stats', true );

// Try to decode JSON stats
$stats = [];
if ( $results_stats ) {
    $decoded = json_decode( $results_stats, true );
    if ( is_array( $decoded ) ) $stats = $decoded;
}
?>

<article style="padding-top:80px">

    <div class="gt-container" style="padding-top:40px">
        <?php gt_breadcrumbs(); ?>
    </div>

    <?php if ( has_post_thumbnail() ) : ?>
        <div class="gt-container" style="margin-top:40px">
            <div style="border-radius:8px;overflow:hidden;aspect-ratio:21/9">
                <?php the_post_thumbnail( 'gt-hero', [ 'style' => 'width:100%;height:100%;object-fit:cover', 'loading' => 'eager' ] ); ?>
            </div>
        </div>
    <?php endif; ?>

    <section class="gt-section">
        <div class="gt-container">
            <div class="gt-project-layout">

                <div>
                    <!-- Header -->
                    <div style="margin-bottom:48px">
                        <?php gt_section_tag( __( 'Case Study', 'glitch-tech' ) ); ?>
                        <h1 class="gt-h1" style="margin-top:12px"><?php the_title(); ?></h1>
                        <?php if ( has_excerpt() ) : ?>
                            <p class="gt-body-lg" style="color:var(--gt-gray-400);margin-top:16px"><?php the_excerpt(); ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if ( $challenge ) : ?>
                        <div class="gt-project-section">
                            <div class="gt-project-section-label"><?php esc_html_e( '// Challenge', 'glitch-tech' ); ?></div>
                            <p style="color:var(--gt-off-white);line-height:1.8"><?php echo wp_kses_post( $challenge ); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if ( $solution ) : ?>
                        <div class="gt-project-section">
                            <div class="gt-project-section-label" style="color:var(--gt-cyan)"><?php esc_html_e( '// Solution', 'glitch-tech' ); ?></div>
                            <p style="color:var(--gt-off-white);line-height:1.8"><?php echo wp_kses_post( $solution ); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php the_content(); ?>

                    <!-- Results Stats -->
                    <?php if ( $results_headline || ! empty( $stats ) ) : ?>
                        <div style="background:var(--gt-card);border:1px solid var(--gt-border);border-radius:8px;padding:40px;margin-top:48px">
                            <?php if ( $results_headline ) : ?>
                                <h3 style="font-family:'Syne',sans-serif;font-size:22px;font-weight:600;margin-bottom:32px;color:var(--gt-cyan)">
                                    <?php echo esc_html( $results_headline ); ?>
                                </h3>
                            <?php endif; ?>
                            <?php if ( ! empty( $stats ) ) : ?>
                                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px">
                                    <?php foreach ( $stats as $stat ) : ?>
                                        <div style="text-align:center">
                                            <div style="font-family:'Syne',sans-serif;font-size:48px;font-weight:800;color:var(--gt-white);line-height:1;margin-bottom:8px">
                                                <?php echo esc_html( $stat['num'] ?? '' ); ?>
                                            </div>
                                            <div style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--gt-gray-400)">
                                                <?php echo esc_html( $stat['label'] ?? '' ); ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- Sidebar -->
                <aside class="gt-project-sidebar">
                    <div style="background:var(--gt-card);border:1px solid var(--gt-border);border-radius:8px;padding:32px">
                        <h4 style="font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:3px;text-transform:uppercase;color:var(--gt-cyan);margin-bottom:24px">
                            <?php esc_html_e( 'Project Info', 'glitch-tech' ); ?>
                        </h4>
                        <?php if ( $client ) : ?>
                            <div class="gt-project-meta-item">
                                <div class="gt-project-meta-label"><?php esc_html_e( 'Client', 'glitch-tech' ); ?></div>
                                <div class="gt-project-meta-value"><?php echo esc_html( $client ); ?></div>
                            </div>
                        <?php endif; ?>
                        <?php if ( $industry ) : ?>
                            <div class="gt-project-meta-item">
                                <div class="gt-project-meta-label"><?php esc_html_e( 'Industry', 'glitch-tech' ); ?></div>
                                <div class="gt-project-meta-value"><?php echo esc_html( $industry ); ?></div>
                            </div>
                        <?php endif; ?>
                        <div style="margin-top:24px">
                            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="gt-btn gt-btn-primary gt-magnetic" style="width:100%;justify-content:center;font-size:13px">
                                <?php esc_html_e( 'Get Similar Results →', 'glitch-tech' ); ?>
                            </a>
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </section>

</article>

<?php get_footer(); ?>
