<?php
/**
 * Glitch Tech — Search Results Page
 * Search form at top, results grid, no results state.
 *
 * @package GlitchTech
 */

get_header();

$search_query = get_search_query();
$result_count = $GLOBALS['wp_query']->found_posts;
?>

<section style="padding-top:140px">
    <div class="gt-container">

        <!-- Search header -->
        <div style="padding:60px 0 40px">
            <?php gt_section_tag( __( 'Search Results', 'glitch-tech' ) ); ?>
            <h1 class="gt-h2" style="margin-top:12px">
                <?php if ( $search_query ) : ?>
                    <?php printf( esc_html__( 'Results for: "%s"', 'glitch-tech' ), esc_html( $search_query ) ); ?>
                <?php else : ?>
                    <?php esc_html_e( 'Search', 'glitch-tech' ); ?>
                <?php endif; ?>
            </h1>
            <?php if ( $search_query ) : ?>
                <p style="color:var(--gt-gray-400);font-family:'JetBrains Mono',monospace;font-size:12px;letter-spacing:2px;margin-top:8px">
                    <?php printf( esc_html( _n( '%d result found', '%d results found', $result_count, 'glitch-tech' ) ), $result_count ); ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Search form -->
        <div style="max-width:600px;margin-bottom:64px">
            <form class="gt-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <label for="gt-search" class="screen-reader-text"><?php esc_html_e( 'Search', 'glitch-tech' ); ?></label>
                <input type="search"
                       id="gt-search"
                       class="gt-search-input"
                       name="s"
                       value="<?php echo esc_attr( $search_query ); ?>"
                       placeholder="<?php esc_attr_e( 'Search posts, portfolio, case studies...', 'glitch-tech' ); ?>"
                       autocomplete="off">
                <button type="submit" class="gt-search-submit">
                    <?php esc_html_e( 'Search', 'glitch-tech' ); ?>
                </button>
            </form>
        </div>

        <!-- Results -->
        <?php if ( have_posts() ) : ?>

            <div class="gt-blog-grid" data-stagger>
                <?php
                while ( have_posts() ) :
                    the_post();

                    if ( get_post_type() === 'portfolio' ) :
                        get_template_part( 'template-parts/components/card-portfolio' );
                    else :
                        get_template_part( 'template-parts/components/card-blog' );
                    endif;

                endwhile;
                ?>
            </div>

            <?php gt_pagination(); ?>

        <?php elseif ( $search_query ) : ?>

            <div style="text-align:center;padding:80px 0">
                <div style="font-size:64px;margin-bottom:24px">🔍</div>
                <h2 class="gt-h3" style="margin-bottom:16px">
                    <?php esc_html_e( 'No results found.', 'glitch-tech' ); ?>
                </h2>
                <p style="color:var(--gt-gray-400);margin-bottom:32px;max-width:400px;margin-left:auto;margin-right:auto">
                    <?php printf( esc_html__( 'We couldn\'t find anything for "%s". Try a different search term.', 'glitch-tech' ), esc_html( $search_query ) ); ?>
                </p>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="gt-btn gt-btn-primary">
                    <?php esc_html_e( '← Back Home', 'glitch-tech' ); ?>
                </a>
            </div>

        <?php else : ?>

            <div style="text-align:center;padding:40px 0">
                <p style="color:var(--gt-gray-400)"><?php esc_html_e( 'Enter a search term above to get started.', 'glitch-tech' ); ?></p>
            </div>

        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>
