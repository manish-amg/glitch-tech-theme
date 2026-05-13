<?php
/**
 * Glitch Tech — Client Onboarding Page Template
 * Template Name: Client Onboarding
 * Standalone landing page for the client onboarding funnel.
 * Includes 4-step form, trust badges, timeline, testimonials, FAQ.
 *
 * @package GlitchTech
 */

get_header();
?>

<!-- Hero -->
<section class="gt-section-sm gt-bg-dark gt-scanlines" style="padding-top:140px">
    <div class="gt-container">
        <div style="max-width:760px">
            <?php gt_section_tag( __( '// Start Your Project', 'glitch-tech' ) ); ?>
            <h1 class="gt-h1 gt-reveal">
                <?php esc_html_e( 'Tell Us About', 'glitch-tech' ); ?><br>
                <span style="color:var(--gt-cyan)"><?php esc_html_e( 'Your Business', 'glitch-tech' ); ?></span>
            </h1>
            <p class="gt-body-lg gt-reveal" style="color:var(--gt-gray-400);margin-top:24px;max-width:560px">
                <?php esc_html_e( 'Fill in this 5-minute brief and receive a tailored proposal within 48 hours. No obligation, no jargon — just a clear path forward.', 'glitch-tech' ); ?>
            </p>

            <!-- Trust Badges -->
            <div class="gt-reveal" style="display:flex;gap:24px;margin-top:36px;flex-wrap:wrap">
                <div style="display:flex;align-items:center;gap:10px;background:var(--gt-card);border:1px solid var(--gt-border);border-radius:40px;padding:10px 20px">
                    <span style="color:var(--gt-cyan);font-size:16px">✓</span>
                    <span style="font-family:'JetBrains Mono',monospace;font-size:12px;letter-spacing:1px;text-transform:uppercase">
                        <?php esc_html_e( 'Free Proposal', 'glitch-tech' ); ?>
                    </span>
                </div>
                <div style="display:flex;align-items:center;gap:10px;background:var(--gt-card);border:1px solid var(--gt-border);border-radius:40px;padding:10px 20px">
                    <span style="color:var(--gt-cyan);font-size:16px">✓</span>
                    <span style="font-family:'JetBrains Mono',monospace;font-size:12px;letter-spacing:1px;text-transform:uppercase">
                        <?php esc_html_e( '48hr Turnaround', 'glitch-tech' ); ?>
                    </span>
                </div>
                <div style="display:flex;align-items:center;gap:10px;background:var(--gt-card);border:1px solid var(--gt-border);border-radius:40px;padding:10px 20px">
                    <span style="color:var(--gt-cyan);font-size:16px">✓</span>
                    <span style="font-family:'JetBrains Mono',monospace;font-size:12px;letter-spacing:1px;text-transform:uppercase">
                        <?php esc_html_e( 'No Obligation', 'glitch-tech' ); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Process Preview -->
<section style="background:var(--gt-card-2);padding:48px 0;border-top:1px solid var(--gt-border);border-bottom:1px solid var(--gt-border)">
    <div class="gt-container">
        <div class="gt-reveal" style="text-align:center;margin-bottom:32px">
            <p style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:3px;text-transform:uppercase;color:var(--gt-gray-400)">
                <?php esc_html_e( 'What happens after you submit', 'glitch-tech' ); ?>
            </p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:0;position:relative" class="gt-reveal">
            <?php
            $steps = [
                [ '01', __( 'Your Brief',   'glitch-tech' ), __( 'Complete the form below',       'glitch-tech' ) ],
                [ '02', __( 'We Analyze',   'glitch-tech' ), __( 'Team reviews your requirements', 'glitch-tech' ) ],
                [ '03', __( 'Proposal',     'glitch-tech' ), __( 'Custom proposal sent in 48hrs',  'glitch-tech' ) ],
                [ '04', __( "Let's Build",  'glitch-tech' ), __( 'Kick-off call & project starts', 'glitch-tech' ) ],
            ];
            foreach ( $steps as $i => $step ) :
            ?>
            <div style="text-align:center;position:relative;padding:0 24px">
                <?php if ( $i < 3 ) : ?>
                <div style="position:absolute;top:20px;right:-1px;width:50%;height:1px;background:linear-gradient(90deg,var(--gt-border),transparent);z-index:0"></div>
                <?php endif; ?>
                <div style="width:40px;height:40px;border-radius:50%;background:var(--gt-card);border:2px solid var(--gt-cyan);display:flex;align-items:center;justify-content:center;font-family:'JetBrains Mono',monospace;font-size:12px;font-weight:700;color:var(--gt-cyan);margin:0 auto 16px;position:relative;z-index:1">
                    <?php echo esc_html( $step[0] ); ?>
                </div>
                <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:15px;margin-bottom:6px"><?php echo esc_html( $step[1] ); ?></div>
                <div style="font-size:13px;color:var(--gt-gray-400)"><?php echo esc_html( $step[2] ); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Main: Form + Sidebar -->
<section class="gt-section">
    <div class="gt-container">
        <div style="display:grid;grid-template-columns:1fr 380px;gap:64px;align-items:start">

            <!-- LEFT: Onboarding Form -->
            <div>
                <div class="gt-reveal" style="margin-bottom:32px">
                    <?php gt_section_tag( __( '// Project Brief', 'glitch-tech' ) ); ?>
                    <h2 class="gt-h2"><?php esc_html_e( 'Your Project Details', 'glitch-tech' ); ?></h2>
                </div>
                <?php get_template_part( 'template-parts/forms/onboarding-form' ); ?>
            </div>

            <!-- RIGHT: Sidebar -->
            <div>

                <!-- Trust testimonials -->
                <div class="gt-card gt-reveal" style="padding:32px;margin-bottom:32px">
                    <div style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:3px;text-transform:uppercase;color:var(--gt-cyan);margin-bottom:24px">
                        <?php esc_html_e( '// Client Voices', 'glitch-tech' ); ?>
                    </div>

                    <?php
                    $sidebar_testimonials = [
                        [
                            'initials' => 'RS',
                            'color'    => 'linear-gradient(135deg,#FF3B3B,#00E5CC)',
                            'name'     => 'Rohan Shrestha',
                            'company'  => 'TravelNepal Co.',
                            'quote'    => 'Got our proposal in 36 hours. Best decision we made for our business.',
                        ],
                        [
                            'initials' => 'PM',
                            'color'    => 'linear-gradient(135deg,#8B5CF6,#EC4899)',
                            'name'     => 'Priya Maharjan',
                            'company'  => 'Himalayan Kitchen',
                            'quote'    => 'The brief process was painless. They understood exactly what we needed.',
                        ],
                        [
                            'initials' => 'AT',
                            'color'    => 'linear-gradient(135deg,#0EA5E9,#22C55E)',
                            'name'     => 'Anil Tamang',
                            'company'  => 'Kathmandu Apparel',
                            'quote'    => 'Professional from day one. The proposal was detailed and on-budget.',
                        ],
                    ];
                    foreach ( $sidebar_testimonials as $t ) :
                    ?>
                    <div style="border-top:1px solid var(--gt-border);padding-top:20px;margin-top:20px">
                        <div style="color:var(--gt-red);font-size:14px;margin-bottom:10px">★★★★★</div>
                        <p style="font-size:14px;line-height:1.6;color:var(--gt-gray-400);font-style:italic;margin-bottom:12px">
                            "<?php echo esc_html( $t['quote'] ); ?>"
                        </p>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div style="width:36px;height:36px;border-radius:50%;background:<?php echo esc_attr( $t['color'] ); ?>;display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:800;font-size:12px;flex-shrink:0">
                                <?php echo esc_html( $t['initials'] ); ?>
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:13px"><?php echo esc_html( $t['name'] ); ?></div>
                                <div style="font-size:12px;color:var(--gt-gray-400)"><?php echo esc_html( $t['company'] ); ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Contact note -->
                <div class="gt-card gt-reveal" style="padding:28px;border-color:var(--gt-cyan);text-align:center">
                    <div style="font-size:24px;margin-bottom:12px">💬</div>
                    <p style="font-size:14px;color:var(--gt-gray-400);margin-bottom:12px">
                        <?php esc_html_e( 'Have questions before filling the form?', 'glitch-tech' ); ?>
                    </p>
                    <a href="mailto:hello@theglitchtech.com" style="color:var(--gt-cyan);font-family:'JetBrains Mono',monospace;font-size:13px">
                        hello@theglitchtech.com
                    </a>
                </div>

            </div>

        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="gt-section gt-bg-dark">
    <div class="gt-container" style="max-width:840px">
        <div style="text-align:center;margin-bottom:56px" class="gt-reveal">
            <?php gt_section_tag( __( '// Common Questions', 'glitch-tech' ) ); ?>
            <h2 class="gt-h2"><?php esc_html_e( 'Before You Begin', 'glitch-tech' ); ?></h2>
        </div>

        <?php
        $faqs = [
            [
                __( 'How long does the proposal process take?', 'glitch-tech' ),
                __( 'We aim to deliver your tailored proposal within 48 hours of receiving your brief. For larger, more complex projects, it may take up to 72 hours to ensure the proposal is comprehensive and accurate.', 'glitch-tech' ),
            ],
            [
                __( 'Is the proposal really free and non-binding?', 'glitch-tech' ),
                __( 'Absolutely. We create detailed proposals at no cost, with no obligation. We want you to feel confident before committing to anything. The proposal is yours to keep, regardless of whether you proceed with us.', 'glitch-tech' ),
            ],
            [
                __( 'What information do I need to complete the brief?', 'glitch-tech' ),
                __( 'Basic business information, your goals, preferred services, and an approximate budget range. The more detail you provide, the more accurate and tailored your proposal will be. You can always add more information later.', 'glitch-tech' ),
            ],
            [
                __( 'What happens after I submit the brief?', 'glitch-tech' ),
                __( 'Our team reviews your requirements and crafts a customized proposal. We\'ll email it to you within 48 hours, then schedule a free 30-minute discovery call to walk through it together and answer any questions.', 'glitch-tech' ),
            ],
            [
                __( 'Do you work with businesses outside Kathmandu?', 'glitch-tech' ),
                __( 'Yes! While we\'re based in Lalitpur, Kathmandu Valley, we work with clients across Nepal and internationally. Most of our collaboration happens digitally, making location no barrier to excellent results.', 'glitch-tech' ),
            ],
        ];
        ?>

        <div class="gt-faq-list">
            <?php foreach ( $faqs as $i => $faq ) : ?>
            <div class="gt-faq-item gt-reveal" style="border-top:1px solid var(--gt-border);padding:24px 0">
                <button class="gt-faq-trigger" style="display:flex;justify-content:space-between;align-items:center;width:100%;background:none;border:none;cursor:pointer;text-align:left;padding:0;color:inherit"
                        aria-expanded="false" aria-controls="faq-<?php echo esc_attr( $i ); ?>">
                    <span style="font-family:'Syne',sans-serif;font-weight:600;font-size:17px"><?php echo esc_html( $faq[0] ); ?></span>
                    <span class="gt-faq-icon" style="font-size:24px;color:var(--gt-cyan);transition:transform 0.3s;flex-shrink:0;margin-left:16px">+</span>
                </button>
                <div id="faq-<?php echo esc_attr( $i ); ?>" style="display:none;padding-top:16px">
                    <p style="color:var(--gt-gray-400);line-height:1.7"><?php echo esc_html( $faq[1] ); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.gt-faq-trigger').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var expanded = btn.getAttribute('aria-expanded') === 'true';
        var id       = btn.getAttribute('aria-controls');
        var panel    = document.getElementById(id);
        var icon     = btn.querySelector('.gt-faq-icon');
        btn.setAttribute('aria-expanded', !expanded);
        panel.style.display = expanded ? 'none' : 'block';
        icon.style.transform = expanded ? 'rotate(0deg)' : 'rotate(45deg)';
    });
});
</script>

<?php get_footer(); ?>
