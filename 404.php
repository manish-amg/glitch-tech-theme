<?php
/**
 * Glitch Tech — 404 Error Page
 * Creative glitch effect "404" with call to action.
 *
 * @package GlitchTech
 */

get_header();
?>

<section class="gt-404 gt-scanlines">
    <div class="gt-container" style="text-align:center;padding:40px 0">

        <!-- Glitch 404 number -->
        <div class="gt-404-num gt-glitch" data-text="404" style="user-select:none" aria-hidden="true">
            404
        </div>

        <!-- Message -->
        <h1 class="gt-h2" style="margin-top:-20px;margin-bottom:16px">
            <?php esc_html_e( 'Signal Lost.', 'glitch-tech' ); ?><br>
            <span style="color:var(--gt-red)"><?php esc_html_e( 'Page Not Found.', 'glitch-tech' ); ?></span>
        </h1>

        <p class="gt-body-lg" style="color:var(--gt-gray-400);max-width:480px;margin:0 auto 48px">
            <?php esc_html_e( 'The page you\'re looking for has been moved, deleted, or never existed. Let\'s get you back on track.', 'glitch-tech' ); ?>
        </p>

        <!-- CTAs -->
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="gt-btn gt-btn-primary gt-magnetic">
                <?php esc_html_e( '← Back to Home', 'glitch-tech' ); ?>
            </a>
            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="gt-btn gt-btn-ghost gt-magnetic">
                <?php esc_html_e( 'Contact Us', 'glitch-tech' ); ?>
            </a>
        </div>

        <!-- Mono code style error -->
        <div style="margin-top:64px;font-family:'JetBrains Mono',monospace;font-size:12px;color:var(--gt-gray-600);letter-spacing:2px">
            <span style="color:var(--gt-red)">ERROR</span>_404 // PAGE_NOT_FOUND // GLITCH_TECH_SYS
        </div>

        <!-- Quick links -->
        <div style="margin-top:48px;display:flex;gap:24px;justify-content:center;flex-wrap:wrap">
            <a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" style="color:var(--gt-gray-400);font-size:14px;font-family:'JetBrains Mono',monospace;letter-spacing:1px;text-transform:uppercase;text-decoration:none;transition:color 0.3s" onmouseover="this.style.color='var(--gt-cyan)'" onmouseout="this.style.color='var(--gt-gray-400)'">
                <?php esc_html_e( 'Our Work', 'glitch-tech' ); ?>
            </a>
            <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" style="color:var(--gt-gray-400);font-size:14px;font-family:'JetBrains Mono',monospace;letter-spacing:1px;text-transform:uppercase;text-decoration:none;transition:color 0.3s" onmouseover="this.style.color='var(--gt-cyan)'" onmouseout="this.style.color='var(--gt-gray-400)'">
                <?php esc_html_e( 'Services', 'glitch-tech' ); ?>
            </a>
            <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" style="color:var(--gt-gray-400);font-size:14px;font-family:'JetBrains Mono',monospace;letter-spacing:1px;text-transform:uppercase;text-decoration:none;transition:color 0.3s" onmouseover="this.style.color='var(--gt-cyan)'" onmouseout="this.style.color='var(--gt-gray-400)'">
                <?php esc_html_e( 'Blog', 'glitch-tech' ); ?>
            </a>
        </div>

    </div>
</section>

<?php get_footer(); ?>
