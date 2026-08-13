<?php
/**
 * Glitch Tech — Homepage Stats Section
 * Animated counters. All content editable via Settings → Glitch Tech Settings → Homepage tab.
 *
 * @package GlitchTech
 */

$default_stats = [
    1 => [ 'num' => '60',   'suffix' => '+', 'label' => __( 'Clients Served',        'glitch-tech' ) ],
    2 => [ 'num' => '60',   'suffix' => '+', 'label' => __( 'Websites Built',        'glitch-tech' ) ],
    3 => [ 'num' => '20',   'suffix' => '+', 'label' => __( 'Apps Built',            'glitch-tech' ) ],
    4 => [ 'num' => '10',   'suffix' => '+', 'label' => __( 'Years of Experience',   'glitch-tech' ) ],
];

$stats = [];
for ( $i = 1; $i <= 4; $i++ ) {
    $num    = gt_option( 'gt_stat_' . $i . '_num',    $default_stats[ $i ]['num'] );
    $suffix = gt_option( 'gt_stat_' . $i . '_suffix', $default_stats[ $i ]['suffix'] );
    $label  = gt_option( 'gt_stat_' . $i . '_label',  $default_stats[ $i ]['label'] );
    if ( $num || $label ) {
        $stats[] = compact( 'num', 'suffix', 'label' );
    }
}

if ( empty( $stats ) ) return;
?>

<section class="gt-stats gt-scanlines" id="stats">
    <div class="gt-container">
        <div class="gt-stats-grid">
            <?php foreach ( $stats as $stat ) : ?>
                <div class="gt-reveal">
                    <div class="gt-stat-num">
                        <span data-counter="<?php echo esc_attr( $stat['num'] ); ?>"
                              data-suffix="<?php echo esc_attr( $stat['suffix'] ); ?>">
                            0<?php echo esc_html( $stat['suffix'] ); ?>
                        </span>
                    </div>
                    <div class="gt-stat-label"><?php echo esc_html( $stat['label'] ); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
