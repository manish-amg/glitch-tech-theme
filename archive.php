<?php
/**
 * Glitch Tech — Generic Archive Template
 * Used for category, tag, date, and author archives.
 *
 * @package GlitchTech
 */

get_header();
?>

<section style="padding-top:140px">
    <div class="gt-container">

        <!-- Archive header -->
        <div style="padding:60px 0 48px">
            <?php gt_section_tag( __( 'Archive', 'glitch-tech' ) ); ?>
            <h1 class="gt-h1 gt-reveal"><?php the_archive_title(); ?></h1>
            <?php the_archive_description( '<p style="color:var(--gt-gray-400);margin-top:12px;max-width:560px">', '</p>' ); ?>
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
                <p class="gt-body-lg" style="color:var(--gt-gray-400)"><?php esc_html_e( 'No posts found in this archive.', 'glitch-tech' ); ?></p>
                <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="gt-btn gt-btn-primary" style="margin-top:32px">
                    <?php esc_html_e( '← All Posts', 'glitch-tech' ); ?>
                </a>
            </div>

        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>
