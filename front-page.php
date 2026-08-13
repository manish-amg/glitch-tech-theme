<?php
/**
 * Glitch Tech — front-page.php
 * Homepage template. Assembles all homepage sections.
 *
 * @package GlitchTech
 */

get_header();
?>

<?php get_template_part( 'template-parts/homepage/hero' ); ?>
<?php get_template_part( 'template-parts/homepage/services' ); ?>
<?php get_template_part( 'template-parts/homepage/stats' ); ?>
<?php get_template_part( 'template-parts/homepage/clients' ); ?>
<?php get_template_part( 'template-parts/homepage/portfolio-preview' ); ?>
<?php get_template_part( 'template-parts/homepage/process' ); ?>
<?php get_template_part( 'template-parts/homepage/testimonials' ); ?>
<?php get_template_part( 'template-parts/homepage/cta' ); ?>

<?php get_footer(); ?>
