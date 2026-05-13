<?php
/**
 * Glitch Tech — Single Portfolio Template
 * Full-width hero, challenge/solution/results, project sidebar.
 *
 * @package GlitchTech
 */

get_header();

$post_id     = get_the_ID();
$client      = get_post_meta( $post_id, '_gt_client_name', true );
$project_url = get_post_meta( $post_id, '_gt_project_url', true );
$services    = get_post_meta( $post_id, '_gt_services_used', true );
$year        = get_post_meta( $post_id, '_gt_year_completed', true );
$challenge   = get_post_meta( $post_id, '_gt_challenge', true );
$solution    = get_post_meta( $post_id, '_gt_solution', true );
$results     = get_post_meta( $post_id, '_gt_results', true );

// Related projects
$cats = wp_get_post_terms( $post_id, 'portfolio_category', [ 'fields' => 'ids' ] );
$related = get_posts( [
    'post_type'      => 'portfolio',
    'posts_per_page' => 3,
    'post__not_in'   => [ $post_id ],
    'tax_query'      => $cats ? [
        [
            'taxonomy' => 'portfolio_category',
            'field'    => 'term_id',
            'terms'    => $cats,
        ],
    ] : [],
] );
?>

<article style="padding-top:80px">

    <!-- Breadcrumbs -->
    <div class="gt-container" style="padding-top:40px">
        <?php gt_breadcrumbs(); ?>
    </div>

    <!-- Hero image -->
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="gt-container" style="margin-top:40px">
            <?php echo get_the_post_thumbnail( $post_id, 'gt-hero', [ 'class' => 'gt-project-hero', 'loading' => 'eager', 'alt' => esc_attr( get_the_title() ) ] ); ?>
        </div>
    <?php endif; ?>

    <!-- Project content -->
    <section class="gt-section">
        <div class="gt-container">
            <div class="gt-project-layout">

                <!-- Main content -->
                <div>

                    <div style="margin-bottom:48px">
                        <?php
                        $cat_terms = wp_get_post_terms( $post_id, 'portfolio_category' );
                        if ( ! empty( $cat_terms ) && ! is_wp_error( $cat_terms ) ) :
                        ?>
                            <span class="gt-section-tag"><?php echo esc_html( $cat_terms[0]->name ); ?></span>
                        <?php endif; ?>
                        <h1 class="gt-h1" style="margin-top:12px"><?php the_title(); ?></h1>
                        <?php if ( has_excerpt() ) : ?>
                            <p class="gt-body-lg" style="color:var(--gt-gray-400);margin-top:16px"><?php the_excerpt(); ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if ( $challenge ) : ?>
                        <div class="gt-project-section">
                            <div class="gt-project-section-label"><?php esc_html_e( '// The Challenge', 'glitch-tech' ); ?></div>
                            <p style="color:var(--gt-off-white);line-height:1.8;font-size:16px"><?php echo wp_kses_post( $challenge ); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if ( $solution ) : ?>
                        <div class="gt-project-section">
                            <div class="gt-project-section-label" style="color:var(--gt-cyan)"><?php esc_html_e( '// Our Solution', 'glitch-tech' ); ?></div>
                            <p style="color:var(--gt-off-white);line-height:1.8;font-size:16px"><?php echo wp_kses_post( $solution ); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if ( $results ) : ?>
                        <div class="gt-project-section">
                            <div class="gt-project-section-label" style="color:var(--gt-cyan)"><?php esc_html_e( '// Results', 'glitch-tech' ); ?></div>
                            <p style="color:var(--gt-off-white);line-height:1.8;font-size:16px"><?php echo wp_kses_post( $results ); ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- WordPress content (editor) -->
                    <?php if ( get_the_content() ) : ?>
                        <div class="gt-article-body">
                            <?php the_content(); ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- Sidebar -->
                <aside class="gt-project-sidebar">
                    <div style="background:var(--gt-card);border:1px solid var(--gt-border);border-radius:8px;padding:32px">
                        <h4 style="font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:3px;text-transform:uppercase;color:var(--gt-cyan);margin-bottom:24px">
                            <?php esc_html_e( 'Project Details', 'glitch-tech' ); ?>
                        </h4>

                        <?php if ( $client ) : ?>
                            <div class="gt-project-meta-item">
                                <div class="gt-project-meta-label"><?php esc_html_e( 'Client', 'glitch-tech' ); ?></div>
                                <div class="gt-project-meta-value"><?php echo esc_html( $client ); ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if ( $services ) : ?>
                            <div class="gt-project-meta-item">
                                <div class="gt-project-meta-label"><?php esc_html_e( 'Services', 'glitch-tech' ); ?></div>
                                <div class="gt-project-meta-value" style="font-size:14px"><?php echo esc_html( $services ); ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if ( $year ) : ?>
                            <div class="gt-project-meta-item">
                                <div class="gt-project-meta-label"><?php esc_html_e( 'Year', 'glitch-tech' ); ?></div>
                                <div class="gt-project-meta-value"><?php echo esc_html( $year ); ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if ( $project_url ) : ?>
                            <div class="gt-project-meta-item">
                                <div class="gt-project-meta-label"><?php esc_html_e( 'Live Project', 'glitch-tech' ); ?></div>
                                <a href="<?php echo esc_url( $project_url ); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--gt-cyan);font-size:14px;word-break:break-all">
                                    <?php echo esc_html( $project_url ); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div style="margin-top:32px;padding-top:24px;border-top:1px solid var(--gt-border)">
                            <p style="font-size:13px;color:var(--gt-gray-400);margin-bottom:16px">
                                <?php esc_html_e( 'Want similar results for your business?', 'glitch-tech' ); ?>
                            </p>
                            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="gt-btn gt-btn-primary gt-magnetic" style="width:100%;justify-content:center;font-size:13px">
                                <?php esc_html_e( 'Start a Project →', 'glitch-tech' ); ?>
                            </a>
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </section>

    <!-- Related / More Work -->
    <?php if ( ! empty( $related ) ) : ?>
        <section class="gt-section-sm gt-bg-dark" style="border-top:1px solid var(--gt-border)">
            <div class="gt-container">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:40px;">
                    <h3 class="gt-h3" style="margin:0"><?php esc_html_e( 'More Work', 'glitch-tech' ); ?></h3>
                    <a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ); ?>" class="gt-btn gt-btn--ghost gt-btn--sm">
                        <?php esc_html_e( 'View All Projects →', 'glitch-tech' ); ?>
                    </a>
                </div>
                <div class="gt-portfolio-grid">
                    <?php
                    foreach ( $related as $related_post ) :
                        setup_postdata( $related_post );
                        get_template_part( 'template-parts/components/card-portfolio' );
                    endforeach;
                    wp_reset_postdata();
                    ?>
                </div>
            </div>
        </section>
    <?php else : ?>
        <section class="gt-section-sm" style="border-top:1px solid var(--gt-border);text-align:center">
            <div class="gt-container">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ); ?>" class="gt-btn gt-btn--primary">
                    <?php esc_html_e( '← Back to All Work', 'glitch-tech' ); ?>
                </a>
            </div>
        </section>
    <?php endif; ?>

</article>

<?php get_footer(); ?>
