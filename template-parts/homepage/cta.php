<?php
/**
 * Glitch Tech — Homepage CTA Section
 * Full-width call to action with glitch frame effect.
 * All content editable via Settings → Glitch Tech Settings → CTA tab.
 *
 * @package GlitchTech
 */

$section_tag  = gt_option( 'gt_cta_tag',       __( 'Ready to Break the Boring?', 'glitch-tech' ) );
$headline1    = gt_option( 'gt_cta_headline1',  __( "Let's Build Something", 'glitch-tech' ) );
$headline2    = gt_option( 'gt_cta_headline2',  __( 'Unforgettable.', 'glitch-tech' ) );
$subtext      = gt_option( 'gt_cta_subtext',    __( 'Join 50+ businesses across Kathmandu Valley who chose Glitch Tech to transform their digital presence.', 'glitch-tech' ) );
$trust1       = gt_option( 'gt_cta_trust_1',    __( 'No lock-in contracts', 'glitch-tech' ) );
$trust2       = gt_option( 'gt_cta_trust_2',    __( 'Response within 24hrs', 'glitch-tech' ) );
$trust3       = gt_option( 'gt_cta_trust_3',    __( 'Based in Kathmandu', 'glitch-tech' ) );
$btn1_text    = gt_option( 'gt_cta_btn1_text',  __( 'Start a Project →', 'glitch-tech' ) );
$btn1_url     = gt_option( 'gt_cta_btn1_url',   home_url( '/contact/' ) );
$btn2_text    = gt_option( 'gt_cta_btn2_text',  __( 'View Our Work', 'glitch-tech' ) );
$btn2_url     = gt_option( 'gt_cta_btn2_url',   home_url( '/work/' ) );

$trust_signals = array_filter( [ $trust1, $trust2, $trust3 ] );
?>

<section class="gt-cta-section gt-section" id="cta">
    <div class="gt-container">
        <div class="gt-cta-frame gt-reveal">

            <!-- Section tag -->
            <div style="display:flex;justify-content:center;margin-bottom:24px">
                <?php gt_section_tag( $section_tag ); ?>
            </div>

            <!-- Headline -->
            <h2 class="gt-h1" style="margin-bottom:20px;max-width:760px;margin-left:auto;margin-right:auto">
                <?php echo esc_html( $headline1 ); ?><br>
                <span class="gt-glitch" data-text="<?php echo esc_attr( $headline2 ); ?>" style="color:var(--gt-red)">
                    <?php echo esc_html( $headline2 ); ?>
                </span>
            </h2>

            <!-- Subtext -->
            <?php if ( $subtext ) : ?>
                <p class="gt-body-lg" style="color:var(--gt-gray-400);max-width:520px;margin:0 auto 48px">
                    <?php echo esc_html( $subtext ); ?>
                </p>
            <?php endif; ?>

            <!-- CTA Buttons -->
            <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
                <?php if ( $btn1_text && $btn1_url ) : ?>
                    <a href="<?php echo esc_url( $btn1_url ); ?>" class="gt-btn gt-btn-primary gt-magnetic" data-scramble>
                        <?php echo esc_html( $btn1_text ); ?>
                    </a>
                <?php endif; ?>
                <?php if ( $btn2_text && $btn2_url ) : ?>
                    <a href="<?php echo esc_url( $btn2_url ); ?>" class="gt-btn gt-btn-ghost gt-magnetic">
                        <?php echo esc_html( $btn2_text ); ?>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Micro trust signals -->
            <?php if ( ! empty( $trust_signals ) ) : ?>
                <div style="display:flex;gap:32px;justify-content:center;margin-top:48px;padding-top:32px;border-top:1px solid var(--gt-border);flex-wrap:wrap">
                    <?php foreach ( $trust_signals as $signal ) : ?>
                        <div style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--gt-gray-400)">
                            ✓ <?php echo esc_html( $signal ); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
