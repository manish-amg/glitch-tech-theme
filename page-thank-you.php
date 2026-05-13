<?php
/**
 * Glitch Tech — Thank You Page Template
 * Template Name: Thank You Page
 * Animated checkmark, next steps, timeline, recent posts, CTA.
 *
 * @package GlitchTech
 */

get_header();

// Pull 3 recent blog posts
$recent_posts = get_posts( [
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
] );
?>

<style>
/* Animated checkmark */
.gt-checkmark-circle {
    width: 100px; height: 100px;
    border-radius: 50%;
    background: rgba(0,229,204,0.1);
    border: 3px solid var(--gt-cyan);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 32px;
    animation: gt-check-pop 0.5s cubic-bezier(0.26, 0.86, 0.44, 0.985) forwards;
}
@keyframes gt-check-pop {
    0%  { transform: scale(0); opacity: 0; }
    80% { transform: scale(1.1); opacity: 1; }
    100%{ transform: scale(1);   opacity: 1; }
}
.gt-checkmark-svg { animation: gt-check-draw 0.6s ease forwards 0.4s; }
.gt-check-path {
    stroke-dasharray: 60;
    stroke-dashoffset: 60;
    animation: gt-dash 0.6s ease forwards 0.5s;
}
@keyframes gt-dash {
    to { stroke-dashoffset: 0; }
}

/* Timeline dots */
.gt-timeline-dot {
    width: 14px; height: 14px;
    border-radius: 50%;
    background: var(--gt-cyan);
    flex-shrink: 0;
    position: relative;
    margin-top: 4px;
}
.gt-timeline-dot::after {
    content: '';
    position: absolute;
    top: 14px; left: 50%;
    transform: translateX(-50%);
    width: 2px; height: calc(100% + 32px);
    background: var(--gt-border);
}
.gt-timeline-item:last-child .gt-timeline-dot::after { display: none; }
</style>

<!-- Hero: Thank You -->
<section class="gt-section gt-bg-dark gt-scanlines" style="padding-top:160px;padding-bottom:120px;text-align:center">
    <div class="gt-container" style="max-width:680px">

        <!-- Animated checkmark -->
        <div class="gt-checkmark-circle">
            <svg class="gt-checkmark-svg" width="48" height="48" viewBox="0 0 52 52" fill="none">
                <path class="gt-check-path" d="M14 27L22 35L38 19"
                      stroke="var(--gt-cyan)" stroke-width="4"
                      stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <?php gt_section_tag( __( '// Message Received', 'glitch-tech' ) ); ?>

        <h1 class="gt-h1 gt-reveal" style="margin-bottom:24px">
            <?php esc_html_e( 'Thank You!', 'glitch-tech' ); ?>
        </h1>

        <p class="gt-body-lg gt-reveal" style="color:var(--gt-gray-400);max-width:520px;margin:0 auto 48px">
            <?php esc_html_e( "We've received your message and will respond within 24 hours. Our team is reviewing your details and preparing something special for you.", 'glitch-tech' ); ?>
        </p>

        <div class="gt-reveal" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;font-family:'JetBrains Mono',monospace;font-size:12px;letter-spacing:1px;text-transform:uppercase;color:var(--gt-gray-400)">
            <span>✓ <?php esc_html_e( 'Confirmation email sent', 'glitch-tech' ); ?></span>
            <span style="opacity:.4">|</span>
            <span>✓ <?php esc_html_e( '24hr response guaranteed', 'glitch-tech' ); ?></span>
            <span style="opacity:.4">|</span>
            <span>✓ <?php esc_html_e( 'Based in Kathmandu', 'glitch-tech' ); ?></span>
        </div>

    </div>
</section>

<!-- Next Step Cards -->
<section class="gt-section">
    <div class="gt-container">

        <div style="text-align:center;margin-bottom:56px" class="gt-reveal">
            <?php gt_section_tag( __( '// While You Wait', 'glitch-tech' ) ); ?>
            <h2 class="gt-h2"><?php esc_html_e( 'What\'s Next?', 'glitch-tech' ); ?></h2>
        </div>

        <div data-stagger style="display:grid;grid-template-columns:repeat(3,1fr);gap:32px">

            <!-- Check email -->
            <div class="gt-card gt-glitch-border" style="padding:36px;text-align:center">
                <div style="width:64px;height:64px;border-radius:50%;background:rgba(0,229,204,0.1);border:2px solid var(--gt-cyan);display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:28px">
                    📬
                </div>
                <h3 style="font-family:'Syne',sans-serif;font-size:20px;font-weight:700;margin-bottom:12px">
                    <?php esc_html_e( 'Check Your Email', 'glitch-tech' ); ?>
                </h3>
                <p style="color:var(--gt-gray-400);font-size:14px;line-height:1.7">
                    <?php esc_html_e( "A confirmation has been sent to your inbox. If you don't see it within a few minutes, check your spam folder.", 'glitch-tech' ); ?>
                </p>
            </div>

            <!-- Explore work -->
            <div class="gt-card gt-glitch-border" style="padding:36px;text-align:center">
                <div style="width:64px;height:64px;border-radius:50%;background:rgba(255,59,59,0.1);border:2px solid var(--gt-red);display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:28px">
                    🚀
                </div>
                <h3 style="font-family:'Syne',sans-serif;font-size:20px;font-weight:700;margin-bottom:12px">
                    <?php esc_html_e( 'Explore Our Work', 'glitch-tech' ); ?>
                </h3>
                <p style="color:var(--gt-gray-400);font-size:14px;line-height:1.7;margin-bottom:20px">
                    <?php esc_html_e( 'See the projects we\'ve delivered for businesses across Kathmandu Valley and beyond.', 'glitch-tech' ); ?>
                </p>
                <a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="gt-btn gt-btn-ghost gt-btn-sm">
                    <?php esc_html_e( 'View Portfolio →', 'glitch-tech' ); ?>
                </a>
            </div>

            <!-- Follow us -->
            <div class="gt-card gt-glitch-border" style="padding:36px;text-align:center">
                <div style="width:64px;height:64px;border-radius:50%;background:rgba(0,229,204,0.08);border:2px solid var(--gt-border);display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:28px">
                    📲
                </div>
                <h3 style="font-family:'Syne',sans-serif;font-size:20px;font-weight:700;margin-bottom:12px">
                    <?php esc_html_e( 'Follow Us', 'glitch-tech' ); ?>
                </h3>
                <p style="color:var(--gt-gray-400);font-size:14px;line-height:1.7;margin-bottom:20px">
                    <?php esc_html_e( 'Stay updated with our latest work, tips, and industry insights.', 'glitch-tech' ); ?>
                </p>
                <div style="display:flex;gap:12px;justify-content:center">
                    <a href="https://www.instagram.com/theglitchtech" target="_blank" rel="noopener" style="color:var(--gt-cyan);font-family:'JetBrains Mono',monospace;font-size:12px">Instagram</a>
                    <span style="color:var(--gt-border)">|</span>
                    <a href="https://www.linkedin.com/company/theglitchtech" target="_blank" rel="noopener" style="color:var(--gt-cyan);font-family:'JetBrains Mono',monospace;font-size:12px">LinkedIn</a>
                    <span style="color:var(--gt-border)">|</span>
                    <a href="https://www.facebook.com/theglitchtech" target="_blank" rel="noopener" style="color:var(--gt-cyan);font-family:'JetBrains Mono',monospace;font-size:12px">Facebook</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- What Happens Next Timeline -->
<section class="gt-section gt-bg-dark">
    <div class="gt-container" style="max-width:720px">

        <div style="text-align:center;margin-bottom:56px" class="gt-reveal">
            <?php gt_section_tag( __( '// Your Journey', 'glitch-tech' ) ); ?>
            <h2 class="gt-h2"><?php esc_html_e( 'What Happens Next', 'glitch-tech' ); ?></h2>
        </div>

        <?php
        $timeline = [
            [
                'icon'    => '📥',
                'title'   => __( 'Message Received', 'glitch-tech' ),
                'time'    => __( 'Right now', 'glitch-tech' ),
                'desc'    => __( 'Your message has landed in our inbox and a confirmation has been sent to your email. Our team will be notified immediately.', 'glitch-tech' ),
                'active'  => true,
            ],
            [
                'icon'    => '🔍',
                'title'   => __( 'Team Review', 'glitch-tech' ),
                'time'    => __( 'Within 4 hours', 'glitch-tech' ),
                'desc'    => __( 'Our strategy team reviews your requirements, researches your industry, and identifies the best approach for your goals.', 'glitch-tech' ),
                'active'  => false,
            ],
            [
                'icon'    => '📋',
                'title'   => __( 'Proposal & Discovery Call', 'glitch-tech' ),
                'time'    => __( 'Within 24–48 hours', 'glitch-tech' ),
                'desc'    => __( "We send a tailored proposal and schedule a free 30-minute call to walk you through it, answer questions, and align on next steps.", 'glitch-tech' ),
                'active'  => false,
            ],
            [
                'icon'    => '🚀',
                'title'   => __( 'Project Kick-off', 'glitch-tech' ),
                'time'    => __( 'Week 1', 'glitch-tech' ),
                'desc'    => __( 'Once you approve the proposal, we kick off with a structured onboarding session, assign your dedicated team, and begin building.', 'glitch-tech' ),
                'active'  => false,
            ],
        ];
        ?>

        <div>
            <?php foreach ( $timeline as $i => $step ) : ?>
            <div class="gt-timeline-item gt-reveal" style="display:flex;gap:24px;margin-bottom:40px">
                <div class="gt-timeline-dot" style="<?php echo $step['active'] ? 'background:var(--gt-cyan);box-shadow:0 0 16px rgba(0,229,204,0.4)' : 'background:var(--gt-border)'; ?>"></div>
                <div style="flex:1;padding-bottom:40px">
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;flex-wrap:wrap">
                        <span style="font-size:20px"><?php echo esc_html( $step['icon'] ); ?></span>
                        <span style="font-family:'Syne',sans-serif;font-weight:700;font-size:18px"><?php echo esc_html( $step['title'] ); ?></span>
                        <span style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:1px;background:var(--gt-card);border:1px solid var(--gt-border);padding:3px 10px;border-radius:40px;color:<?php echo $step['active'] ? 'var(--gt-cyan)' : 'var(--gt-gray-400)'; ?>">
                            <?php echo esc_html( $step['time'] ); ?>
                        </span>
                    </div>
                    <p style="color:var(--gt-gray-400);line-height:1.7;font-size:15px"><?php echo esc_html( $step['desc'] ); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<!-- Recent Blog Posts -->
<section class="gt-section">
    <div class="gt-container">

        <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:48px;flex-wrap:wrap;gap:24px" class="gt-reveal">
            <div>
                <?php gt_section_tag( __( '// Explore Our Thinking', 'glitch-tech' ) ); ?>
                <h2 class="gt-h2"><?php esc_html_e( 'While You Wait', 'glitch-tech' ); ?></h2>
            </div>
            <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="gt-btn gt-btn-ghost">
                <?php esc_html_e( 'All Articles →', 'glitch-tech' ); ?>
            </a>
        </div>

        <?php if ( ! empty( $recent_posts ) ) : ?>
        <div data-stagger style="display:grid;grid-template-columns:repeat(3,1fr);gap:32px">
            <?php foreach ( $recent_posts as $post ) :
                setup_postdata( $post );
                $cats = get_the_category( $post->ID );
                $cat_name = $cats ? $cats[0]->name : 'Digital Marketing';
            ?>
            <a href="<?php echo esc_url( get_permalink( $post ) ); ?>" class="gt-card gt-glitch-border" style="display:block;padding:0;overflow:hidden;text-decoration:none;color:inherit">
                <div style="height:200px;background:linear-gradient(135deg,#0a0a1a,#1a0a0a);display:flex;align-items:center;justify-content:center">
                    <div style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:3px;color:var(--gt-border);text-transform:uppercase">
                        <?php echo esc_html( $cat_name ); ?>
                    </div>
                </div>
                <div style="padding:24px">
                    <div style="font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--gt-cyan);letter-spacing:2px;text-transform:uppercase;margin-bottom:10px">
                        <?php echo esc_html( get_the_date( 'M j, Y', $post ) ); ?>
                    </div>
                    <h3 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;line-height:1.4;margin-bottom:12px">
                        <?php echo esc_html( get_the_title( $post ) ); ?>
                    </h3>
                    <p style="color:var(--gt-gray-400);font-size:14px;line-height:1.6">
                        <?php echo esc_html( wp_trim_words( get_the_excerpt( $post ), 20 ) ); ?>
                    </p>
                    <div style="margin-top:16px;font-family:'JetBrains Mono',monospace;font-size:12px;color:var(--gt-cyan)">
                        <?php esc_html_e( 'Read More →', 'glitch-tech' ); ?>
                    </div>
                </div>
            </a>
            <?php endforeach; wp_reset_postdata(); ?>
        </div>
        <?php else : ?>
        <div data-stagger style="display:grid;grid-template-columns:repeat(3,1fr);gap:32px">
            <?php
            $demo_posts = [
                [ 'title' => '5 Digital Marketing Trends Reshaping Nepal in 2025',       'cat' => 'Digital Marketing', 'date' => 'May 8, 2025',  'color' => 'linear-gradient(135deg,#0a0a1a,#1a0a0a)' ],
                [ 'title' => 'Why Your Kathmandu Business Needs a Website Redesign',     'cat' => 'Web Development',   'date' => 'Apr 22, 2025', 'color' => 'linear-gradient(135deg,#0a1a0f,#0a0a1a)' ],
                [ 'title' => 'Building a Brand That Dominates: Lessons from Glitch Tech','cat' => 'Branding',          'date' => 'Apr 14, 2025', 'color' => 'linear-gradient(135deg,#1a0a0a,#0a1a1a)' ],
            ];
            foreach ( $demo_posts as $dp ) :
            ?>
            <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="gt-card gt-glitch-border" style="display:block;padding:0;overflow:hidden;text-decoration:none;color:inherit">
                <div style="height:200px;background:<?php echo esc_attr( $dp['color'] ); ?>;display:flex;align-items:center;justify-content:center">
                    <div style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:3px;color:var(--gt-border);text-transform:uppercase">
                        <?php echo esc_html( $dp['cat'] ); ?>
                    </div>
                </div>
                <div style="padding:24px">
                    <div style="font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--gt-cyan);letter-spacing:2px;text-transform:uppercase;margin-bottom:10px">
                        <?php echo esc_html( $dp['date'] ); ?>
                    </div>
                    <h3 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;line-height:1.4;margin-bottom:12px">
                        <?php echo esc_html( $dp['title'] ); ?>
                    </h3>
                    <div style="margin-top:16px;font-family:'JetBrains Mono',monospace;font-size:12px;color:var(--gt-cyan)">
                        <?php esc_html_e( 'Read More →', 'glitch-tech' ); ?>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
</section>

<!-- Final CTA -->
<section class="gt-section gt-bg-dark">
    <div class="gt-container">
        <div class="gt-cta-frame gt-reveal" style="text-align:center">
            <div style="display:flex;justify-content:center;margin-bottom:24px">
                <?php gt_section_tag( __( '// Stay Connected', 'glitch-tech' ) ); ?>
            </div>
            <h2 class="gt-h2" style="margin-bottom:20px">
                <?php esc_html_e( 'Explore More', 'glitch-tech' ); ?><br>
                <span style="color:var(--gt-cyan)"><?php esc_html_e( 'Of Our Thinking', 'glitch-tech' ); ?></span>
            </h2>
            <p class="gt-body-lg" style="color:var(--gt-gray-400);max-width:460px;margin:0 auto 40px">
                <?php esc_html_e( 'While we prepare your proposal, dive into our articles on digital marketing, branding, and business growth in Nepal.', 'glitch-tech' ); ?>
            </p>
            <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="gt-btn gt-btn-primary">
                <?php esc_html_e( 'Visit The Blog →', 'glitch-tech' ); ?>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
