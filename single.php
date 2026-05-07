<?php
/**
 * Glitch Tech — Single Blog Post
 * Article layout with reading time, related posts, share buttons.
 *
 * @package GlitchTech
 */

get_header();

$post_id  = get_the_ID();
$cats     = get_the_category();
$cat      = ! empty( $cats ) ? $cats[0] : null;
$reading  = gt_reading_time( $post_id );
$tags     = get_the_tags();

// Related posts
$related_args = [
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'post__not_in'   => [ $post_id ],
    'post_status'    => 'publish',
];
if ( $cat ) {
    $related_args['category__in'] = [ $cat->term_id ];
}
$related = get_posts( $related_args );
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="padding-top:80px">

    <!-- Article header -->
    <header class="gt-section-sm gt-bg-dark gt-scanlines">
        <div class="gt-container">
            <?php gt_breadcrumbs(); ?>
            <div class="gt-article-header" style="text-align:left;max-width:820px;margin-top:32px">

                <?php if ( $cat ) : ?>
                    <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="gt-blog-cat" style="display:inline-block;margin-bottom:16px">
                        <?php echo esc_html( $cat->name ); ?>
                    </a>
                <?php endif; ?>

                <h1 class="gt-h1 gt-reveal" style="margin-bottom:24px"><?php the_title(); ?></h1>

                <div style="display:flex;align-items:center;gap:24px;flex-wrap:wrap;margin-bottom:40px">
                    <div style="display:flex;align-items:center;gap:10px">
                        <?php echo get_avatar( get_the_author_meta( 'ID' ), 40, '', '', [ 'style' => 'border-radius:50%;border:2px solid var(--gt-border)' ] ); ?>
                        <div>
                            <div style="font-size:14px;font-weight:600"><?php the_author(); ?></div>
                            <div style="font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--gt-gray-400);letter-spacing:1px">
                                <?php echo esc_html( get_the_date() ); ?>
                            </div>
                        </div>
                    </div>
                    <div style="font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--gt-gray-400);letter-spacing:2px;text-transform:uppercase">
                        <?php echo esc_html( $reading ); ?>
                    </div>
                </div>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div style="border-radius:8px;overflow:hidden;aspect-ratio:16/7">
                        <?php the_post_thumbnail( 'gt-hero', [ 'style' => 'width:100%;height:100%;object-fit:cover', 'loading' => 'eager', 'alt' => esc_attr( get_the_title() ) ] ); ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </header>

    <!-- Article body -->
    <section style="padding:80px 0">
        <div class="gt-container">
            <div class="gt-article-body">
                <?php the_content(); ?>

                <!-- Tags -->
                <?php if ( $tags ) : ?>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:48px;padding-top:32px;border-top:1px solid var(--gt-border)">
                        <span style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--gt-gray-400);margin-right:8px">
                            <?php esc_html_e( 'Tags:', 'glitch-tech' ); ?>
                        </span>
                        <?php foreach ( $tags as $tag ) : ?>
                            <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"
                               style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:1px;text-transform:uppercase;padding:6px 14px;border:1px solid var(--gt-border);border-radius:3px;color:var(--gt-gray-400);transition:all 0.3s;text-decoration:none"
                               onmouseover="this.style.borderColor='var(--gt-cyan)';this.style.color='var(--gt-cyan)'"
                               onmouseout="this.style.borderColor='var(--gt-border)';this.style.color='var(--gt-gray-400)'">
                                #<?php echo esc_html( $tag->name ); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Share Bar -->
                <div class="gt-share-bar">
                    <span class="gt-share-label"><?php esc_html_e( 'Share:', 'glitch-tech' ); ?></span>
                    <button class="gt-share-btn" data-share="facebook">
                        <?php esc_html_e( 'Facebook', 'glitch-tech' ); ?>
                    </button>
                    <button class="gt-share-btn" data-share="linkedin">
                        <?php esc_html_e( 'LinkedIn', 'glitch-tech' ); ?>
                    </button>
                    <button class="gt-share-btn" data-share="copy">
                        <?php esc_html_e( 'Copy Link', 'glitch-tech' ); ?>
                    </button>
                </div>

                <!-- Author bio -->
                <div style="display:flex;gap:24px;align-items:flex-start;margin-top:48px;padding:32px;background:var(--gt-card);border:1px solid var(--gt-border);border-radius:8px">
                    <?php echo get_avatar( get_the_author_meta( 'ID' ), 64, '', '', [ 'style' => 'border-radius:8px;flex-shrink:0' ] ); ?>
                    <div>
                        <div style="font-family:'Syne',sans-serif;font-size:16px;font-weight:600;margin-bottom:4px"><?php the_author(); ?></div>
                        <div style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--gt-cyan);margin-bottom:10px">
                            <?php esc_html_e( 'Glitch Tech Team', 'glitch-tech' ); ?>
                        </div>
                        <p style="font-size:14px;color:var(--gt-gray-400);line-height:1.7"><?php echo wp_kses_post( get_the_author_meta( 'description' ) ); ?></p>
                    </div>
                </div>

            </div><!-- /.gt-article-body -->

            <?php comments_template(); ?>

        </div>
    </section>

    <!-- Related Posts -->
    <?php if ( ! empty( $related ) ) : ?>
        <section class="gt-section-sm gt-bg-dark" style="border-top:1px solid var(--gt-border)">
            <div class="gt-container">
                <h3 class="gt-h3" style="margin-bottom:40px"><?php esc_html_e( 'Related Articles', 'glitch-tech' ); ?></h3>
                <div class="gt-blog-grid">
                    <?php
                    foreach ( $related as $related_post ) :
                        setup_postdata( $related_post );
                        get_template_part( 'template-parts/components/card-blog' );
                    endforeach;
                    wp_reset_postdata();
                    ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</article>

<?php get_footer(); ?>
