<?php
/**
 * Glitch Tech — Homepage Stats Section
 * Animated counter stats with GSAP ScrollTrigger.
 *
 * @package GlitchTech
 */

$stats = [
    [ 'num' => 50,  'suffix' => '+', 'label' => __( 'Clients Served', 'glitch-tech' ) ],
    [ 'num' => 120, 'suffix' => '+', 'label' => __( 'Projects Delivered', 'glitch-tech' ) ],
    [ 'num' => 3,   'suffix' => '+', 'label' => __( 'Years of Glitch', 'glitch-tech' ) ],
    [ 'num' => 98,  'suffix' => '%', 'label' => __( 'Client Satisfaction', 'glitch-tech' ) ],
];
?>

<section class="gt-stats gt-scanlines" id="stats">
    <div class="gt-container">
        <div class="gt-stats-grid">
            <?php foreach ( $stats as $stat ) : ?>
                <div class="gt-reveal">
                    <div class="gt-stat-num">
                        <span data-counter="<?php echo esc_attr( $stat['num'] ); ?>" data-suffix="<?php echo esc_attr( $stat['suffix'] ); ?>">
                            0<?php echo esc_html( $stat['suffix'] ); ?>
                        </span>
                    </div>
                    <div class="gt-stat-label"><?php echo esc_html( $stat['label'] ); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
