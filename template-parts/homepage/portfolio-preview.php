<?php
/**
 * Glitch Tech — Homepage Portfolio Preview
 * Section headings editable via Settings → Glitch Tech Settings → Homepage tab.
 * Portfolio items pulled dynamically from Portfolio CPT.
 *
 * @package GlitchTech
 */

$section_tag = gt_option( 'gt_portfolio_section_tag',       '// Selected Work' );
$heading1    = gt_option( 'gt_portfolio_section_heading1',   __( 'We Build Things', 'glitch-tech' ) );
$heading2    = gt_option( 'gt_portfolio_section_heading2',   __( 'That Matter',     'glitch-tech' ) );
$count       = absint( gt_option( 'gt_portfolio_section_count', 6 ) ) ?: 6;

$portfolio_items = get_posts( [
    'post_type'              => 'portfolio',
    'posts_per_page'         => $count,
    'post_status'            => 'publish',
    'orderby'                => 'date',
    'order'                  => 'DESC',
    'update_post_term_cache' => false,
] );
?>

<section class="gt-section" id="work">
    <div class="gt-container">

        <!-- Section header -->
        <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:64px;flex-wrap:wrap;gap:24px">
            <div class="gt-reveal">
                <?php gt_section_tag( $section_tag ); ?>
                <h2 class="gt-h2 gt-section-heading">
                    <?php echo esc_html( $heading1 ); ?><br>
                    <em style="font-style:normal;color:var(--gt-cyan)"><?php echo esc_html( $heading2 ); ?></em>
                </h2>
            </div>
            <a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ?: home_url( '/work/' ) ); ?>"
               class="gt-btn gt-btn-ghost gt-magnetic gt-reveal-right">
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
                    $thumb_id = get_post_thumbnail_id( $item->ID );
                    $thumb_bg = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'gt-portfolio' ) : '';
                    ?>
                    <a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>"
                       class="gt-portfolio-card gt-glitch-border"
                       data-category="<?php echo esc_attr( sanitize_title( $cat_name ) ); ?>"
                       <?php if ( $thumb_id ) : ?>
                       data-lightbox-src="<?php echo esc_url( wp_get_attachment_image_url( $thumb_id, 'full' ) ); ?>"
                       data-lightbox-alt="<?php echo esc_attr( get_the_title( $item->ID ) ); ?>"
                       data-lightbox-caption="<?php echo esc_attr( $cat_name . ' — ' . get_the_title( $item->ID ) ); ?>"
                       <?php endif; ?>>

                        <?php if ( has_post_thumbnail( $item->ID ) ) : ?>
                            <?php echo get_the_post_thumbnail( $item->ID, 'gt-portfolio', [
                                'loading' => 'lazy',
                                'alt'     => esc_attr( get_the_title( $item->ID ) ),
                            ] ); ?>
                        <?php else : ?>
                            <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--gt-card) 0%,var(--gt-card-2) 100%);display:flex;align-items:center;justify-content:center" aria-hidden="true">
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

            <!-- Empty state — prompt to add portfolio items -->
            <div style="text-align:center;padding:80px 0;border:1px dashed var(--gt-border);border-radius:var(--radius-md)">
                <p style="color:var(--gt-gray-400);font-family:var(--font-mono);font-size:13px;letter-spacing:1px;">
                    <?php esc_html_e( '// No portfolio items yet — add some in Portfolio → Add New Project', 'glitch-tech' ); ?>
                </p>
            </div>

        <?php endif; ?>

    </div>
</section>
