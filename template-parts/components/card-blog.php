<?php
/**
 * Glitch Tech — Blog Card Component
 * Reusable card for blog posts. Call inside The Loop.
 *
 * @package GlitchTech
 */

$cats    = get_the_category();
$cat     = ! empty( $cats ) ? $cats[0]->name : __( 'Blog', 'glitch-tech' );
$reading = gt_reading_time( get_the_ID() );
?>

<article class="gt-blog-card">

    <?php if ( has_post_thumbnail() ) : ?>
        <div class="gt-blog-card-img">
            <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                <?php the_post_thumbnail( 'gt-card', [ 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ] ); ?>
            </a>
        </div>
    <?php endif; ?>

    <div class="gt-blog-card-body">
        <div class="gt-blog-cat"><?php echo esc_html( $cat ); ?></div>
        <h3 class="gt-blog-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>
        <p class="gt-blog-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
        <div class="gt-blog-meta">
            <span><?php echo esc_html( get_the_date() ); ?></span>
            <span><?php echo esc_html( $reading ); ?></span>
        </div>
    </div>

</article>
