<?php
/**
 * Glitch Tech — Homepage Portfolio Preview
 * Shows latest 6 portfolio items in a grid.
 *
 * @package GlitchTech
 */

$portfolio_items = get_posts( [
    'post_type'      => 'portfolio',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
] );
?>

<section class="gt-section" id="work">
    <div class="gt-container">

        <!-- Section header -->
        <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:64px;flex-wrap:wrap;gap:24px">
            <div class="gt-reveal">
                <?php gt_section_tag( __( 'Selected Work', 'glitch-tech' ) ); ?>
                <h2 class="gt-h2 gt-section-heading">
                    <?php esc_html_e( 'We Build Things', 'glitch-tech' ); ?><br>
                    <em style="font-style:normal;color:var(--gt-cyan)"><?php esc_html_e( 'That Matter', 'glitch-tech' ); ?></em>
                </h2>
            </div>
            <a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="gt-btn gt-btn-ghost gt-magnetic gt-reveal-right">
                <?php esc_html_e( 'View All Work →', 'glitch-tech' ); ?>
            </a>
        </div>

        <?php if ( $portfolio_items ) : ?>

            <div class="gt-portfolio-grid" data-stagger>
                <?php
                foreach ( $portfolio_items as $item ) :
                    setup_postdata( $item );
                    $cats     = wp_get_post_terms( $item->ID, 'portfolio_category' );
                    $cat_name = ! empty( $cats ) && ! is_wp_error( $cats ) ? $cats[0]->name : __( 'Portfolio', 'glitch-tech' );
                    ?>
                    <a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>" class="gt-portfolio-card gt-glitch-border" data-category="<?php echo esc_attr( sanitize_title( $cat_name ) ); ?>">
                        <?php if ( has_post_thumbnail( $item->ID ) ) : ?>
                            <?php echo get_the_post_thumbnail( $item->ID, 'gt-portfolio', [ 'loading' => 'lazy', 'alt' => esc_attr( get_the_title( $item->ID ) ) ] ); ?>
                        <?php else : ?>
                            <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--gt-card) 0%,var(--gt-card-2) 100%);display:flex;align-items:center;justify-content:center">
                                <span style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:3px;text-transform:uppercase;color:var(--gt-gray-400)">No Image</span>
                            </div>
                        <?php endif; ?>
                        <div class="gt-portfolio-overlay">
                            <div class="gt-portfolio-cat"><?php echo esc_html( $cat_name ); ?></div>
                            <div class="gt-portfolio-title"><?php echo esc_html( get_the_title( $item->ID ) ); ?></div>
                        </div>
                    </a>
                <?php endforeach; ?>
                <?php wp_reset_postdata(); ?>
            </div>

        <?php else : ?>
            <!-- Placeholder grid when no portfolio items exist -->
            <div class="gt-portfolio-grid">
                <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
                    <div class="gt-portfolio-card">
                        <div style="width:100%;height:100%;background:var(--gt-card);display:flex;align-items:center;justify-content:center">
                            <p style="color:var(--gt-gray-400);font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:2px;text-transform:uppercase">
                                <?php esc_html_e( 'Coming Soon', 'glitch-tech' ); ?>
                            </p>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

    </div>
</section>
