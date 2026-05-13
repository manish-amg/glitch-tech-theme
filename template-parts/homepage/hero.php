<?php
/**
 * Glitch Tech — Homepage Hero Section
 * All content dynamically editable via Settings → Glitch Tech Settings → Homepage tab.
 *
 * @package GlitchTech
 */

$hero_tag    = gt_option( 'gt_hero_tag',    "Kathmandu's Creative Agency" );
$hero_line1  = gt_option( 'gt_hero_line1',  'We Break' );
$hero_line2  = gt_option( 'gt_hero_line2',  'the Boring.' );
$hero_sub    = gt_option( 'gt_hero_subtext', "Digital marketing, web development, and brand strategy — built to dominate in Nepal's fastest-growing market." );
$cta1_text   = gt_option( 'gt_hero_cta1_text', __( 'See Our Work', 'glitch-tech' ) );
$cta1_url    = gt_option( 'gt_hero_cta1_url',  home_url( '/work/' ) );
$cta2_text   = gt_option( 'gt_hero_cta2_text', __( 'Start a Project', 'glitch-tech' ) );
$cta2_url    = gt_option( 'gt_hero_cta2_url',  home_url( '/contact/' ) );
$trust_1     = gt_option( 'gt_hero_trust_1', '50+ Clients' );
$trust_2     = gt_option( 'gt_hero_trust_2', '120+ Projects' );
$trust_3     = gt_option( 'gt_hero_trust_3', 'Based in Lalitpur' );
$hero_bg_id  = absint( gt_option( 'gt_hero_bg_id' ) );
$hero_bg_url = $hero_bg_id ? wp_get_attachment_image_url( $hero_bg_id, 'gt-hero' ) : '';

$trust_signals = array_filter( [ $trust_1, $trust_2, $trust_3 ] );
?>

<section class="gt-hero gt-scanlines<?php echo $hero_bg_url ? ' gt-hero--has-bg' : ''; ?>"
         id="hero"
         aria-label="<?php esc_attr_e( 'Hero', 'glitch-tech' ); ?>"
         <?php if ( $hero_bg_url ) : ?>
         style="background-image:url('<?php echo esc_url( $hero_bg_url ); ?>');background-size:cover;background-position:center;"
         <?php endif; ?>>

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
                <span><?php echo esc_html( $hero_tag ); ?></span>
            </div>

            <!-- Headline -->
            <h1 class="gt-hero-headline">
                <?php if ( $hero_line1 ) : ?>
                    <span class="gt-glitch-reveal gt-glitch"
                          data-text="<?php echo esc_attr( $hero_line1 ); ?>"
                          style="display:block">
                        <?php echo esc_html( $hero_line1 ); ?>
                    </span>
                <?php endif; ?>
                <?php if ( $hero_line2 ) : ?>
                    <span class="gt-glitch-reveal gt-glitch"
                          data-text="<?php echo esc_attr( $hero_line2 ); ?>"
                          style="display:block;color:var(--gt-red)">
                        <?php echo esc_html( $hero_line2 ); ?>
                    </span>
                <?php endif; ?>
            </h1>

            <!-- Subheadline -->
            <?php if ( $hero_sub ) : ?>
                <p class="gt-hero-sub gt-glitch-reveal">
                    <?php echo esc_html( $hero_sub ); ?>
                </p>
            <?php endif; ?>

            <!-- CTAs -->
            <div class="gt-hero-ctas gt-glitch-reveal">
                <?php if ( $cta1_text && $cta1_url ) : ?>
                    <a href="<?php echo esc_url( $cta1_url ); ?>" class="gt-btn gt-btn-primary gt-magnetic" data-scramble>
                        <?php echo esc_html( $cta1_text ); ?> <span aria-hidden="true">→</span>
                    </a>
                <?php endif; ?>
                <?php if ( $cta2_text && $cta2_url ) : ?>
                    <a href="<?php echo esc_url( $cta2_url ); ?>" class="gt-btn gt-btn-glitch gt-magnetic" data-scramble>
                        <?php echo esc_html( $cta2_text ); ?>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Trust signals -->
            <?php if ( ! empty( $trust_signals ) ) : ?>
                <div style="display:flex;gap:32px;margin-top:48px;flex-wrap:wrap" class="gt-glitch-reveal">
                    <?php foreach ( $trust_signals as $signal ) : ?>
                        <div style="display:flex;align-items:center;gap:8px">
                            <span style="color:var(--gt-cyan);font-size:18px" aria-hidden="true">✓</span>
                            <span style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--gt-gray-400)">
                                <?php echo esc_html( $signal ); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>

    <!-- Scroll indicator -->
    <div class="gt-scroll-indicator" aria-hidden="true">
        <span><?php esc_html_e( 'Scroll', 'glitch-tech' ); ?></span>
        <div class="gt-scroll-line"></div>
    </div>

</section>
