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
                <p><?php esc_html_e( 'Kathmandu\'s boldest creative digital agency. We build brands, campaigns, and digital experiences that dominate.', 'glitch-tech' ); ?></p>

                <!-- NAP for local SEO -->
                <address class="gt-footer-nap" style="font-style:normal">
                    <strong style="color:var(--gt-white);font-size:13px">Glitch Tech Pvt. Ltd.</strong><br>
                    Lalitpur-10, Kathmandu Valley, Nepal<br>
                    <a href="mailto:hello@theglitchtech.com">hello@theglitchtech.com</a>
                </address>

                <!-- Social links -->
                <div class="gt-footer-social">
                    <a href="https://www.facebook.com/theglitchtech" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Facebook', 'glitch-tech' ); ?>">
                        <?php echo gt_icon( 'facebook', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </a>
                    <a href="https://www.instagram.com/theglitchtech" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Instagram', 'glitch-tech' ); ?>">
                        <?php echo gt_icon( 'instagram', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </a>
                    <a href="https://www.linkedin.com/company/theglitchtech" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'LinkedIn', 'glitch-tech' ); ?>">
                        <?php echo gt_icon( 'linkedin', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </a>
                    <a href="https://www.tiktok.com/@theglitchtech" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'TikTok', 'glitch-tech' ); ?>">
                        <?php echo gt_icon( 'tiktok', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </a>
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
                    <li><a href="https://www.facebook.com/theglitchtech" target="_blank" rel="noopener"><?php esc_html_e( 'Facebook', 'glitch-tech' ); ?></a></li>
                    <li><a href="https://www.instagram.com/theglitchtech" target="_blank" rel="noopener"><?php esc_html_e( 'Instagram', 'glitch-tech' ); ?></a></li>
                    <li><a href="https://www.linkedin.com/company/theglitchtech" target="_blank" rel="noopener"><?php esc_html_e( 'LinkedIn', 'glitch-tech' ); ?></a></li>
                    <li><a href="https://www.tiktok.com/@theglitchtech" target="_blank" rel="noopener"><?php esc_html_e( 'TikTok', 'glitch-tech' ); ?></a></li>
                    <li><a href="mailto:hello@theglitchtech.com"><?php esc_html_e( 'Email Us', 'glitch-tech' ); ?></a></li>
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

<?php wp_footer(); ?>
</body>
</html>
