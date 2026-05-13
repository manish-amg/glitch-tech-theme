<?php
/**
 * Glitch Tech — Homepage Testimonials Slider
 * Section headings editable via Settings → Glitch Tech Settings → Homepage tab.
 * Testimonial content pulled from Testimonial CPT with demo fallback.
 *
 * @package GlitchTech
 */

$section_tag = gt_option( 'gt_testimonials_tag',      '// Client Stories' );
$heading1    = gt_option( 'gt_testimonials_heading1',  __( 'What Our Clients', 'glitch-tech' ) );
$heading2    = gt_option( 'gt_testimonials_heading2',  __( 'Actually Say',     'glitch-tech' ) );

// Pull from Testimonial CPT
$testimonials_query = get_posts( [
    'post_type'              => 'testimonial',
    'posts_per_page'         => 6,
    'post_status'            => 'publish',
    'orderby'                => 'date',
    'order'                  => 'DESC',
    'update_post_meta_cache' => false,
    'update_post_term_cache' => false,
] );

if ( ! empty( $testimonials_query ) ) {
    $testimonials = [];
    foreach ( $testimonials_query as $t ) {
        $author    = get_post_meta( $t->ID, '_gt_client_name', true ) ?: get_the_title( $t );
        $company   = get_post_meta( $t->ID, '_gt_company', true );
        $role      = get_post_meta( $t->ID, '_gt_role', true );
        $rating    = max( 1, min( 5, (int) ( get_post_meta( $t->ID, '_gt_rating', true ) ?: 5 ) ) );
        $video_url = get_post_meta( $t->ID, '_gt_video_url', true );
        $photo_url = get_post_meta( $t->ID, '_gt_client_image_url', true );
        $byline    = implode( ', ', array_filter( [ $role, $company ] ) );

        $testimonials[] = [
            'quote'     => get_the_excerpt( $t ) ?: wp_trim_words( get_the_content( null, false, $t ), 50, '...' ),
            'author'    => $author,
            'byline'    => $byline,
            'rating'    => $rating,
            'photo_url' => $photo_url,
            'video_url' => $video_url,
        ];
    }
} else {
    // Demo fallback — shown until real testimonials are added
    $testimonials = [
        [
            'quote'     => __( 'Glitch Tech transformed our brand from invisible to unmissable. Our leads doubled within the first 3 months.', 'glitch-tech' ),
            'author'    => 'Rohan Shrestha',
            'byline'    => 'Founder, TravelNepal Co.',
            'rating'    => 5,
            'photo_url' => '',
            'video_url' => '',
        ],
        [
            'quote'     => __( "The website they built for us is not just beautiful — it's fast, converts, and ranks on Google. Worth every rupee.", 'glitch-tech' ),
            'author'    => 'Priya Maharjan',
            'byline'    => 'Owner, Himalayan Kitchen',
            'rating'    => 5,
            'photo_url' => '',
            'video_url' => '',
        ],
        [
            'quote'     => __( 'Their social media strategy grew our Instagram from 2K to 28K followers in 6 months. Phenomenal team.', 'glitch-tech' ),
            'author'    => 'Anil Tamang',
            'byline'    => 'Director, Kathmandu Apparel',
            'rating'    => 5,
            'photo_url' => '',
            'video_url' => '',
        ],
    ];
}
?>

<section class="gt-section" id="testimonials">
    <div class="gt-container">

        <div style="text-align:center;max-width:640px;margin:0 auto 64px" class="gt-reveal">
            <?php gt_section_tag( $section_tag ); ?>
            <h2 class="gt-h2 gt-section-heading">
                <?php echo esc_html( $heading1 ); ?><br>
                <em style="font-style:normal;color:var(--gt-cyan)"><?php echo esc_html( $heading2 ); ?></em>
            </h2>
        </div>

        <div class="gt-testimonial-slider gt-reveal"
             role="region"
             aria-label="<?php esc_attr_e( 'Client Testimonials', 'glitch-tech' ); ?>"
             aria-live="polite">

            <div class="gt-testimonial-track">
                <?php foreach ( $testimonials as $i => $testimonial ) : ?>
                    <div class="gt-testimonial-item"
                         role="group"
                         aria-label="<?php echo esc_attr( sprintf( __( 'Testimonial %1$d of %2$d', 'glitch-tech' ), $i + 1, count( $testimonials ) ) ); ?>">

                        <!-- Stars -->
                        <div class="gt-testimonial-stars"
                             aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'glitch-tech' ), $testimonial['rating'] ) ); ?>">
                            <?php
                            for ( $s = 1; $s <= 5; $s++ ) {
                                echo '<span aria-hidden="true" style="color:' . ( $s <= $testimonial['rating'] ? '#FF3B3B' : '#333' ) . '">★</span>';
                            }
                            ?>
                        </div>

                        <!-- Quote -->
                        <blockquote class="gt-testimonial-quote">
                            <?php echo wp_kses_post( $testimonial['quote'] ); ?>
                        </blockquote>

                        <!-- Author photo + name -->
                        <div class="gt-testimonial-author-wrap" style="display:flex;align-items:center;gap:12px;justify-content:center;margin-top:24px;">
                            <?php if ( $testimonial['photo_url'] ) : ?>
                                <img src="<?php echo esc_url( $testimonial['photo_url'] ); ?>"
                                     alt="<?php echo esc_attr( $testimonial['author'] ); ?>"
                                     width="48" height="48"
                                     style="width:48px;height:48px;border-radius:50%;object-fit:cover;border:2px solid var(--gt-red);"
                                     loading="lazy">
                            <?php endif; ?>
                            <div>
                                <div class="gt-testimonial-author"><?php echo esc_html( $testimonial['author'] ); ?></div>
                                <?php if ( $testimonial['byline'] ) : ?>
                                    <div class="gt-testimonial-company"><?php echo esc_html( $testimonial['byline'] ); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Video trigger -->
                        <?php if ( $testimonial['video_url'] ) : ?>
                            <div style="text-align:center;margin-top:16px;">
                                <button type="button"
                                        class="gt-testimonial-video-trigger"
                                        data-video-src="<?php echo esc_url( $testimonial['video_url'] ); ?>"
                                        aria-label="<?php echo esc_attr( sprintf( __( 'Watch video testimonial from %s', 'glitch-tech' ), $testimonial['author'] ) ); ?>">
                                    ▶ <?php esc_html_e( 'Watch video', 'glitch-tech' ); ?>
                                </button>
                            </div>
                        <?php endif; ?>

                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Dot navigation -->
            <?php if ( count( $testimonials ) > 1 ) : ?>
                <div class="gt-testimonial-dots"
                     role="tablist"
                     aria-label="<?php esc_attr_e( 'Testimonial navigation', 'glitch-tech' ); ?>">
                    <?php foreach ( $testimonials as $i => $_ ) : ?>
                        <button class="gt-testimonial-dot <?php echo 0 === $i ? 'active' : ''; ?>"
                                role="tab"
                                aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
                                aria-label="<?php echo esc_attr( sprintf( __( 'Testimonial %d', 'glitch-tech' ), $i + 1 ) ); ?>">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>

    </div>
</section>
