<?php
/**
 * Glitch Tech — Contact Form
 * AJAX-powered contact form with nonce verification.
 *
 * @package GlitchTech
 */
?>

<form id="gt-contact-form" class="gt-contact-form" novalidate autocomplete="on">

    <!-- Row 1: Name + Email -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
        <div class="gt-form-group">
            <label class="gt-form-label" for="contact-name"><?php esc_html_e( 'Your Name *', 'glitch-tech' ); ?></label>
            <input type="text"
                   id="contact-name"
                   name="name"
                   class="gt-form-input"
                   required
                   autocomplete="name"
                   placeholder="<?php esc_attr_e( 'Manish Amgain', 'glitch-tech' ); ?>">
        </div>
        <div class="gt-form-group">
            <label class="gt-form-label" for="contact-email"><?php esc_html_e( 'Email Address *', 'glitch-tech' ); ?></label>
            <input type="email"
                   id="contact-email"
                   name="email"
                   class="gt-form-input"
                   required
                   autocomplete="email"
                   placeholder="<?php esc_attr_e( 'hello@company.com', 'glitch-tech' ); ?>">
        </div>
    </div>

    <!-- Row 2: Phone + Company -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
        <div class="gt-form-group">
            <label class="gt-form-label" for="contact-phone"><?php esc_html_e( 'Phone Number', 'glitch-tech' ); ?></label>
            <input type="tel"
                   id="contact-phone"
                   name="phone"
                   class="gt-form-input"
                   autocomplete="tel"
                   placeholder="<?php esc_attr_e( '+977 98XXXXXXXX', 'glitch-tech' ); ?>">
        </div>
        <div class="gt-form-group">
            <label class="gt-form-label" for="contact-company"><?php esc_html_e( 'Company / Business', 'glitch-tech' ); ?></label>
            <input type="text"
                   id="contact-company"
                   name="company"
                   class="gt-form-input"
                   autocomplete="organization"
                   placeholder="<?php esc_attr_e( 'Your Business Name', 'glitch-tech' ); ?>">
        </div>
    </div>

    <!-- Row 3: Service + Budget -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
        <div class="gt-form-group">
            <label class="gt-form-label" for="contact-service"><?php esc_html_e( 'Service Interested In', 'glitch-tech' ); ?></label>
            <select id="contact-service" name="service" class="gt-form-input">
                <option value=""><?php esc_html_e( 'Select a service', 'glitch-tech' ); ?></option>
                <option><?php esc_html_e( 'Digital Marketing', 'glitch-tech' ); ?></option>
                <option><?php esc_html_e( 'Web Development', 'glitch-tech' ); ?></option>
                <option><?php esc_html_e( 'Brand Identity & Design', 'glitch-tech' ); ?></option>
                <option><?php esc_html_e( 'Social Media Marketing', 'glitch-tech' ); ?></option>
                <option><?php esc_html_e( 'Meta & Google Ads', 'glitch-tech' ); ?></option>
                <option><?php esc_html_e( 'SEO & Analytics', 'glitch-tech' ); ?></option>
                <option><?php esc_html_e( 'Full Package', 'glitch-tech' ); ?></option>
            </select>
        </div>
        <div class="gt-form-group">
            <label class="gt-form-label" for="contact-budget"><?php esc_html_e( 'Monthly Budget', 'glitch-tech' ); ?></label>
            <select id="contact-budget" name="budget" class="gt-form-input">
                <option value=""><?php esc_html_e( 'Select range', 'glitch-tech' ); ?></option>
                <option><?php esc_html_e( 'Under NPR 25,000', 'glitch-tech' ); ?></option>
                <option><?php esc_html_e( 'NPR 25,000 – 50,000', 'glitch-tech' ); ?></option>
                <option><?php esc_html_e( 'NPR 50,000 – 150,000', 'glitch-tech' ); ?></option>
                <option><?php esc_html_e( 'NPR 150,000 – 500,000', 'glitch-tech' ); ?></option>
                <option><?php esc_html_e( 'NPR 500,000+', 'glitch-tech' ); ?></option>
            </select>
        </div>
    </div>

    <!-- Message -->
    <div class="gt-form-group">
        <label class="gt-form-label" for="contact-message"><?php esc_html_e( 'Your Message *', 'glitch-tech' ); ?></label>
        <textarea id="contact-message"
                  name="message"
                  class="gt-form-input"
                  required
                  placeholder="<?php esc_attr_e( 'Tell us about your project, goals, and timeline...', 'glitch-tech' ); ?>"></textarea>
    </div>

    <?php wp_nonce_field( 'gt_nonce', 'gt_form_nonce' ); ?>

    <button type="submit" class="gt-btn gt-btn-primary gt-magnetic" style="width:100%;justify-content:center">
        <?php esc_html_e( 'Send Message', 'glitch-tech' ); ?> →
    </button>

    <p style="font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:1px;text-transform:uppercase;color:var(--gt-gray-400);text-align:center;margin-top:16px">
        <?php esc_html_e( 'We respond within 24 hours. No spam, ever.', 'glitch-tech' ); ?>
    </p>

</form>
