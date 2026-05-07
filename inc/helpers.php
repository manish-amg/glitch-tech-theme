<?php
/**
 * Glitch Tech — Helper Functions
 * Shared utility functions used across templates.
 *
 * @package GlitchTech
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Output breadcrumbs.
 */
function gt_breadcrumbs() {
    get_template_part( 'template-parts/components/breadcrumbs' );
}

/**
 * Get SVG icon by name. Returns safe inline SVG string.
 */
function gt_icon( $name, $size = 24, $class = '' ) {
    $icons = [
        'arrow-right' => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'arrow-up'    => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none"><path d="M12 19V5M5 12L12 5L19 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'digital'     => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 48 48" fill="none"><rect x="4" y="4" width="40" height="40" rx="4" stroke="currentColor" stroke-width="2"/><path d="M16 24h4l4-8 4 16 4-8h4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'code'        => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 48 48" fill="none"><path d="M18 16L8 24L18 32M30 16L40 24L30 32" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M26 12L22 36" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>',
        'brand'       => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 48 48" fill="none"><circle cx="24" cy="24" r="18" stroke="currentColor" stroke-width="2"/><path d="M24 8V24L32 32" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><circle cx="24" cy="24" r="4" fill="currentColor"/></svg>',
        'social'      => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 48 48" fill="none"><circle cx="36" cy="12" r="6" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="24" r="6" stroke="currentColor" stroke-width="2"/><circle cx="36" cy="36" r="6" stroke="currentColor" stroke-width="2"/><path d="M18 21L30 15M18 27L30 33" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
        'ads'         => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 48 48" fill="none"><rect x="4" y="12" width="40" height="28" rx="4" stroke="currentColor" stroke-width="2"/><path d="M16 28V32M24 22V32M32 26V32" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><circle cx="36" cy="10" r="6" fill="#FF3B3B"/><path d="M34 10H38M36 8V12" stroke="white" stroke-width="1.5" stroke-linecap="round"/></svg>',
        'seo'         => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 48 48" fill="none"><circle cx="20" cy="20" r="14" stroke="currentColor" stroke-width="2"/><path d="M30 30L42 42" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><path d="M14 20h12M20 14v12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
        'facebook'    => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
        'instagram'   => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>',
        'linkedin'    => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
        'tiktok'      => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>',
        'close'       => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none"><path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
        'star'        => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>',
        'check'       => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    ];

    if ( isset( $icons[ $name ] ) ) {
        $svg = $icons[ $name ];
        if ( $class ) {
            $svg = str_replace( '<svg ', '<svg class="' . esc_attr( $class ) . '" ', $svg );
        }
        return $svg;
    }
    return '';
}

/**
 * Echo an SVG icon.
 */
function gt_the_icon( $name, $size = 24, $class = '' ) {
    // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    echo gt_icon( $name, $size, $class );
}

/**
 * Output pagination for archive pages.
 */
function gt_pagination() {
    $args = [
        'prev_text' => '← ' . __( 'Previous', 'glitch-tech' ),
        'next_text' => __( 'Next', 'glitch-tech' ) . ' →',
        'before_page_number' => '',
    ];
    echo '<div class="gt-pagination">';
    echo paginate_links( $args );
    echo '</div>';
}

/**
 * Get theme color as a CSS variable string.
 */
function gt_color( $var ) {
    return 'var(--gt-' . esc_attr( $var ) . ')';
}

/**
 * Check if current page is any front-facing page (not admin).
 */
function gt_is_frontend() {
    return ! is_admin();
}

/**
 * Output a section tag / label with optional line.
 */
function gt_section_tag( $text ) {
    echo '<div class="gt-section-tag"><span>' . esc_html( $text ) . '</span></div>';
}
