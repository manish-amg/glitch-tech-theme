<?php
/**
 * Glitch Tech — Search Results Page
 * Tabbed results: All / Blog Posts / Portfolio / Case Studies.
 *
 * @package GlitchTech
 */

get_header();

$search_query = get_search_query();

// Run separate queries per content type for tabbed display
$all_results_q = new WP_Query( [
    'post_type'      => [ 'post', 'portfolio', 'case_study' ],
    'posts_per_page' => 24,
    's'              => $search_query,
] );
$total_found = $all_results_q->found_posts;

$blog_q = new WP_Query( [
    'post_type'               => 'post',
    'posts_per_page'          => 24,
    's'                       => $search_query,
    'no_found_rows'           => true,
    'update_post_meta_cache'  => false,
    'update_post_term_cache'  => false,
] );
$portfolio_q = new WP_Query( [
    'post_type'               => 'portfolio',
    'posts_per_page'          => 24,
    's'                       => $search_query,
    'no_found_rows'           => true,
    'update_post_meta_cache'  => false,
    'update_post_term_cache'  => false,
] );
$case_q = new WP_Query( [
    'post_type'               => 'case_study',
    'posts_per_page'          => 24,
    's'                       => $search_query,
    'no_found_rows'           => true,
    'update_post_meta_cache'  => false,
    'update_post_term_cache'  => false,
] );
?>

<section class="gt-search-page" style="padding-top:140px">
    <div class="gt-container">

        <!-- Search Header -->
        <div class="gt-search-header">
            <span class="gt-section-tag"><?php esc_html_e( '// Search', 'glitch-tech' ); ?></span>
            <h1 class="gt-h2" style="margin-top:12px">
                <?php if ( $search_query ) : ?>
                    <?php
                    printf(
                        /* translators: %s search term */
                        esc_html__( 'Results for: "%s"', 'glitch-tech' ),
                        esc_html( $search_query )
                    );
                    ?>
                <?php else : ?>
                    <?php esc_html_e( 'Search', 'glitch-tech' ); ?>
                <?php endif; ?>
            </h1>
            <?php if ( $search_query && $total_found > 0 ) : ?>
                <p class="gt-search-count">
                    <?php
                    printf(
                        /* translators: %d number of results */
                        esc_html( _n( '%d result found', '%d results found', $total_found, 'glitch-tech' ) ),
                        (int) $total_found
                    );
                    ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Search Form -->
        <div class="gt-search-form-wrap">
            <form class="gt-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <label for="gt-search-input" class="screen-reader-text"><?php esc_html_e( 'Search site', 'glitch-tech' ); ?></label>
                <input type="search"
                       id="gt-search-input"
                       class="gt-search-input gt-form-input"
                       name="s"
                       value="<?php echo esc_attr( $search_query ); ?>"
                       placeholder="<?php esc_attr_e( 'Search posts, portfolio, case studies...', 'glitch-tech' ); ?>"
                       autocomplete="off">
                <button type="submit" class="gt-btn gt-btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                    <?php esc_html_e( 'Search', 'glitch-tech' ); ?>
                </button>
            </form>
        </div>

        <?php if ( $search_query && $total_found > 0 ) : ?>

            <!-- Tab Navigation -->
            <div class="gt-search-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Filter search results', 'glitch-tech' ); ?>">
                <button class="gt-search-tab active" data-tab="all" role="tab" aria-selected="true" aria-controls="gt-tab-all">
                    <?php esc_html_e( 'All', 'glitch-tech' ); ?>
                    <span class="gt-tab-count"><?php echo (int) $total_found; ?></span>
                </button>
                <?php if ( $blog_q->found_posts > 0 ) : ?>
                    <button class="gt-search-tab" data-tab="blog" role="tab" aria-selected="false" aria-controls="gt-tab-blog">
                        <?php esc_html_e( 'Blog', 'glitch-tech' ); ?>
                        <span class="gt-tab-count"><?php echo (int) $blog_q->found_posts; ?></span>
                    </button>
                <?php endif; ?>
                <?php if ( $portfolio_q->found_posts > 0 ) : ?>
                    <button class="gt-search-tab" data-tab="portfolio" role="tab" aria-selected="false" aria-controls="gt-tab-portfolio">
                        <?php esc_html_e( 'Portfolio', 'glitch-tech' ); ?>
                        <span class="gt-tab-count"><?php echo (int) $portfolio_q->found_posts; ?></span>
                    </button>
                <?php endif; ?>
                <?php if ( $case_q->found_posts > 0 ) : ?>
                    <button class="gt-search-tab" data-tab="case-studies" role="tab" aria-selected="false" aria-controls="gt-tab-case-studies">
                        <?php esc_html_e( 'Case Studies', 'glitch-tech' ); ?>
                        <span class="gt-tab-count"><?php echo (int) $case_q->found_posts; ?></span>
                    </button>
                <?php endif; ?>
            </div>

            <!-- Tab: All Results -->
            <div id="gt-tab-all" class="gt-search-tab-panel active" role="tabpanel">
                <div class="gt-search-results-grid">
                    <?php
                    while ( $all_results_q->have_posts() ) :
                        $all_results_q->the_post();
                        $ptype = get_post_type();
                        $badge = 'post' === $ptype ? __( 'Blog', 'glitch-tech' ) : ( 'portfolio' === $ptype ? __( 'Portfolio', 'glitch-tech' ) : __( 'Case Study', 'glitch-tech' ) );
                    ?>
                        <article class="gt-search-result-card">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>" class="gt-search-result-thumb" tabindex="-1" aria-hidden="true">
                                    <?php the_post_thumbnail( 'gt-card', [ 'loading' => 'lazy', 'alt' => '' ] ); ?>
                                </a>
                            <?php endif; ?>
                            <div class="gt-search-result-body">
                                <span class="gt-search-type-badge"><?php echo esc_html( $badge ); ?></span>
                                <h3 class="gt-search-result-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <p class="gt-search-result-excerpt"><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 18, '...' ) ); ?></p>
                                <span class="gt-search-result-date"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
                            </div>
                        </article>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </div>

            <!-- Tab: Blog -->
            <?php if ( $blog_q->found_posts > 0 ) : ?>
                <div id="gt-tab-blog" class="gt-search-tab-panel" role="tabpanel" hidden>
                    <div class="gt-search-results-grid">
                        <?php
                        while ( $blog_q->have_posts() ) :
                            $blog_q->the_post();
                        ?>
                            <article class="gt-search-result-card">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <a href="<?php the_permalink(); ?>" class="gt-search-result-thumb" tabindex="-1" aria-hidden="true">
                                        <?php the_post_thumbnail( 'gt-card', [ 'loading' => 'lazy', 'alt' => '' ] ); ?>
                                    </a>
                                <?php endif; ?>
                                <div class="gt-search-result-body">
                                    <span class="gt-search-type-badge"><?php esc_html_e( 'Blog', 'glitch-tech' ); ?></span>
                                    <h3 class="gt-search-result-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h3>
                                    <p class="gt-search-result-excerpt"><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 18, '...' ) ); ?></p>
                                    <span class="gt-search-result-date"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
                                </div>
                            </article>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Tab: Portfolio -->
            <?php if ( $portfolio_q->found_posts > 0 ) : ?>
                <div id="gt-tab-portfolio" class="gt-search-tab-panel" role="tabpanel" hidden>
                    <div class="gt-search-results-grid">
                        <?php
                        while ( $portfolio_q->have_posts() ) :
                            $portfolio_q->the_post();
                        ?>
                            <article class="gt-search-result-card">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <a href="<?php the_permalink(); ?>" class="gt-search-result-thumb" tabindex="-1" aria-hidden="true">
                                        <?php the_post_thumbnail( 'gt-card', [ 'loading' => 'lazy', 'alt' => '' ] ); ?>
                                    </a>
                                <?php endif; ?>
                                <div class="gt-search-result-body">
                                    <span class="gt-search-type-badge gt-badge-portfolio"><?php esc_html_e( 'Portfolio', 'glitch-tech' ); ?></span>
                                    <h3 class="gt-search-result-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h3>
                                    <p class="gt-search-result-excerpt"><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 18, '...' ) ); ?></p>
                                    <span class="gt-search-result-date"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
                                </div>
                            </article>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Tab: Case Studies -->
            <?php if ( $case_q->found_posts > 0 ) : ?>
                <div id="gt-tab-case-studies" class="gt-search-tab-panel" role="tabpanel" hidden>
                    <div class="gt-search-results-grid">
                        <?php
                        while ( $case_q->have_posts() ) :
                            $case_q->the_post();
                        ?>
                            <article class="gt-search-result-card">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <a href="<?php the_permalink(); ?>" class="gt-search-result-thumb" tabindex="-1" aria-hidden="true">
                                        <?php the_post_thumbnail( 'gt-card', [ 'loading' => 'lazy', 'alt' => '' ] ); ?>
                                    </a>
                                <?php endif; ?>
                                <div class="gt-search-result-body">
                                    <span class="gt-search-type-badge gt-badge-case"><?php esc_html_e( 'Case Study', 'glitch-tech' ); ?></span>
                                    <h3 class="gt-search-result-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h3>
                                    <p class="gt-search-result-excerpt"><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 18, '...' ) ); ?></p>
                                    <span class="gt-search-result-date"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
                                </div>
                            </article>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </div>
                </div>
            <?php endif; ?>

        <?php elseif ( $search_query ) : ?>

            <!-- Empty State -->
            <div class="gt-search-empty">
                <div class="gt-search-empty-icon" aria-hidden="true">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/><path d="M8 11h6M11 8v6" opacity=".4"/></svg>
                </div>
                <h2 class="gt-h3">
                    <?php esc_html_e( 'No results found.', 'glitch-tech' ); ?>
                </h2>
                <p>
                    <?php
                    printf(
                        /* translators: %s search term */
                        esc_html__( 'We couldn\'t find anything for "%s". Try a different search term.', 'glitch-tech' ),
                        esc_html( $search_query )
                    );
                    ?>
                </p>
                <div style="display:flex;gap:16px;flex-wrap:wrap;justify-content:center;margin-top:32px">
                    <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="gt-btn gt-btn-ghost">
                        <?php esc_html_e( 'Browse Blog', 'glitch-tech' ); ?>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="gt-btn gt-btn-ghost">
                        <?php esc_html_e( 'See Our Work', 'glitch-tech' ); ?>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="gt-btn gt-btn-primary">
                        <?php esc_html_e( '← Back Home', 'glitch-tech' ); ?>
                    </a>
                </div>
            </div>

        <?php else : ?>

            <div style="text-align:center;padding:40px 0;color:var(--gt-gray-400)">
                <?php esc_html_e( 'Enter a search term above to get started.', 'glitch-tech' ); ?>
            </div>

        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>
