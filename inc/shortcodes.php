<?php
/**
 * Glitch Tech — Shortcodes
 *
 * @package GlitchTech
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// =========================================================
// [gt_cta text="..." url="..." style="primary|ghost"]
// =========================================================
function gt_shortcode_cta( $atts ) {
    $a = shortcode_atts( [
        'text'  => __( 'Get Started', 'glitch-tech' ),
        'url'   => '#',
        'style' => 'primary',
    ], $atts );
    $class = 'ghost' === $a['style'] ? 'gt-btn gt-btn--ghost' : 'gt-btn gt-btn--primary';
    return '<a href="' . esc_url( $a['url'] ) . '" class="' . esc_attr( $class ) . '">' . esc_html( $a['text'] ) . '</a>';
}
add_shortcode( 'gt_cta', 'gt_shortcode_cta' );

// =========================================================
// [gt_stat num="300+" label="Clients"]
// =========================================================
function gt_shortcode_stat( $atts ) {
    $a = shortcode_atts( [
        'num'   => '0',
        'label' => '',
    ], $atts );
    return '<div class="gt-stat-block"><span class="gt-stat-num">' . esc_html( $a['num'] ) . '</span><span class="gt-stat-label">' . esc_html( $a['label'] ) . '</span></div>';
}
add_shortcode( 'gt_stat', 'gt_shortcode_stat' );

// =========================================================
// [gt_services_grid]
// =========================================================
function gt_shortcode_services_grid( $atts ) {
    $a = shortcode_atts( [ 'limit' => 6 ], $atts );

    $query = new WP_Query( [
        'post_type'      => 'page',
        'posts_per_page' => (int) $a['limit'],
        'meta_key'       => '_wp_page_template',
        'meta_value'     => 'single-service.php',
        'no_found_rows'  => true,
    ] );

    if ( ! $query->have_posts() ) return '';

    ob_start();
    echo '<div class="gt-services-grid gt-grid gt-grid--3">';
    while ( $query->have_posts() ) : $query->the_post();
        $icon = get_post_meta( get_the_ID(), '_gt_service_icon', true );
        echo '<div class="gt-service-card">';
        if ( $icon ) echo '<div class="gt-service-card__icon" aria-hidden="true">' . wp_kses_post( $icon ) . '</div>';
        echo '<h3 class="gt-service-card__title">' . esc_html( get_the_title() ) . '</h3>';
        echo '<p class="gt-service-card__excerpt">' . esc_html( get_the_excerpt() ) . '</p>';
        echo '<a href="' . esc_url( get_permalink() ) . '" class="gt-service-card__link">' . esc_html__( 'Learn more', 'glitch-tech' ) . ' →</a>';
        echo '</div>';
    endwhile;
    wp_reset_postdata();
    echo '</div>';
    return ob_get_clean();
}
add_shortcode( 'gt_services_grid', 'gt_shortcode_services_grid' );

// =========================================================
// [gt_testimonials limit="3"]
// =========================================================
function gt_shortcode_testimonials( $atts ) {
    $a = shortcode_atts( [ 'limit' => 3 ], $atts );

    $query = new WP_Query( [
        'post_type'      => 'testimonial',
        'posts_per_page' => (int) $a['limit'],
        'no_found_rows'  => true,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ] );

    if ( ! $query->have_posts() ) return '';

    ob_start();
    echo '<div class="gt-testimonials-grid gt-grid gt-grid--3">';
    while ( $query->have_posts() ) : $query->the_post();
        $rating  = (int) get_post_meta( get_the_ID(), '_gt_rating', true );
        $company = get_post_meta( get_the_ID(), '_gt_company', true );
        $role    = get_post_meta( get_the_ID(), '_gt_role', true );
        $rating  = max( 1, min( 5, $rating ?: 5 ) );
        echo '<div class="gt-testimonial-card">';
        echo '<div class="gt-testimonial-stars" aria-label="' . esc_attr( $rating . ' out of 5 stars' ) . '">';
        for ( $i = 1; $i <= 5; $i++ ) {
            $filled = $i <= $rating ? 'gt-star--filled' : 'gt-star--empty';
            echo '<span class="gt-star ' . esc_attr( $filled ) . '" aria-hidden="true">★</span>';
        }
        echo '</div>';
        echo '<blockquote class="gt-testimonial-quote">' . wp_kses_post( get_the_excerpt() ?: get_the_content() ) . '</blockquote>';
        echo '<cite class="gt-testimonial-cite">';
        echo '<strong>' . esc_html( get_the_title() ) . '</strong>';
        if ( $company || $role ) {
            echo '<span>' . esc_html( implode( ', ', array_filter( [ $role, $company ] ) ) ) . '</span>';
        }
        echo '</cite>';
        echo '</div>';
    endwhile;
    wp_reset_postdata();
    echo '</div>';
    return ob_get_clean();
}
add_shortcode( 'gt_testimonials', 'gt_shortcode_testimonials' );

// =========================================================
// [gt_team limit="4"]
// =========================================================
function gt_shortcode_team( $atts ) {
    $a = shortcode_atts( [ 'limit' => 4 ], $atts );

    $query = new WP_Query( [
        'post_type'      => 'team_member',
        'posts_per_page' => (int) $a['limit'],
        'no_found_rows'  => true,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ] );

    if ( ! $query->have_posts() ) return '';

    ob_start();
    echo '<div class="gt-team-grid gt-grid gt-grid--4">';
    while ( $query->have_posts() ) : $query->the_post();
        $role = get_post_meta( get_the_ID(), '_gt_role', true );
        echo '<div class="gt-team-card">';
        if ( has_post_thumbnail() ) {
            echo '<div class="gt-team-card__photo">';
            the_post_thumbnail( 'gt-square', [ 'alt' => esc_attr( get_the_title() ) ] );
            echo '</div>';
        }
        echo '<div class="gt-team-card__info">';
        echo '<h3 class="gt-team-card__name">' . esc_html( get_the_title() ) . '</h3>';
        if ( $role ) echo '<p class="gt-team-card__role">' . esc_html( $role ) . '</p>';
        echo '</div>';
        echo '</div>';
    endwhile;
    wp_reset_postdata();
    echo '</div>';
    return ob_get_clean();
}
add_shortcode( 'gt_team', 'gt_shortcode_team' );
