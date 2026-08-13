<?php
/**
 * Glitch Tech — Client Roster
 * Real client list from the GT Company Profile, grouped by industry.
 * Text-based wall until real logo image assets are uploaded (Settings → Glitch Tech Settings → Clients tab).
 *
 * @package GlitchTech
 */

$section_tag = gt_option( 'gt_clients_tag',      '// Who We Work With' );
$heading1    = gt_option( 'gt_clients_heading1', __( '60+ Clients Across', 'glitch-tech' ) );
$heading2    = gt_option( 'gt_clients_heading2', __( "Nepal's Industries", 'glitch-tech' ) );

$client_groups = [
    __( 'Government / NGO', 'glitch-tech' ) => [
        'Nepal Airlines', 'Nepal Tourism Board', 'nepalNOW', 'Ethical Travel Portal',
        '#photoNepal', 'Federation of Handicraft Associations of Nepal',
        'Building Energy Efficiency in Nepal',
    ],
    __( 'Tech & IT', 'glitch-tech' ) => [
        'Foodmandu', 'Thakral One', 'Astral', 'Midas eCLASS', 'Upaya', 'Smart Techs', 'Saral Mind',
    ],
    __( 'Education', 'glitch-tech' ) => [
        "King's College", 'ACCA Think Ahead', 'Monastic College', 'Pragyan Academy',
        'e-Planet Education Planet', 'A ONE Global Consultants',
    ],
    __( 'Health', 'glitch-tech' ) => [
        'Purbanchal Cancer Hospital', 'B&C Medical College', 'Maya IVF Clinic',
        'Dhaulagiri Hospital & Referral Center',
    ],
    __( 'Real Estate', 'glitch-tech' ) => [
        'Brihat Group', 'Design Station', 'Danube Home', 'Karya Nirman',
    ],
    __( 'Automobile', 'glitch-tech' ) => [
        'Parivar Automobile', 'Shine & Reflect', 'Sita Ram Motors',
    ],
    __( 'Hospitality & Adventure', 'glitch-tech' ) => [
        'Royal Thai Hospitality', 'Nuri 91 Cafe & Restaurant', 'Food Hub Nepal',
        'World Wide Adventure — Dhulikhel Zipline', 'The Corridors',
    ],
    __( 'Product & Manufacturing', 'glitch-tech' ) => [
        'CAMEO', 'Blossom Kochhar Aroma Magic', 'High Cultured', 'Shree Vairab Jewelry',
        "Nature's Care Australia", 'eChulo', 'Martin Dairy', 'Krishna Bakery & Confectionery', 'FiBRO',
    ],
    __( 'Services', 'glitch-tech' ) => [
        'Antarprerana', 'Jobs Dynamics', 'Roaming Nepal Travel & Tours', 'Himalayan Everest Insurance',
    ],
    __( 'International', 'glitch-tech' ) => [
        'TheVirtualCTO', 'Kidorama', 'Pro Star Soccer Academy', 'haahaa', 'Gail Martin — Asseyez-vous',
    ],
];
?>

<section class="gt-section gt-bg-dark" id="clients">
    <div class="gt-container">

        <div style="text-align:center;max-width:640px;margin:0 auto 56px" class="gt-reveal">
            <?php gt_section_tag( $section_tag ); ?>
            <h2 class="gt-h2 gt-section-heading">
                <?php echo esc_html( $heading1 ); ?><br>
                <em style="font-style:normal;color:var(--gt-cyan)"><?php echo esc_html( $heading2 ); ?></em>
            </h2>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:32px" data-stagger>
            <?php foreach ( $client_groups as $industry => $clients ) : ?>
                <div class="gt-card" style="padding:28px">
                    <h4 style="font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--gt-cyan);margin-bottom:16px">
                        <?php echo esc_html( $industry ); ?>
                    </h4>
                    <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:8px">
                        <?php foreach ( $clients as $client ) : ?>
                            <li style="font-size:14px;color:var(--gt-off-white);line-height:1.5"><?php echo esc_html( $client ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
