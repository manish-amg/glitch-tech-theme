<?php
/**
 * Glitch Tech — Contact Page Template
 * Template Name: Contact Page
 * Split layout: contact info + form, plus onboarding brief below.
 *
 * @package GlitchTech
 */

get_header();
?>

<!-- Hero -->
<section class="gt-section-sm gt-bg-dark gt-scanlines" style="padding-top:140px">
    <div class="gt-container">
        <?php gt_breadcrumbs(); ?>
        <div style="margin-top:32px">
            <?php gt_section_tag( __( 'Get in Touch', 'glitch-tech' ) ); ?>
            <h1 class="gt-h1 gt-reveal">
                <?php esc_html_e( 'Let\'s Start a', 'glitch-tech' ); ?><br>
                <span style="color:var(--gt-cyan)"><?php esc_html_e( 'Conversation', 'glitch-tech' ); ?></span>
            </h1>
        </div>
    </div>
</section>

<!-- Contact Split -->
<section class="gt-section">
    <div class="gt-container">
        <div class="gt-contact-grid">

            <!-- LEFT: Info + Map -->
            <div class="gt-reveal-left">

                <div class="gt-contact-info-item">
                    <div class="gt-contact-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M21 10C21 17 12 23 12 23C12 23 3 17 3 10C3 5.02944 7.02944 1 12 1C16.9706 1 21 5.02944 21 10Z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="2"/></svg>
                    </div>
                    <div>
                        <div class="gt-contact-info-label"><?php esc_html_e( 'Address', 'glitch-tech' ); ?></div>
                        <div class="gt-contact-info-value">
                            Glitch Tech Pvt. Ltd.<br>
                            Lalitpur-10, Kathmandu Valley<br>
                            Nepal
                        </div>
                    </div>
                </div>

                <div class="gt-contact-info-item">
                    <div class="gt-contact-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M22 6L12 13L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </div>
                    <div>
                        <div class="gt-contact-info-label"><?php esc_html_e( 'Email', 'glitch-tech' ); ?></div>
                        <div class="gt-contact-info-value">
                            <a href="mailto:hello@theglitchtech.com" style="color:var(--gt-cyan)">hello@theglitchtech.com</a>
                        </div>
                    </div>
                </div>

                <div class="gt-contact-info-item">
                    <div class="gt-contact-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M21 16.42V19.956C21.001 20.5258 20.7338 21.0641 20.2724 21.4263C19.811 21.7885 19.2049 21.9378 18.643 21.836C15.5648 21.3475 12.6031 20.1957 9.99 18.38C7.55435 16.7191 5.50001 14.6648 3.83897 12.229C2.01787 9.6069 0.866254 6.631 0.382031 3.5377C0.280609 2.97744 0.428882 2.37281 0.789384 1.91201C1.14989 1.45121 1.68481 1.18314 2.254 1.182H5.792C6.79697 1.172 7.65649 1.87942 7.814 2.871C7.96218 3.86212 8.2175 4.83413 8.57499 5.771C8.84218 6.46556 8.65554 7.24981 8.10099 7.756L6.609 9.248C8.18201 11.7876 10.2124 13.818 12.752 15.391L14.244 13.899C14.7502 13.3445 15.5344 13.1578 16.229 13.425C17.1659 13.7825 18.1379 14.0378 19.129 14.186C20.1325 14.3453 20.8466 15.2173 20.829 16.235L21 16.42Z" stroke="currentColor" stroke-width="2"/></svg>
                    </div>
                    <div>
                        <div class="gt-contact-info-label"><?php esc_html_e( 'Phone', 'glitch-tech' ); ?></div>
                        <div class="gt-contact-info-value" style="color:var(--gt-gray-400)"><?php esc_html_e( '(Available on inquiry)', 'glitch-tech' ); ?></div>
                    </div>
                </div>

                <div class="gt-contact-info-item">
                    <div class="gt-contact-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 6v6l4 2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </div>
                    <div>
                        <div class="gt-contact-info-label"><?php esc_html_e( 'Response Time', 'glitch-tech' ); ?></div>
                        <div class="gt-contact-info-value"><?php esc_html_e( 'Within 24 hours', 'glitch-tech' ); ?></div>
                    </div>
                </div>

                <!-- Social links -->
                <div style="display:flex;gap:12px;margin-top:8px;margin-bottom:32px">
                    <a href="https://www.facebook.com/theglitchtech" target="_blank" rel="noopener" class="gt-share-btn">FB</a>
                    <a href="https://www.instagram.com/theglitchtech" target="_blank" rel="noopener" class="gt-share-btn">IG</a>
                    <a href="https://www.linkedin.com/company/theglitchtech" target="_blank" rel="noopener" class="gt-share-btn">LI</a>
                    <a href="https://www.tiktok.com/@theglitchtech" target="_blank" rel="noopener" class="gt-share-btn">TK</a>
                </div>

                <!-- Google Maps embed -->
                <div class="gt-map-wrap">
                    <iframe
                        title="<?php esc_attr_e( 'Glitch Tech location — Lalitpur, Kathmandu', 'glitch-tech' ); ?>"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28266.69316553803!2d85.29814!3d27.6588!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb19aa1d4b55db%3A0xe2ada6b8cb4cb96a!2sLalitpur%2C%20Nepal!5e0!3m2!1sen!2snp!4v1715000000000"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

            </div>

            <!-- RIGHT: Contact Form -->
            <div class="gt-reveal-right">
                <div style="background:var(--gt-card);border:1px solid var(--gt-border);border-radius:8px;padding:48px">
                    <h2 style="font-family:'Syne',sans-serif;font-size:28px;font-weight:700;margin-bottom:8px">
                        <?php esc_html_e( 'Send a Message', 'glitch-tech' ); ?>
                    </h2>
                    <p style="color:var(--gt-gray-400);font-size:14px;margin-bottom:32px">
                        <?php esc_html_e( 'Quick question or full brief? Either way, we\'re listening.', 'glitch-tech' ); ?>
                    </p>
                    <?php get_template_part( 'template-parts/forms/contact-form' ); ?>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Onboarding Section -->
<section class="gt-section gt-bg-dark gt-scanlines">
    <div class="gt-container">

        <div style="text-align:center;max-width:640px;margin:0 auto 64px" class="gt-reveal">
            <?php gt_section_tag( __( 'Ready for More?', 'glitch-tech' ) ); ?>
            <h2 class="gt-h2">
                <?php esc_html_e( 'Start Your Project', 'glitch-tech' ); ?><br>
                <span style="color:var(--gt-cyan)"><?php esc_html_e( 'Brief', 'glitch-tech' ); ?></span>
            </h2>
            <p style="color:var(--gt-gray-400);margin-top:16px">
                <?php esc_html_e( 'Fill in this 4-step form and we\'ll prepare a customized proposal for your business within 48 hours.', 'glitch-tech' ); ?>
            </p>
        </div>

        <div style="max-width:860px;margin:0 auto" class="gt-reveal">
            <div style="background:var(--gt-card);border:1px solid var(--gt-border);border-radius:8px;padding:48px">
                <?php get_template_part( 'template-parts/forms/onboarding-form' ); ?>
            </div>
        </div>

    </div>
</section>

<?php get_footer(); ?>
