<?php
/**
 * Glitch Tech — footer.php
 * Site footer with NAP, nav columns, social links, copyright.
 *
 * @package GlitchTech
 */
?>

</main><!-- /#main-content -->

<!-- =========================================================
     SITE FOOTER
     ========================================================= -->
<footer class="gt-footer" role="contentinfo">
    <div class="gt-container">

        <!-- Footer Grid: Brand + 3 nav columns -->
        <div class="gt-footer-grid">

            <!-- Brand Column -->
            <div class="gt-footer-brand">
                <?php
                if ( has_custom_logo() ) {
                    the_custom_logo();
                } else {
                    echo '<div class="gt-footer-brand-text">GT<span>.</span></div>';
                }
                ?>
                <p><?php echo esc_html( gt_option( 'gt_footer_tagline', __( "Kathmandu's boldest creative digital agency. We build brands, campaigns, and digital experiences that dominate.", 'glitch-tech' ) ) ); ?></p>

                <!-- NAP for local SEO -->
                <address class="gt-footer-nap" style="font-style:normal">
                    <strong style="color:var(--gt-white);font-size:13px">Glitch Tech Pvt. Ltd.</strong><br>
                    <?php
                    $addr1 = gt_option( 'gt_address_1', 'Lalitpur-10, Kathmandu Valley, Nepal' );
                    $addr2 = gt_option( 'gt_address_2' );
                    echo esc_html( $addr1 );
                    if ( $addr2 ) echo '<br>' . esc_html( $addr2 );
                    ?>
                    <br>
                    <?php $email = gt_option( 'gt_email', 'hello@theglitchtech.com' ); ?>
                    <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
                    <?php $phone = gt_option( 'gt_phone' ); if ( $phone ) : ?>
                    <br><a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
                    <?php endif; ?>
                </address>

                <!-- Social links (dynamic from theme options) -->
                <div class="gt-footer-social">
                    <?php
                    $socials = [
                        'gt_social_facebook'  => [ 'label' => 'Facebook',  'icon' => 'facebook' ],
                        'gt_social_instagram' => [ 'label' => 'Instagram', 'icon' => 'instagram' ],
                        'gt_social_linkedin'  => [ 'label' => 'LinkedIn',  'icon' => 'linkedin' ],
                        'gt_social_tiktok'    => [ 'label' => 'TikTok',    'icon' => 'tiktok' ],
                        'gt_social_youtube'   => [ 'label' => 'YouTube',   'icon' => 'youtube' ],
                    ];
                    foreach ( $socials as $opt => $data ) :
                        $url = gt_option( $opt );
                        // Fallback hardcoded URLs for known handles
                        if ( ! $url ) {
                            $fallbacks = [
                                'gt_social_facebook'  => 'https://www.facebook.com/theglitchtech',
                                'gt_social_instagram' => 'https://www.instagram.com/theglitchtech',
                                'gt_social_linkedin'  => 'https://www.linkedin.com/company/theglitchtech',
                                'gt_social_tiktok'    => 'https://www.tiktok.com/@theglitchtech',
                            ];
                            $url = $fallbacks[ $opt ] ?? '';
                        }
                        if ( ! $url ) continue;
                    ?>
                    <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $data['label'] ); ?>">
                        <?php echo gt_icon( $data['icon'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Services Column -->
            <div class="gt-footer-col">
                <h4><?php esc_html_e( 'Services', 'glitch-tech' ); ?></h4>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Digital Marketing', 'glitch-tech' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Web Development', 'glitch-tech' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Brand Identity', 'glitch-tech' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Social Media', 'glitch-tech' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Meta & Google Ads', 'glitch-tech' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'SEO & Analytics', 'glitch-tech' ); ?></a></li>
                </ul>
            </div>

            <!-- Company Column -->
            <div class="gt-footer-col">
                <h4><?php esc_html_e( 'Company', 'glitch-tech' ); ?></h4>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Us', 'glitch-tech' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/work/' ) ); ?>"><?php esc_html_e( 'Our Work', 'glitch-tech' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>"><?php esc_html_e( 'Case Studies', 'glitch-tech' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'glitch-tech' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'glitch-tech' ); ?></a></li>
                </ul>
            </div>

            <!-- Connect Column -->
            <div class="gt-footer-col">
                <h4><?php esc_html_e( 'Connect', 'glitch-tech' ); ?></h4>
                <ul>
                    <?php
                    $connect_links = [
                        __( 'Facebook',  'glitch-tech' ) => gt_option( 'gt_social_facebook',  'https://www.facebook.com/theglitchtech' ),
                        __( 'Instagram', 'glitch-tech' ) => gt_option( 'gt_social_instagram', 'https://www.instagram.com/theglitchtech' ),
                        __( 'LinkedIn',  'glitch-tech' ) => gt_option( 'gt_social_linkedin',  'https://www.linkedin.com/company/theglitchtech' ),
                        __( 'TikTok',   'glitch-tech' ) => gt_option( 'gt_social_tiktok',    'https://www.tiktok.com/@theglitchtech' ),
                        __( 'YouTube',  'glitch-tech' ) => gt_option( 'gt_social_youtube' ),
                    ];
                    foreach ( $connect_links as $label => $url ) :
                        if ( ! $url ) continue;
                        $is_email = strpos( $url, 'mailto:' ) === 0;
                    ?>
                        <li>
                            <a href="<?php echo esc_url( $url ); ?>"
                               <?php if ( ! $is_email ) : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>>
                                <?php echo esc_html( $label ); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li><a href="mailto:<?php echo esc_attr( gt_option( 'gt_email', 'hello@theglitchtech.com' ) ); ?>"><?php esc_html_e( 'Email Us', 'glitch-tech' ); ?></a></li>
                </ul>
            </div>

        </div><!-- /.gt-footer-grid -->

        <!-- Glitch divider line -->
        <div class="gt-glitch-divider"></div>

        <!-- Footer Bottom -->
        <div class="gt-footer-bottom">
            <p>
                &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
                <?php esc_html_e( 'Glitch Tech Pvt. Ltd. All rights reserved.', 'glitch-tech' ); ?>
                &nbsp;|&nbsp;
                <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'glitch-tech' ); ?></a>
            </p>
            <p>
                <?php esc_html_e( 'Made with ❤️ in Lalitpur, Nepal', 'glitch-tech' ); ?>
            </p>
        </div>

    </div><!-- /.gt-container -->
</footer>

<!-- Back to top button -->
<button class="gt-back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'glitch-tech' ); ?>">
    <?php echo gt_icon( 'arrow-up', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</button>

<!-- Floating WhatsApp Button -->
<?php $whatsapp = gt_option( 'gt_whatsapp', '9779800000000' ); if ( $whatsapp ) : ?>
<a href="https://wa.me/<?php echo esc_attr( preg_replace( '/\D/', '', $whatsapp ) ); ?>?text=<?php echo rawurlencode( __( 'Hi Glitch Tech! I\'d like to discuss a project.', 'glitch-tech' ) ); ?>"
   class="gt-whatsapp-btn"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'glitch-tech' ); ?>">
    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
    </svg>
    <span class="gt-whatsapp-btn__label"><?php esc_html_e( 'Chat with us', 'glitch-tech' ); ?></span>
</a>
<?php endif; ?>

<!-- Cookie Banner -->
<?php get_template_part( 'template-parts/cookie-banner' ); ?>

<?php wp_footer(); ?>
</body>
</html>
