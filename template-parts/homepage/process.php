<?php
/**
 * Glitch Tech — Homepage Process Section
 * All content editable via Settings → Glitch Tech Settings → Process tab.
 *
 * @package GlitchTech
 */

$section_tag  = gt_option( 'gt_process_tag',      '// How We Work' );
$heading1     = gt_option( 'gt_process_heading1',  __( 'Our Process,', 'glitch-tech' ) );
$heading2     = gt_option( 'gt_process_heading2',  __( 'Your Results', 'glitch-tech' ) );

$default_steps = [
    1 => [ 'num' => '01', 'title' => __( 'Discover', 'glitch-tech' ), 'desc' => __( 'Deep research into your market, audience, and goals.',               'glitch-tech' ) ],
    2 => [ 'num' => '02', 'title' => __( 'Design',   'glitch-tech' ), 'desc' => __( 'Visual direction that sets you apart from your competitors.',         'glitch-tech' ) ],
    3 => [ 'num' => '03', 'title' => __( 'Build',    'glitch-tech' ), 'desc' => __( 'Development and integration with precision and speed.',               'glitch-tech' ) ],
    4 => [ 'num' => '04', 'title' => __( 'Launch',   'glitch-tech' ), 'desc' => __( 'Full QA testing, performance audit, and go-live.',                   'glitch-tech' ) ],
    5 => [ 'num' => '05', 'title' => __( 'Grow',     'glitch-tech' ), 'desc' => __( 'Ongoing optimization, reporting, and scaling.',                      'glitch-tech' ) ],
];

$steps = [];
for ( $i = 1; $i <= 5; $i++ ) {
    $num   = gt_option( 'gt_process_' . $i . '_num',   $default_steps[ $i ]['num'] );
    $title = gt_option( 'gt_process_' . $i . '_title', $default_steps[ $i ]['title'] );
    $desc  = gt_option( 'gt_process_' . $i . '_desc',  $default_steps[ $i ]['desc'] );
    if ( $title ) {
        $steps[] = compact( 'num', 'title', 'desc' );
    }
}
?>

<section class="gt-section gt-bg-dark" id="process">
    <div class="gt-container">

        <div style="text-align:center;max-width:640px;margin:0 auto 80px" class="gt-reveal">
            <?php gt_section_tag( $section_tag ); ?>
            <h2 class="gt-h2 gt-section-heading">
                <?php echo esc_html( $heading1 ); ?><br>
                <em style="font-style:normal;color:var(--gt-red)"><?php echo esc_html( $heading2 ); ?></em>
            </h2>
        </div>

        <div class="gt-process">
            <?php foreach ( $steps as $step ) : ?>
                <div class="gt-process-step gt-reveal">
                    <?php if ( $step['num'] ) : ?>
                        <div class="gt-process-num"><?php echo esc_html( $step['num'] ); ?></div>
                    <?php endif; ?>
                    <div class="gt-process-dot"></div>
                    <h3 class="gt-process-title"><?php echo esc_html( $step['title'] ); ?></h3>
                    <?php if ( $step['desc'] ) : ?>
                        <p class="gt-process-desc"><?php echo esc_html( $step['desc'] ); ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
