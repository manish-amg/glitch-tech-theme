<?php
/**
 * Glitch Tech — header.php
 * Site header with fixed navigation, logo, nav links, CTA, mobile menu.
 *
 * @package GlitchTech
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Skip to main content (accessibility) -->
<a href="#main-content" class="skip-link"><?php esc_html_e( 'Skip to content', 'glitch-tech' ); ?></a>

<!-- =========================================================
     PRIMARY NAVIGATION
     ========================================================= -->
<header class="gt-nav" role="banner" id="site-header">

    <!-- Logo -->
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="gt-nav-logo" aria-label="<?php esc_attr_e( 'Glitch Tech — Home', 'glitch-tech' ); ?>">
        <?php
        if ( has_custom_logo() ) {
            the_custom_logo();
        } else {
            echo '<span class="gt-nav-logo-text">GT<span>.</span></span>';
        }
        ?>
    </a>

    <!-- Desktop nav links -->
    <nav role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'glitch-tech' ); ?>">
        <?php
        wp_nav_menu( [
            'theme_location' => 'primary',
            'menu_class'     => 'gt-nav-links',
            'container'      => false,
            'fallback_cb'    => 'gt_fallback_nav',
        ] );
        ?>
    </nav>

    <!-- CTA Button (desktop) -->
    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="gt-btn gt-btn-primary gt-nav-cta gt-magnetic" data-scramble>
        <?php esc_html_e( 'Start a Project', 'glitch-tech' ); ?>
    </a>

    <!-- Hamburger (mobile) -->
    <button class="gt-hamburger" aria-label="<?php esc_attr_e( 'Open menu', 'glitch-tech' ); ?>" aria-expanded="false" aria-controls="gt-mobile-menu">
        <span></span>
        <span></span>
        <span></span>
    </button>

</header>

<!-- =========================================================
     FULL-SCREEN MOBILE MENU
     ========================================================= -->
<div class="gt-mobile-menu" id="gt-mobile-menu" role="dialog" aria-label="<?php esc_attr_e( 'Navigation Menu', 'glitch-tech' ); ?>">

    <button class="gt-mobile-close" aria-label="<?php esc_attr_e( 'Close menu', 'glitch-tech' ); ?>">
        <?php echo gt_icon( 'close', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    </button>

    <nav aria-label="<?php esc_attr_e( 'Mobile Navigation', 'glitch-tech' ); ?>">
        <ul class="gt-mobile-nav-links">
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'glitch-tech' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'glitch-tech' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/work/' ) ); ?>"><?php esc_html_e( 'Work', 'glitch-tech' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'glitch-tech' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'glitch-tech' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" style="color:var(--gt-red)"><?php esc_html_e( 'Contact', 'glitch-tech' ); ?></a></li>
        </ul>
    </nav>

    <div style="margin-top:48px">
        <p style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:3px;text-transform:uppercase;color:var(--gt-gray-400)">
            hello@theglitchtech.com
        </p>
    </div>

</div>

<!-- MAIN CONTENT WRAPPER -->
<main id="main-content" role="main">

<?php
/**
 * Fallback nav if no menu is assigned.
 */
function gt_fallback_nav() {
    echo '<ul class="gt-nav-links">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'glitch-tech' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/services/' ) ) . '">' . esc_html__( 'Services', 'glitch-tech' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/work/' ) ) . '">' . esc_html__( 'Work', 'glitch-tech' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'About', 'glitch-tech' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/blog/' ) ) . '">' . esc_html__( 'Blog', 'glitch-tech' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact', 'glitch-tech' ) . '</a></li>';
    echo '</ul>';
}
