<?php
/**
 * Glitch Tech — Homepage Testimonials Slider
 * Auto-advancing slider with dot navigation. Pulls from CPT or uses defaults.
 *
 * @package GlitchTech
 */

// Try to get from CPT first
$testimonials_query = get_posts( [
    'post_type'      => 'testimonial',
    'posts_per_page' => 5,
    'post_status'    => 'publish',
] );

// Fall back to demo data if no testimonials entered
if ( empty( $testimonials_query ) ) {
    $testimonials = [
        [
            'quote'   => __( 'Glitch Tech transformed our brand from invisible to unmissable. Our leads doubled within the first 3 months.', 'glitch-tech' ),
            'author'  => 'Rohan Shrestha',
            'company' => 'TravelNepal Co.',
            'rating'  => 5,
        ],
        [
            'quote'   => __( 'The website they built for us is not just beautiful — it\'s fast, converts, and ranks on Google. Worth every rupee.', 'glitch-tech' ),
            'author'  => 'Priya Maharjan',
            'company' => 'Himalayan Kitchen',
            'rating'  => 5,
        ],
        [
            'quote'   => __( 'Their social media strategy grew our Instagram from 2K to 28K followers in 6 months. Phenomenal team.', 'glitch-tech' ),
            'author'  => 'Anil Tamang',
            'company' => 'Kathmandu Apparel',
            'rating'  => 5,
        ],
    ];
} else {
    $testimonials = [];
    foreach ( $testimonials_query as $t ) {
        $testimonials[] = [
            'quote'   => get_the_content( null, false, $t ),
            'author'  => get_post_meta( $t->ID, '_gt_client_name', true ) ?: get_the_title( $t ),
            'company' => get_post_meta( $t->ID, '_gt_company', true ) ?: '',
            'rating'  => (int) ( get_post_meta( $t->ID, '_gt_rating', true ) ?: 5 ),
        ];
    }
}
?>

<section class="gt-section" id="testimonials">
    <div class="gt-container">

        <div style="text-align:center;max-width:640px;margin:0 auto 64px" class="gt-reveal">
            <?php gt_section_tag( __( 'Client Stories', 'glitch-tech' ) ); ?>
            <h2 class="gt-h2 gt-section-heading">
                <?php esc_html_e( 'What Our Clients', 'glitch-tech' ); ?><br>
                <em style="font-style:normal;color:var(--gt-cyan)"><?php esc_html_e( 'Actually Say', 'glitch-tech' ); ?></em>
            </h2>
        </div>

        <div class="gt-testimonial-slider gt-reveal" role="region" aria-label="<?php esc_attr_e( 'Client Testimonials', 'glitch-tech' ); ?>">
            <div class="gt-testimonial-track">
                <?php foreach ( $testimonials as $i => $testimonial ) : ?>
                    <div class="gt-testimonial-item" role="group" aria-label="<?php echo esc_attr( sprintf( __( 'Testimonial %d of %d', 'glitch-tech' ), $i + 1, count( $testimonials ) ) ); ?>">

                        <!-- Stars -->
                        <div class="gt-testimonial-stars" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'glitch-tech' ), $testimonial['rating'] ) ); ?>">
                            <?php echo str_repeat( '★', min( 5, $testimonial['rating'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </div>

                        <!-- Quote -->
                        <blockquote class="gt-testimonial-quote">
                            <?php echo wp_kses_post( $testimonial['quote'] ); ?>
                        </blockquote>

                        <!-- Author -->
                        <div class="gt-testimonial-author"><?php echo esc_html( $testimonial['author'] ); ?></div>
                        <?php if ( ! empty( $testimonial['company'] ) ) : ?>
                            <div class="gt-testimonial-company"><?php echo esc_html( $testimonial['company'] ); ?></div>
                        <?php endif; ?>

                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Dot navigation -->
            <div class="gt-testimonial-dots" role="tablist" aria-label="<?php esc_attr_e( 'Testimonial navigation', 'glitch-tech' ); ?>">
                <?php foreach ( $testimonials as $i => $_ ) : ?>
                    <button class="gt-testimonial-dot <?php echo $i === 0 ? 'active' : ''; ?>"
                            role="tab"
                            aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                            aria-label="<?php echo esc_attr( sprintf( __( 'Testimonial %d', 'glitch-tech' ), $i + 1 ) ); ?>">
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>
