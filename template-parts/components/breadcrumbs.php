<?php
/**
 * Glitch Tech — Breadcrumbs Component
 * Custom breadcrumb trail without plugins.
 *
 * @package GlitchTech
 */

$separator = '<span style="color:var(--gt-gray-600);margin:0 8px">/</span>';
$items     = [];

// Home
$items[] = '<a href="' . esc_url( home_url( '/' ) ) . '" style="color:var(--gt-gray-400);text-decoration:none;transition:color 0.3s" onmouseover="this.style.color=\'var(--gt-white)\'" onmouseout="this.style.color=\'var(--gt-gray-400)\'">' . esc_html__( 'Home', 'glitch-tech' ) . '</a>';

if ( is_singular( 'post' ) ) {
    $cats = get_the_category();
    if ( $cats ) {
        $items[] = '<a href="' . esc_url( home_url( '/blog/' ) ) . '" style="color:var(--gt-gray-400);text-decoration:none">' . esc_html__( 'Blog', 'glitch-tech' ) . '</a>';
        $items[] = '<a href="' . esc_url( get_category_link( $cats[0]->term_id ) ) . '" style="color:var(--gt-gray-400);text-decoration:none">' . esc_html( $cats[0]->name ) . '</a>';
    }
    $items[] = '<span style="color:var(--gt-white)">' . esc_html( get_the_title() ) . '</span>';

} elseif ( is_singular( 'portfolio' ) ) {
    $items[] = '<a href="' . esc_url( home_url( '/work/' ) ) . '" style="color:var(--gt-gray-400);text-decoration:none">' . esc_html__( 'Work', 'glitch-tech' ) . '</a>';
    $items[] = '<span style="color:var(--gt-white)">' . esc_html( get_the_title() ) . '</span>';

} elseif ( is_singular( 'case_study' ) ) {
    $items[] = '<a href="' . esc_url( home_url( '/case-studies/' ) ) . '" style="color:var(--gt-gray-400);text-decoration:none">' . esc_html__( 'Case Studies', 'glitch-tech' ) . '</a>';
    $items[] = '<span style="color:var(--gt-white)">' . esc_html( get_the_title() ) . '</span>';

} elseif ( is_singular() ) {
    $items[] = '<span style="color:var(--gt-white)">' . esc_html( get_the_title() ) . '</span>';

} elseif ( is_category() ) {
    $items[] = '<a href="' . esc_url( home_url( '/blog/' ) ) . '" style="color:var(--gt-gray-400);text-decoration:none">' . esc_html__( 'Blog', 'glitch-tech' ) . '</a>';
    $items[] = '<span style="color:var(--gt-white)">' . esc_html( single_cat_title( '', false ) ) . '</span>';

} elseif ( is_post_type_archive( 'portfolio' ) ) {
    $items[] = '<span style="color:var(--gt-white)">' . esc_html__( 'Work', 'glitch-tech' ) . '</span>';

} elseif ( is_search() ) {
    $items[] = '<span style="color:var(--gt-white)">' . sprintf( esc_html__( 'Search: %s', 'glitch-tech' ), get_search_query() ) . '</span>';

} elseif ( is_404() ) {
    $items[] = '<span style="color:var(--gt-red)">' . esc_html__( '404 — Not Found', 'glitch-tech' ) . '</span>';
}

if ( count( $items ) <= 1 ) return;
?>

<nav class="gt-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'glitch-tech' ); ?>">
    <ol style="display:flex;align-items:center;list-style:none;flex-wrap:wrap;font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:1px;text-transform:uppercase">
        <?php foreach ( $items as $i => $item ) : ?>
            <li style="display:flex;align-items:center">
                <?php echo $item; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <?php if ( $i < count( $items ) - 1 ) echo $separator; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
