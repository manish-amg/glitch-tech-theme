<?php
/**
 * Glitch Tech — Portfolio Card Component
 * Reusable card for portfolio items. Accepts $args array or uses global $post.
 *
 * @package GlitchTech
 */

$post_id  = get_the_ID();
$cats     = wp_get_post_terms( $post_id, 'portfolio_category' );
$cat_name = ! empty( $cats ) && ! is_wp_error( $cats ) ? $cats[0]->name : __( 'Portfolio', 'glitch-tech' );
$cat_slug = ! empty( $cats ) && ! is_wp_error( $cats ) ? $cats[0]->slug : 'all';
$client   = get_post_meta( $post_id, '_gt_client_name', true );
$year     = get_post_meta( $post_id, '_gt_year_completed', true );
?>

<article class="gt-portfolio-card gt-glitch-border" data-category="<?php echo esc_attr( $cat_slug ); ?>">

    <a href="<?php the_permalink(); ?>" class="gt-portfolio-link" style="display:block;width:100%;height:100%">

        <?php if ( has_post_thumbnail() ) : ?>
            <?php the_post_thumbnail( 'gt-portfolio', [ 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ] ); ?>
        <?php else : ?>
            <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--gt-card),var(--gt-card-2));display:flex;align-items:center;justify-content:center">
                <span style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:3px;text-transform:uppercase;color:var(--gt-gray-400)"><?php esc_html_e( 'Project', 'glitch-tech' ); ?></span>
            </div>
        <?php endif; ?>

        <div class="gt-portfolio-overlay">
            <div class="gt-portfolio-cat"><?php echo esc_html( $cat_name ); ?></div>
            <div class="gt-portfolio-title"><?php the_title(); ?></div>
            <?php if ( $client ) : ?>
                <div style="font-family:'JetBrains Mono',monospace;font-size:10px;color:var(--gt-gray-400);letter-spacing:2px;margin-top:4px">
                    <?php echo esc_html( $client ); ?>
                    <?php if ( $year ) echo ' · ' . esc_html( $year ); ?>
                </div>
            <?php endif; ?>
        </div>

    </a>

</article>
