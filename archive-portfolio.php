<?php
/**
 * Glitch Tech — Portfolio Archive
 * Filter buttons + masonry/grid with pagination.
 *
 * @package GlitchTech
 */

get_header();

// Get all portfolio categories for filter
$portfolio_cats = get_terms( [ 'taxonomy' => 'portfolio_category', 'hide_empty' => true ] );
?>

<!-- Hero -->
<section class="gt-section-sm gt-bg-dark gt-scanlines" style="padding-top:140px">
    <div class="gt-container">
        <?php gt_breadcrumbs(); ?>
        <div style="margin-top:32px">
            <?php gt_section_tag( __( 'Our Work', 'glitch-tech' ) ); ?>
            <h1 class="gt-h1 gt-reveal">
                <?php esc_html_e( 'Projects That', 'glitch-tech' ); ?><br>
                <span style="color:var(--gt-cyan)"><?php esc_html_e( 'Break the Mold', 'glitch-tech' ); ?></span>
            </h1>
        </div>
    </div>
</section>

<!-- Filter + Grid -->
<section class="gt-section">
    <div class="gt-container">

        <!-- Filter bar -->
        <div class="gt-filter-bar gt-reveal" style="margin-bottom:48px">
            <button class="gt-filter-btn active" data-filter="all">
                <?php esc_html_e( 'All Work', 'glitch-tech' ); ?>
            </button>
            <?php if ( ! is_wp_error( $portfolio_cats ) ) : ?>
                <?php foreach ( $portfolio_cats as $cat ) : ?>
                    <button class="gt-filter-btn" data-filter="<?php echo esc_attr( $cat->slug ); ?>">
                        <?php echo esc_html( $cat->name ); ?>
                    </button>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Portfolio grid -->
        <?php if ( have_posts() ) : ?>

            <div class="gt-portfolio-grid" data-stagger>
                <?php
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/components/card-portfolio' );
                endwhile;
                ?>
            </div>

            <?php gt_pagination(); ?>

        <?php else : ?>

            <div style="text-align:center;padding:80px 0">
                <p class="gt-body-lg" style="color:var(--gt-gray-400)"><?php esc_html_e( 'No portfolio items found. Check back soon.', 'glitch-tech' ); ?></p>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="gt-btn gt-btn-primary" style="margin-top:32px">
                    <?php esc_html_e( '← Back Home', 'glitch-tech' ); ?>
                </a>
            </div>

        <?php endif; ?>

    </div>
</section>

<?php get_template_part( 'template-parts/homepage/cta' ); ?>
<?php get_footer(); ?>
