<?php
/**
 * Glitch Tech — Homepage Hero Section
 * Full-screen hero with glitch headline, CTA buttons, floating artifacts.
 *
 * @package GlitchTech
 */
?>

<section class="gt-hero gt-scanlines" id="hero" aria-label="<?php esc_attr_e( 'Hero', 'glitch-tech' ); ?>">

    <!-- Grid background lines -->
    <div class="gt-hero-bg" aria-hidden="true"></div>

    <!-- Floating glitch artifacts -->
    <div class="gt-glitch-artifacts" aria-hidden="true">
        <div class="gt-artifact gt-artifact-1"></div>
        <div class="gt-artifact gt-artifact-2"></div>
        <div class="gt-artifact gt-artifact-3"></div>
        <div class="gt-artifact gt-artifact-4"></div>
        <div class="gt-artifact gt-artifact-5"></div>
    </div>

    <div class="gt-container">
        <div class="gt-hero-content">

            <!-- Tag line -->
            <div class="gt-hero-tag gt-glitch-reveal">
                <span><?php esc_html_e( 'Kathmandu\'s Creative Agency', 'glitch-tech' ); ?></span>
            </div>

            <!-- Headline -->
            <h1 class="gt-hero-headline">
                <span class="gt-glitch-reveal gt-glitch" data-text="<?php esc_attr_e( 'We Break', 'glitch-tech' ); ?>" style="display:block">
                    <?php esc_html_e( 'We Break', 'glitch-tech' ); ?>
                </span>
                <span class="gt-glitch-reveal gt-glitch" data-text="<?php esc_attr_e( 'the Boring.', 'glitch-tech' ); ?>" style="display:block;color:var(--gt-red)">
                    <?php esc_html_e( 'the Boring.', 'glitch-tech' ); ?>
                </span>
            </h1>

            <!-- Subheadline -->
            <p class="gt-hero-sub gt-glitch-reveal">
                <?php esc_html_e( 'Digital marketing, web development, and brand strategy — built to dominate in Nepal\'s fastest-growing market.', 'glitch-tech' ); ?>
            </p>

            <!-- CTAs -->
            <div class="gt-hero-ctas gt-glitch-reveal">
                <a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="gt-btn gt-btn-primary gt-magnetic" data-scramble>
                    <?php esc_html_e( 'See Our Work', 'glitch-tech' ); ?> <span aria-hidden="true">→</span>
                </a>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="gt-btn gt-btn-glitch gt-magnetic" data-scramble>
                    <?php esc_html_e( 'Start a Project', 'glitch-tech' ); ?>
                </a>
            </div>

            <!-- Quick trust signals -->
            <div style="display:flex;gap:32px;margin-top:48px;flex-wrap:wrap" class="gt-glitch-reveal">
                <div style="display:flex;align-items:center;gap:8px">
                    <span style="color:var(--gt-cyan);font-size:18px">✓</span>
                    <span style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--gt-gray-400)"><?php esc_html_e( '50+ Clients', 'glitch-tech' ); ?></span>
                </div>
                <div style="display:flex;align-items:center;gap:8px">
                    <span style="color:var(--gt-cyan);font-size:18px">✓</span>
                    <span style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--gt-gray-400)"><?php esc_html_e( '120+ Projects', 'glitch-tech' ); ?></span>
                </div>
                <div style="display:flex;align-items:center;gap:8px">
                    <span style="color:var(--gt-cyan);font-size:18px">✓</span>
                    <span style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--gt-gray-400)"><?php esc_html_e( 'Based in Lalitpur', 'glitch-tech' ); ?></span>
                </div>
            </div>

        </div>
    </div>

    <!-- Scroll indicator -->
    <div class="gt-scroll-indicator" aria-hidden="true">
        <span><?php esc_html_e( 'Scroll', 'glitch-tech' ); ?></span>
        <div class="gt-scroll-line"></div>
    </div>

</section>
