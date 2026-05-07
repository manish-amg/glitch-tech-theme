<?php
/**
 * Glitch Tech — Generic Page Template
 * Used for standard pages without a specific template.
 *
 * @package GlitchTech
 */

get_header();
?>

<article id="page-<?php the_ID(); ?>" <?php post_class(); ?> style="padding-top:80px">

    <!-- Page hero -->
    <header class="gt-section-sm gt-bg-dark gt-scanlines">
        <div class="gt-container">
            <?php gt_breadcrumbs(); ?>
            <div style="margin-top:32px;max-width:760px">
                <?php gt_section_tag( '' ); ?>
                <h1 class="gt-h1 gt-reveal"><?php the_title(); ?></h1>
            </div>
            <?php if ( has_post_thumbnail() ) : ?>
                <div style="margin-top:48px;border-radius:8px;overflow:hidden;max-height:500px">
                    <?php the_post_thumbnail( 'gt-hero', [ 'style' => 'width:100%;height:100%;object-fit:cover', 'loading' => 'eager' ] ); ?>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <!-- Page content -->
    <section class="gt-section">
        <div class="gt-container">
            <div class="gt-article-body">
                <?php the_content(); ?>
            </div>
        </div>
    </section>

</article>

<?php get_footer(); ?>
