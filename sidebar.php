<?php
/**
 * Glitch Tech — Sidebar Template
 * Used on blog archive and single post pages.
 *
 * @package GlitchTech
 */

if ( ! is_active_sidebar( 'blog-sidebar' ) ) return;
?>

<aside class="gt-sidebar" role="complementary">
    <?php dynamic_sidebar( 'blog-sidebar' ); ?>
</aside>
