<?php
/**
 * Glitch Tech — Testimonials Page Template
 * Template Name: Testimonials Page
 * Full testimonial grid with CPT query, video modal, and CTA.
 *
 * @package GlitchTech
 */

get_header();

// Query testimonial CPT
$testimonials = get_posts( [
    'post_type'      => 'testimonial',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
] );

// Demo fallback data (used when CPT is empty)
$demo_testimonials = [
    [
        'name'    => 'Rohan Shrestha',
        'company' => 'TravelNepal Co.',
        'role'    => 'Founder & CEO',
        'initials'=> 'RS',
        'color'   => 'linear-gradient(135deg,#FF3B3B,#00E5CC)',
        'quote'   => 'Glitch Tech transformed our brand from invisible to unmissable. Our leads doubled within the first 3 months of working together. The team is professional, creative, and genuinely invested in your success. I couldn\'t recommend them more highly.',
        'video'   => '',
    ],
    [
        'name'    => 'Priya Maharjan',
        'company' => 'Himalayan Kitchen',
        'role'    => 'Owner',
        'initials'=> 'PM',
        'color'   => 'linear-gradient(135deg,#8B5CF6,#EC4899)',
        'quote'   => 'The website they built for us is not just beautiful — it\'s fast, converts, and ranks on Google. Worth every rupee. Our online orders increased by 340% within 60 days. Glitch Tech truly understands the Nepali market.',
        'video'   => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
    ],
    [
        'name'    => 'Anil Tamang',
        'company' => 'Kathmandu Apparel',
        'role'    => 'Director',
        'initials'=> 'AT',
        'color'   => 'linear-gradient(135deg,#0EA5E9,#22C55E)',
        'quote'   => 'Their social media strategy grew our Instagram from 2K to 28K followers in just 6 months. Phenomenal team that actually delivers. The content quality is world-class, and the engagement rates speak for themselves.',
        'video'   => '',
    ],
    [
        'name'    => 'Sushma Karki',
        'company' => 'Summit Ventures',
        'role'    => 'Marketing Manager',
        'initials'=> 'SK',
        'color'   => 'linear-gradient(135deg,#F59E0B,#EF4444)',
        'quote'   => 'We saw a 180% increase in organic traffic after Glitch Tech overhauled our SEO. Their technical knowledge of Google\'s Nepal-specific ranking factors is exceptional. Finally an agency that understands local search.',
        'video'   => '',
    ],
    [
        'name'    => 'Bijay Pradhan',
        'company' => 'Durbar Pets',
        'role'    => 'Co-founder',
        'initials'=> 'BP',
        'color'   => 'linear-gradient(135deg,#A855F7,#3B82F6)',
        'quote'   => 'Our Google Ads ROAS went from 1.2x to 4.8x after Glitch Tech took over. They restructured everything and the results were immediate. I wish we\'d found them sooner. Absolute game changers for our business.',
        'video'   => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
    ],
    [
        'name'    => 'Nisha Rai',
        'company' => 'Yak & Trekker',
        'role'    => 'Brand Director',
        'initials'=> 'NR',
        'color'   => 'linear-gradient(135deg,#F97316,#FACC15)',
        'quote'   => 'The e-commerce platform Glitch Tech built us handles peak season traffic without breaking a sweat. Our conversion rate doubled and cart abandonment dropped by 60%. Their development team is genuinely elite.',
        'video'   => '',
    ],
];
?>

<!-- Hero -->
<section class="gt-section-sm gt-bg-dark gt-scanlines" style="padding-top:140px">
    <div class="gt-container">
        <?php gt_breadcrumbs(); ?>
        <div style="margin-top:32px;max-width:760px">
            <?php gt_section_tag( __( '// Client Stories', 'glitch-tech' ) ); ?>
            <h1 class="gt-h1 gt-reveal">
                <?php esc_html_e( 'Real Results From Real', 'glitch-tech' ); ?><br>
                <span style="color:var(--gt-red)"><?php esc_html_e( 'Businesses Like Yours', 'glitch-tech' ); ?></span>
            </h1>
            <p class="gt-body-lg gt-reveal" style="color:var(--gt-gray-400);margin-top:24px;max-width:580px">
                <?php esc_html_e( 'Don\'t take our word for it. Here\'s what businesses across Kathmandu Valley say about working with Glitch Tech.', 'glitch-tech' ); ?>
            </p>
        </div>
    </div>
</section>

<!-- Stats Bar -->
<?php get_template_part( 'template-parts/homepage/stats' ); ?>

<!-- Testimonials Grid -->
<section class="gt-section">
    <div class="gt-container">

        <div style="text-align:center;margin-bottom:64px" class="gt-reveal">
            <?php gt_section_tag( __( '// What Clients Say', 'glitch-tech' ) ); ?>
            <h2 class="gt-h2">
                <?php esc_html_e( '50+ Businesses Trust', 'glitch-tech' ); ?><br>
                <em style="font-style:normal;color:var(--gt-cyan)"><?php esc_html_e( 'Glitch Tech', 'glitch-tech' ); ?></em>
            </h2>
        </div>

        <?php if ( ! empty( $testimonials ) ) : ?>

            <div class="gt-testimonial-grid gt-section-tag-list" data-stagger style="display:grid;grid-template-columns:repeat(3,1fr);gap:32px">

                <?php foreach ( $testimonials as $t ) :
                    setup_postdata( $t );
                    $client_name = get_post_meta( $t->ID, '_gt_client_name', true );
                    $company     = get_post_meta( $t->ID, '_gt_company',     true );
                    $role        = get_post_meta( $t->ID, '_gt_role',        true );
                    $video_url   = get_post_meta( $t->ID, '_gt_video_url',   true );
                    $photo_id    = get_post_thumbnail_id( $t->ID );
                    $initials    = strtoupper( substr( $client_name ?: get_the_title( $t ), 0, 2 ) );
                ?>
                <div class="gt-card gt-glitch-border" style="padding:32px;position:relative">
                    <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px">
                        <?php if ( $photo_id ) : ?>
                            <div style="width:64px;height:64px;border-radius:50%;overflow:hidden;border:2px solid var(--gt-border);flex-shrink:0">
                                <?php echo wp_get_attachment_image( $photo_id, 'thumbnail', false, [ 'style' => 'width:100%;height:100%;object-fit:cover' ] ); // phpcs:ignore ?>
                            </div>
                        <?php else : ?>
                            <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,var(--gt-red),var(--gt-cyan));display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:800;font-size:20px;flex-shrink:0">
                                <?php echo esc_html( $initials ); ?>
                            </div>
                        <?php endif; ?>
                        <div>
                            <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:16px">
                                <?php echo esc_html( $client_name ?: get_the_title( $t ) ); ?>
                            </div>
                            <?php if ( $role || $company ) : ?>
                            <div style="font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--gt-cyan);letter-spacing:1px;margin-top:2px">
                                <?php echo esc_html( implode( ', ', array_filter( [ $role, $company ] ) ) ); ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Stars -->
                    <div style="color:var(--gt-red);font-size:18px;letter-spacing:2px;margin-bottom:16px" aria-label="5 out of 5 stars">
                        ★★★★★
                    </div>

                    <blockquote style="font-size:15px;line-height:1.7;color:var(--gt-gray-400);font-style:italic;margin:0">
                        "<?php echo esc_html( get_the_excerpt( $t ) ); ?>"
                    </blockquote>

                    <?php if ( $video_url ) : ?>
                    <button class="gt-testimonial-video-trigger" style="margin-top:20px" data-video-src="<?php echo esc_url( $video_url ); ?>">
                        ▶ Watch Video Testimonial
                    </button>
                    <?php endif; ?>
                </div>
                <?php endforeach; wp_reset_postdata(); ?>

            </div>

        <?php else : ?>

            <!-- Demo fallback -->
            <div data-stagger style="display:grid;grid-template-columns:repeat(3,1fr);gap:32px">
                <?php foreach ( $demo_testimonials as $t ) : ?>
                <div class="gt-card gt-glitch-border gt-reveal" style="padding:32px">
                    <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px">
                        <div style="width:64px;height:64px;border-radius:50%;background:<?php echo esc_attr( $t['color'] ); ?>;display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:800;font-size:20px;flex-shrink:0;border:2px solid var(--gt-border)">
                            <?php echo esc_html( $t['initials'] ); ?>
                        </div>
                        <div>
                            <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:16px"><?php echo esc_html( $t['name'] ); ?></div>
                            <div style="font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--gt-cyan);letter-spacing:1px;margin-top:2px">
                                <?php echo esc_html( $t['role'] . ', ' . $t['company'] ); ?>
                            </div>
                        </div>
                    </div>
                    <div style="color:var(--gt-red);font-size:18px;letter-spacing:2px;margin-bottom:16px" aria-label="5 out of 5 stars">★★★★★</div>
                    <blockquote style="font-size:15px;line-height:1.7;color:var(--gt-gray-400);font-style:italic;margin:0">
                        "<?php echo esc_html( $t['quote'] ); ?>"
                    </blockquote>
                    <?php if ( $t['video'] ) : ?>
                    <button class="gt-testimonial-video-trigger" style="margin-top:20px" data-video-src="<?php echo esc_url( $t['video'] ); ?>">
                        ▶ Watch Video Testimonial
                    </button>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

    </div>
</section>

<!-- Video Modal -->
<div id="gt-video-modal" style="display:none;position:fixed;inset:0;z-index:9000;background:rgba(0,0,0,0.92);align-items:center;justify-content:center" role="dialog" aria-modal="true" aria-label="Video Testimonial">
    <div style="position:relative;width:100%;max-width:900px;margin:0 24px">
        <button id="gt-video-modal-close" aria-label="Close video" style="position:absolute;top:-48px;right:0;background:none;border:none;color:#fff;font-size:32px;cursor:pointer;line-height:1">&times;</button>
        <div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:8px">
            <iframe id="gt-video-modal-iframe"
                    src=""
                    style="position:absolute;top:0;left:0;width:100%;height:100%;border:none"
                    allow="autoplay; fullscreen"
                    allowfullscreen
                    title="Client video testimonial">
            </iframe>
        </div>
    </div>
</div>

<!-- CTA Strip -->
<section class="gt-cta-section gt-section">
    <div class="gt-container">
        <div class="gt-cta-frame gt-reveal" style="text-align:center">
            <div style="display:flex;justify-content:center;margin-bottom:24px">
                <?php gt_section_tag( __( '// Your Turn', 'glitch-tech' ) ); ?>
            </div>
            <h2 class="gt-h1" style="margin-bottom:20px">
                <?php esc_html_e( 'Want Results', 'glitch-tech' ); ?><br>
                <span style="color:var(--gt-red)"><?php esc_html_e( 'Like These?', 'glitch-tech' ); ?></span>
            </h2>
            <p class="gt-body-lg" style="color:var(--gt-gray-400);max-width:520px;margin:0 auto 40px">
                <?php esc_html_e( 'Join 50+ Kathmandu businesses that chose Glitch Tech to transform their digital presence. Your success story starts here.', 'glitch-tech' ); ?>
            </p>
            <a href="<?php echo esc_url( home_url( '/onboarding/' ) ); ?>" class="gt-btn gt-btn-primary gt-magnetic">
                <?php esc_html_e( 'Start Your Project →', 'glitch-tech' ); ?>
            </a>
        </div>
    </div>
</section>

<script>
(function() {
    const modal  = document.getElementById('gt-video-modal');
    const iframe = document.getElementById('gt-video-modal-iframe');
    const close  = document.getElementById('gt-video-modal-close');

    document.querySelectorAll('.gt-testimonial-video-trigger').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var src = btn.getAttribute('data-video-src');
            if (src) {
                iframe.src = src + '?autoplay=1';
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        });
    });

    function closeModal() {
        modal.style.display = 'none';
        iframe.src = '';
        document.body.style.overflow = '';
    }

    close.addEventListener('click', closeModal);
    modal.addEventListener('click', function(e) {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.style.display === 'flex') closeModal();
    });
})();
</script>

<?php get_footer(); ?>
