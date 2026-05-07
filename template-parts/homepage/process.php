<?php
/**
 * Glitch Tech — Homepage Process Section
 * 5-step agency process with connecting line.
 *
 * @package GlitchTech
 */

$steps = [
    [
        'num'   => '01',
        'title' => __( 'Discover', 'glitch-tech' ),
        'desc'  => __( 'Deep research into your market, audience, and goals.', 'glitch-tech' ),
    ],
    [
        'num'   => '02',
        'title' => __( 'Design', 'glitch-tech' ),
        'desc'  => __( 'Visual direction that sets you apart from your competitors.', 'glitch-tech' ),
    ],
    [
        'num'   => '03',
        'title' => __( 'Build', 'glitch-tech' ),
        'desc'  => __( 'Development and integration with precision and speed.', 'glitch-tech' ),
    ],
    [
        'num'   => '04',
        'title' => __( 'Launch', 'glitch-tech' ),
        'desc'  => __( 'Full QA testing, performance audit, and go-live.', 'glitch-tech' ),
    ],
    [
        'num'   => '05',
        'title' => __( 'Grow', 'glitch-tech' ),
        'desc'  => __( 'Ongoing optimization, reporting, and scaling.', 'glitch-tech' ),
    ],
];
?>

<section class="gt-section gt-bg-dark" id="process">
    <div class="gt-container">

        <div style="text-align:center;max-width:640px;margin:0 auto 80px" class="gt-reveal">
            <?php gt_section_tag( __( 'How We Work', 'glitch-tech' ) ); ?>
            <h2 class="gt-h2 gt-section-heading">
                <?php esc_html_e( 'Our Process,', 'glitch-tech' ) ?><br>
                <em style="font-style:normal;color:var(--gt-red)"><?php esc_html_e( 'Your Results', 'glitch-tech' ); ?></em>
            </h2>
        </div>

        <div class="gt-process">
            <?php foreach ( $steps as $step ) : ?>
                <div class="gt-process-step gt-reveal">
                    <div class="gt-process-num"><?php echo esc_html( $step['num'] ); ?></div>
                    <div class="gt-process-dot"></div>
                    <h3 class="gt-process-title"><?php echo esc_html( $step['title'] ); ?></h3>
                    <p class="gt-process-desc"><?php echo esc_html( $step['desc'] ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
