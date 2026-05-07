<?php
/**
 * Glitch Tech — Case Studies Archive
 * Grid of case study cards with industry filter.
 *
 * @package GlitchTech
 */

get_header();

$industries = get_terms( [ 'taxonomy' => 'industry', 'hide_empty' => true ] );
?>

<section class="gt-section-sm gt-bg-dark gt-scanlines" style="padding-top:140px">
    <div class="gt-container">
        <?php gt_breadcrumbs(); ?>
        <div style="margin-top:32px">
            <?php gt_section_tag( __( 'Case Studies', 'glitch-tech' ) ); ?>
            <h1 class="gt-h1 gt-reveal">
                <?php esc_html_e( 'Real Results,', 'glitch-tech' ); ?><br>
                <span style="color:var(--gt-red)"><?php esc_html_e( 'Real Businesses', 'glitch-tech' ); ?></span>
            </h1>
        </div>
    </div>
</section>

<section class="gt-section">
    <div class="gt-container">

        <!-- Filter -->
        <?php if ( ! empty( $industries ) && ! is_wp_error( $industries ) ) : ?>
            <div class="gt-filter-bar gt-reveal" style="margin-bottom:48px">
                <button class="gt-filter-btn active" data-filter="all"><?php esc_html_e( 'All Industries', 'glitch-tech' ); ?></button>
                <?php foreach ( $industries as $industry ) : ?>
                    <button class="gt-filter-btn" data-filter="<?php echo esc_attr( $industry->slug ); ?>">
                        <?php echo esc_html( $industry->name ); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ( have_posts() ) : ?>

            <div class="gt-blog-grid" data-stagger>
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php
                    $industry_terms = wp_get_post_terms( get_the_ID(), 'industry' );
                    $ind_slug = ! empty( $industry_terms ) && ! is_wp_error( $industry_terms ) ? $industry_terms[0]->slug : '';
                    $ind_name = ! empty( $industry_terms ) && ! is_wp_error( $industry_terms ) ? $industry_terms[0]->name : '';
                    ?>
                    <article class="gt-blog-card" data-category="<?php echo esc_attr( $ind_slug ); ?>">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="gt-blog-card-img">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'gt-card', [ 'loading' => 'lazy' ] ); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        <div class="gt-blog-card-body">
                            <div class="gt-blog-cat"><?php echo esc_html( $ind_name ?: __( 'Case Study', 'glitch-tech' ) ); ?></div>
                            <h3 class="gt-blog-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p class="gt-blog-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
                            <div class="gt-blog-meta">
                                <span><?php echo esc_html( get_post_meta( get_the_ID(), '_gt_client', true ) ); ?></span>
                                <a href="<?php the_permalink(); ?>" style="color:var(--gt-cyan)">
                                    <?php esc_html_e( 'Read Case Study →', 'glitch-tech' ); ?>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php gt_pagination(); ?>

        <?php else : ?>
            <div style="text-align:center;padding:80px 0">
                <p style="color:var(--gt-gray-400)"><?php esc_html_e( 'Case studies coming soon.', 'glitch-tech' ); ?></p>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>
