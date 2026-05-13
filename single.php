<?php
/**
 * Glitch Tech — Single Blog Post Template
 * Full hero, content (.gt-prose), author bio, related posts, share buttons, comments, prev/next nav.
 *
 * @package GlitchTech
 */

get_header();

while ( have_posts() ) :
    the_post();

    $post_id     = get_the_ID();
    $author_id   = (int) get_the_author_meta( 'ID' );
    $author_name = get_the_author();
    $author_bio  = get_the_author_meta( 'description' );
    $author_url  = get_author_posts_url( $author_id );
    $read_time   = gt_reading_time( $post_id );
    $categories  = get_the_category();
    $tags        = get_the_tags();
    $post_date   = get_the_date( 'F j, Y' );

    // Related posts — same category, exclude current
    $cat_ids     = wp_list_pluck( $categories, 'term_id' );
    $related_q   = new WP_Query( [
        'post_type'      => 'post',
        'posts_per_page' => 3,
        'post__not_in'   => [ $post_id ],
        'category__in'   => $cat_ids,
        'orderby'        => 'rand',
        'no_found_rows'  => true,
    ] );
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'gt-single-post' ); ?> style="padding-top:80px">

    <!-- Breadcrumbs -->
    <div class="gt-container" style="padding-top:32px">
        <?php gt_breadcrumbs(); ?>
    </div>

    <!-- Post Hero -->
    <header class="gt-post-hero">
        <div class="gt-container">
            <div class="gt-post-hero-inner">

                <!-- Categories -->
                <?php if ( ! empty( $categories ) ) : ?>
                    <div class="gt-post-cats">
                        <?php foreach ( $categories as $cat ) : ?>
                            <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="gt-blog-cat">
                                <?php echo esc_html( $cat->name ); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <h1 class="gt-h1 gt-reveal gt-post-title"><?php the_title(); ?></h1>

                <?php if ( has_excerpt() ) : ?>
                    <p class="gt-post-excerpt"><?php the_excerpt(); ?></p>
                <?php endif; ?>

                <!-- Meta bar -->
                <div class="gt-post-meta-bar">
                    <div class="gt-post-meta-author">
                        <?php echo get_avatar( $author_id, 40, '', esc_attr( $author_name ), [ 'class' => 'gt-author-avatar-sm' ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        <span>
                            <?php esc_html_e( 'By', 'glitch-tech' ); ?>
                            <a href="<?php echo esc_url( $author_url ); ?>"><?php echo esc_html( $author_name ); ?></a>
                        </span>
                    </div>
                    <span class="gt-post-meta-sep" aria-hidden="true">·</span>
                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( $post_date ); ?></time>
                    <span class="gt-post-meta-sep" aria-hidden="true">·</span>
                    <span class="gt-post-readtime"><?php echo esc_html( $read_time ); ?></span>
                </div>

            </div>
        </div>
    </header>

    <!-- Featured Image (16/9) -->
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="gt-container">
            <div class="gt-post-featured-img">
                <?php the_post_thumbnail( 'gt-hero', [ 'loading' => 'eager', 'alt' => esc_attr( get_the_title() ) ] ); ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Post Body + Sidebar Layout -->
    <section class="gt-section">
        <div class="gt-container">
            <div class="gt-post-layout">

                <!-- Article Content -->
                <div class="gt-post-content">

                    <!-- Prose content -->
                    <div class="gt-prose">
                        <?php the_content(); ?>
                    </div>

                    <!-- Tags -->
                    <?php if ( $tags && ! is_wp_error( $tags ) ) : ?>
                        <div class="gt-post-tags">
                            <span class="gt-post-tags-label"><?php esc_html_e( 'Tags:', 'glitch-tech' ); ?></span>
                            <?php foreach ( $tags as $tag ) : ?>
                                <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="gt-tag-pill">
                                    #<?php echo esc_html( $tag->name ); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Share Buttons -->
                    <div class="gt-share-bar">
                        <span class="gt-share-label"><?php esc_html_e( 'Share:', 'glitch-tech' ); ?></span>

                        <button class="gt-share-btn" data-share="twitter" aria-label="<?php esc_attr_e( 'Share on X/Twitter', 'glitch-tech' ); ?>">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.73-8.835L1.254 2.25H8.08l4.259 5.63L18.244 2.25zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77z"/></svg>
                            <?php esc_html_e( 'X/Twitter', 'glitch-tech' ); ?>
                        </button>

                        <button class="gt-share-btn" data-share="linkedin" aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'glitch-tech' ); ?>">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            <?php esc_html_e( 'LinkedIn', 'glitch-tech' ); ?>
                        </button>

                        <button class="gt-share-btn" data-share="facebook" aria-label="<?php esc_attr_e( 'Share on Facebook', 'glitch-tech' ); ?>">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            <?php esc_html_e( 'Facebook', 'glitch-tech' ); ?>
                        </button>

                        <button class="gt-share-btn" data-share="copy" aria-label="<?php esc_attr_e( 'Copy link', 'glitch-tech' ); ?>">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
                            <?php esc_html_e( 'Copy Link', 'glitch-tech' ); ?>
                        </button>
                    </div>

                    <!-- Prev/Next Navigation -->
                    <nav class="gt-post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'glitch-tech' ); ?>">
                        <?php
                        $prev_post = get_previous_post( true );
                        $next_post = get_next_post( true );
                        ?>
                        <?php if ( $prev_post ) : ?>
                            <a href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>" class="gt-post-nav-item gt-post-nav-prev">
                                <span class="gt-post-nav-label">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
                                    <?php esc_html_e( 'Previous', 'glitch-tech' ); ?>
                                </span>
                                <span class="gt-post-nav-title"><?php echo esc_html( get_the_title( $prev_post->ID ) ); ?></span>
                            </a>
                        <?php endif; ?>
                        <?php if ( $next_post ) : ?>
                            <a href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>" class="gt-post-nav-item gt-post-nav-next">
                                <span class="gt-post-nav-label">
                                    <?php esc_html_e( 'Next', 'glitch-tech' ); ?>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                                </span>
                                <span class="gt-post-nav-title"><?php echo esc_html( get_the_title( $next_post->ID ) ); ?></span>
                            </a>
                        <?php endif; ?>
                    </nav>

                    <!-- Author Bio Box -->
                    <div class="gt-author-bio">
                        <div class="gt-author-bio-avatar">
                            <?php echo get_avatar( $author_id, 80, '', esc_attr( $author_name ), [ 'class' => 'gt-author-bio-img' ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </div>
                        <div class="gt-author-bio-content">
                            <div class="gt-author-bio-label"><?php esc_html_e( '// Written by', 'glitch-tech' ); ?></div>
                            <h4 class="gt-author-bio-name">
                                <a href="<?php echo esc_url( $author_url ); ?>"><?php echo esc_html( $author_name ); ?></a>
                            </h4>
                            <?php if ( $author_bio ) : ?>
                                <p class="gt-author-bio-text"><?php echo wp_kses_post( $author_bio ); ?></p>
                            <?php endif; ?>
                            <a href="<?php echo esc_url( $author_url ); ?>" class="gt-author-bio-link">
                                <?php esc_html_e( 'View all posts →', 'glitch-tech' ); ?>
                            </a>
                        </div>
                    </div>

                    <!-- Comments -->
                    <?php if ( comments_open() || get_comments_number() ) : ?>
                        <div class="gt-comments-wrap">
                            <?php comments_template(); ?>
                        </div>
                    <?php endif; ?>

                </div><!-- /.gt-post-content -->

                <!-- Sidebar -->
                <aside class="gt-post-sidebar">

                    <!-- Table of Contents -->
                    <div class="gt-toc-box" id="gt-toc">
                        <div class="gt-sidebar-widget-title"><?php esc_html_e( 'In this article', 'glitch-tech' ); ?></div>
                        <nav class="gt-toc-nav" id="gt-toc-nav" aria-label="<?php esc_attr_e( 'Table of contents', 'glitch-tech' ); ?>"></nav>
                    </div>

                    <!-- Recent Posts -->
                    <div class="gt-sidebar-widget">
                        <h4 class="gt-sidebar-widget-title"><?php esc_html_e( 'Latest Articles', 'glitch-tech' ); ?></h4>
                        <?php
                        $recent = get_posts( [
                            'numberposts' => 4,
                            'post__not_in' => [ $post_id ],
                        ] );
                        if ( $recent ) :
                        ?>
                            <ul class="gt-recent-posts-list">
                                <?php foreach ( $recent as $rp ) : ?>
                                    <li class="gt-recent-post-item">
                                        <?php if ( has_post_thumbnail( $rp->ID ) ) : ?>
                                            <a href="<?php echo esc_url( get_permalink( $rp->ID ) ); ?>" class="gt-recent-post-thumb" tabindex="-1" aria-hidden="true">
                                                <?php echo get_the_post_thumbnail( $rp->ID, [ 60, 60 ], [ 'loading' => 'lazy', 'alt' => '' ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                            </a>
                                        <?php endif; ?>
                                        <div class="gt-recent-post-info">
                                            <a href="<?php echo esc_url( get_permalink( $rp->ID ) ); ?>" class="gt-recent-post-title">
                                                <?php echo esc_html( get_the_title( $rp->ID ) ); ?>
                                            </a>
                                            <span class="gt-recent-post-date"><?php echo esc_html( get_the_date( 'M j, Y', $rp->ID ) ); ?></span>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <!-- Categories Widget -->
                    <div class="gt-sidebar-widget">
                        <h4 class="gt-sidebar-widget-title"><?php esc_html_e( 'Categories', 'glitch-tech' ); ?></h4>
                        <ul class="gt-category-list">
                            <?php
                            $all_cats = get_categories( [ 'orderby' => 'count', 'order' => 'DESC', 'hide_empty' => true ] );
                            foreach ( $all_cats as $sidebar_cat ) :
                            ?>
                                <li>
                                    <a href="<?php echo esc_url( get_category_link( $sidebar_cat->term_id ) ); ?>">
                                        <?php echo esc_html( $sidebar_cat->name ); ?>
                                        <span class="gt-cat-count"><?php echo esc_html( $sidebar_cat->count ); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Sidebar CTA -->
                    <div class="gt-sidebar-cta">
                        <div class="gt-sidebar-cta-label"><?php esc_html_e( '// Ready to grow?', 'glitch-tech' ); ?></div>
                        <h4><?php esc_html_e( 'Let\'s build something great together.', 'glitch-tech' ); ?></h4>
                        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="gt-btn gt-btn-primary gt-magnetic">
                            <?php esc_html_e( 'Start a Project →', 'glitch-tech' ); ?>
                        </a>
                    </div>

                </aside><!-- /.gt-post-sidebar -->

            </div><!-- /.gt-post-layout -->
        </div><!-- /.gt-container -->
    </section>

    <!-- Related Posts -->
    <?php if ( $related_q->have_posts() ) : ?>
        <section class="gt-section gt-bg-dark" style="border-top:1px solid var(--gt-border)">
            <div class="gt-container">
                <span class="gt-section-tag"><?php esc_html_e( '// Related Reading', 'glitch-tech' ); ?></span>
                <h3 class="gt-h3" style="margin-bottom:48px"><?php esc_html_e( 'You Might Also Like', 'glitch-tech' ); ?></h3>
                <div class="gt-blog-grid">
                    <?php
                    while ( $related_q->have_posts() ) :
                        $related_q->the_post();
                        get_template_part( 'template-parts/components/card-blog' );
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</article>

<?php
endwhile;
get_footer();
