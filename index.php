<?php
/**
 * Glitch Tech — index.php
 * Fallback template. Used for blog index and as the catch-all.
 *
 * @package GlitchTech
 */

get_header();
?>

<section class="gt-section gt-bg-dark">
    <div class="gt-container">

        <div style="margin-bottom:64px">
            <?php gt_section_tag( __( 'Latest Articles', 'glitch-tech' ) ); ?>
            <h1 class="gt-h1 gt-section-heading"><?php esc_html_e( 'From the Glitch Lab', 'glitch-tech' ); ?></h1>
        </div>

        <?php if ( have_posts() ) : ?>

            <div class="gt-blog-grid" data-stagger>
                <?php
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/components/card-blog' );
                endwhile;
                ?>
            </div>

            <?php gt_pagination(); ?>

        <?php else : ?>

            <div style="text-align:center;padding:80px 0">
                <p class="gt-body-lg" style="color:var(--gt-gray-400)"><?php esc_html_e( 'No posts found. Check back soon.', 'glitch-tech' ); ?></p>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="gt-btn gt-btn-primary gt-magnetic" style="margin-top:32px">
                    <?php esc_html_e( '← Back Home', 'glitch-tech' ); ?>
                </a>
            </div>

        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>
