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
    <!-- Anti-FOUC: apply theme before page paint -->
    <script>
    (function(){
      var t = localStorage.getItem('gt_theme');
      if (t === 'light') { document.documentElement.setAttribute('data-theme','light'); }
      else if (!t && window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
        document.documentElement.setAttribute('data-theme','light');
      }
    })();
    </script>

    <!-- Critical CSS — above-the-fold styles inlined to eliminate render-blocking -->
    <style id="gt-critical-css">
      :root{--gt-black:#000;--gt-dark:#0A0A0A;--gt-card:#111;--gt-card-2:#161616;--gt-border:#1E1E1E;--gt-border-2:#2A2A2A;--gt-white:#fff;--gt-off-white:#F0F0F0;--gt-gray-400:#888;--gt-red:#FF3B3B;--gt-cyan:#00E5CC;--font-display:'Syne',sans-serif;--font-body:'DM Sans',sans-serif;--font-mono:'JetBrains Mono',monospace;--radius-sm:4px;--radius-md:8px;--radius-lg:16px;--radius-xl:24px;--transition-fast:.2s ease;--transition-base:.3s ease;--transition-slow:.5s ease;--shadow-red:0 8px 32px rgba(255,59,59,.3);--shadow-cyan:0 8px 32px rgba(0,229,204,.2)}
      [data-theme="light"]{--gt-black:#fff;--gt-dark:#F5F5F0;--gt-card:#ECECEC;--gt-card-2:#E4E4E4;--gt-border:rgba(0,0,0,.1);--gt-border-2:rgba(0,0,0,.18);--gt-white:#111;--gt-off-white:#222;--gt-gray-400:#555}
      *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
      html{scroll-behavior:smooth;-webkit-text-size-adjust:100%;font-size:16px}
      body{font-family:var(--font-body);font-size:16px;line-height:1.7;color:var(--gt-white);background-color:var(--gt-black);-webkit-font-smoothing:antialiased;overflow-x:hidden}
      img,video,svg{display:block;max-width:100%}
      a{color:inherit;text-decoration:none}
      ul,ol{list-style:none}
      input,textarea,select,button{font-family:inherit;font-size:inherit}
      button{cursor:pointer;background:none;border:none}
      .skip-link{position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden}
      .skip-link:focus{position:fixed;top:16px;left:16px;width:auto;height:auto;padding:12px 24px;background:var(--gt-red);color:#fff;font-weight:600;border-radius:var(--radius-sm);z-index:10000}
      .gt-container{max-width:1280px;margin:0 auto;padding:0 48px;width:100%}
      .gt-nav{position:fixed;top:0;left:0;right:0;z-index:1000;padding:0 48px;height:80px;display:flex;align-items:center;justify-content:space-between;transition:all var(--transition-slow)}
      .gt-nav.scrolled{background:rgba(0,0,0,.95);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);height:64px;border-bottom:1px solid var(--gt-border)}
      .gt-nav-logo-text{font-family:var(--font-display);font-size:28px;font-weight:800;color:var(--gt-white);letter-spacing:-1px}
      .gt-nav-logo-text span{color:var(--gt-red)}
      .gt-nav-links{display:flex;gap:40px;list-style:none;align-items:center}
      .gt-nav-links a{font-family:var(--font-display);font-size:13px;font-weight:600;color:var(--gt-gray-400);letter-spacing:1px;text-transform:uppercase;transition:color var(--transition-base);position:relative}
      .gt-nav-links a:hover{color:var(--gt-white)}
      .gt-hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:4px;background:none;border:none}
      .gt-hamburger span{width:28px;height:2px;background:var(--gt-white);transition:all var(--transition-base);display:block}
      .gt-btn{display:inline-flex;align-items:center;gap:10px;font-family:var(--font-display);font-weight:600;font-size:14px;letter-spacing:1px;text-transform:uppercase;padding:16px 36px;border-radius:var(--radius-sm);border:none;cursor:pointer;text-decoration:none;transition:all var(--transition-base);position:relative;overflow:hidden;white-space:nowrap}
      .gt-btn-primary{background:var(--gt-red);color:#fff}
      .gt-btn-primary:hover{background:#ff5555;transform:translateY(-2px);box-shadow:var(--shadow-red);color:#fff}
      .gt-btn-ghost{background:transparent;color:var(--gt-white);border:1px solid var(--gt-border-2)}
      .gt-btn-sm{padding:10px 24px;font-size:12px}
      .gt-hero{position:relative;min-height:100vh;display:flex;align-items:center;overflow:hidden;padding:120px 0 80px}
      .gt-hero-bg{position:absolute;inset:0;background:radial-gradient(ellipse 80% 80% at 50% -20%,rgba(255,59,59,.15) 0,transparent 50%),radial-gradient(ellipse 60% 60% at 80% 80%,rgba(0,229,204,.08) 0,transparent 50%),var(--gt-black)}
      .gt-hero-content{position:relative;z-index:2;max-width:900px}
      .gt-hero-tag{font-family:var(--font-mono);font-size:12px;letter-spacing:4px;text-transform:uppercase;color:var(--gt-cyan);margin-bottom:24px;display:flex;align-items:center;gap:12px}
      .gt-hero-tag::before{content:'';width:32px;height:1px;background:var(--gt-cyan)}
      .gt-hero-headline{font-family:var(--font-display);font-size:clamp(56px,8vw,120px);font-weight:800;line-height:.95;letter-spacing:-4px;color:var(--gt-white);margin-bottom:32px}
      .gt-hero-sub{font-size:18px;line-height:1.7;color:var(--gt-gray-400);max-width:560px;margin-bottom:48px}
      .gt-hero-ctas{display:flex;gap:16px;flex-wrap:wrap}
      h1,h2,h3,h4,h5,h6{font-family:var(--font-display);font-weight:700;line-height:1.1;color:var(--gt-white)}
      .gt-theme-toggle{display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:50%;border:1px solid var(--gt-border-2);background:transparent;color:var(--gt-white);transition:all var(--transition-base);cursor:pointer}
      .gt-theme-toggle:hover{border-color:var(--gt-cyan);color:var(--gt-cyan)}
      .gt-icon-sun{display:none}
      .gt-icon-moon{display:block}
      [data-theme="light"] .gt-icon-sun{display:block}
      [data-theme="light"] .gt-icon-moon{display:none}
      @media(max-width:900px){.gt-nav-links{display:none}.gt-hamburger{display:flex}.gt-container{padding:0 24px}.gt-nav{padding:0 24px}}
    </style>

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

    <!-- Dark / Light toggle -->
    <button class="gt-theme-toggle gt-magnetic"
            id="gt-theme-toggle"
            aria-label="<?php esc_attr_e( 'Toggle dark/light mode', 'glitch-tech' ); ?>"
            title="<?php esc_attr_e( 'Toggle theme', 'glitch-tech' ); ?>">
        <!-- Sun (shown in dark mode) -->
        <svg class="gt-icon-sun" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="5"/>
            <line x1="12" y1="1"  x2="12" y2="3"/>
            <line x1="12" y1="21" x2="12" y2="23"/>
            <line x1="4.22" y1="4.22"   x2="5.64"  y2="5.64"/>
            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
            <line x1="1"  y1="12" x2="3"  y2="12"/>
            <line x1="21" y1="12" x2="23" y2="12"/>
            <line x1="4.22"  y1="19.78" x2="5.64"  y2="18.36"/>
            <line x1="18.36" y1="5.64"  x2="19.78" y2="4.22"/>
        </svg>
        <!-- Moon (shown in light mode) -->
        <svg class="gt-icon-moon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
        </svg>
    </button>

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
