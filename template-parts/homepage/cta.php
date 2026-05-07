<?php
/**
 * Glitch Tech — Homepage CTA Section
 * Full-width call to action with glitch frame effect.
 *
 * @package GlitchTech
 */
?>

<section class="gt-cta-section gt-section" id="cta">
    <div class="gt-container">
        <div class="gt-cta-frame gt-reveal">

            <!-- Section tag -->
            <div style="display:flex;justify-content:center;margin-bottom:24px">
                <?php gt_section_tag( __( 'Ready to Break the Boring?', 'glitch-tech' ) ); ?>
            </div>

            <!-- Headline -->
            <h2 class="gt-h1" style="margin-bottom:20px;max-width:760px;margin-left:auto;margin-right:auto">
                <?php esc_html_e( 'Let\'s Build Something', 'glitch-tech' ); ?><br>
                <span class="gt-glitch" data-text="<?php esc_attr_e( 'Unforgettable.', 'glitch-tech' ); ?>" style="color:var(--gt-red)">
                    <?php esc_html_e( 'Unforgettable.', 'glitch-tech' ); ?>
                </span>
            </h2>

            <!-- Subtext -->
            <p class="gt-body-lg" style="color:var(--gt-gray-400);max-width:520px;margin:0 auto 48px">
                <?php esc_html_e( 'Join 50+ businesses across Kathmandu Valley who chose Glitch Tech to transform their digital presence.', 'glitch-tech' ); ?>
            </p>

            <!-- CTA Buttons -->
            <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="gt-btn gt-btn-primary gt-magnetic" data-scramble>
                    <?php esc_html_e( 'Start a Project →', 'glitch-tech' ); ?>
                </a>
                <a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="gt-btn gt-btn-ghost gt-magnetic">
                    <?php esc_html_e( 'View Our Work', 'glitch-tech' ); ?>
                </a>
            </div>

            <!-- Micro trust signals -->
            <div style="display:flex;gap:32px;justify-content:center;margin-top:48px;padding-top:32px;border-top:1px solid var(--gt-border);flex-wrap:wrap">
                <div style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--gt-gray-400)">
                    ✓ <?php esc_html_e( 'No lock-in contracts', 'glitch-tech' ); ?>
                </div>
                <div style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--gt-gray-400)">
                    ✓ <?php esc_html_e( 'Response within 24hrs', 'glitch-tech' ); ?>
                </div>
                <div style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--gt-gray-400)">
                    ✓ <?php esc_html_e( 'Based in Kathmandu', 'glitch-tech' ); ?>
                </div>
            </div>

        </div>
    </div>
</section>
