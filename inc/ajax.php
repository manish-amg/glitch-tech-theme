<?php
/**
 * Glitch Tech — AJAX Form Handlers
 * Contact form + Onboarding multi-step form submissions.
 * Validates, sanitizes, stores in DB, sends email notifications.
 *
 * @package GlitchTech
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// =========================================================
// CONTACT FORM SUBMISSION
// =========================================================
add_action( 'wp_ajax_gt_submit_contact',        'gt_handle_contact' );
add_action( 'wp_ajax_nopriv_gt_submit_contact', 'gt_handle_contact' );

function gt_handle_contact() {
    // Nonce verification
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'gt_nonce' ) ) {
        wp_send_json_error( [ 'message' => __( 'Security check failed.', 'glitch-tech' ) ] );
    }

    // Sanitize inputs
    $name    = isset( $_POST['name'] )    ? sanitize_text_field( wp_unslash( $_POST['name'] ) )    : '';
    $email   = isset( $_POST['email'] )   ? sanitize_email( wp_unslash( $_POST['email'] ) )        : '';
    $phone   = isset( $_POST['phone'] )   ? sanitize_text_field( wp_unslash( $_POST['phone'] ) )   : '';
    $company = isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '';
    $service = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';
    $message = isset( $_POST['message'] ) ? wp_kses_post( wp_unslash( $_POST['message'] ) )        : '';
    $budget  = isset( $_POST['budget'] )  ? sanitize_text_field( wp_unslash( $_POST['budget'] ) )  : '';
    $ip      = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) );

    // Validation
    if ( empty( $name ) || ! is_email( $email ) || empty( $message ) ) {
        wp_send_json_error( [ 'message' => __( 'Please fill in all required fields.', 'glitch-tech' ) ] );
    }

    // Store in DB
    global $wpdb;
    $result = $wpdb->insert(
        $wpdb->prefix . 'gt_leads',
        [
            'name'    => $name,
            'email'   => $email,
            'phone'   => $phone,
            'company' => $company,
            'service' => $service,
            'message' => $message,
            'budget'  => $budget,
            'ip'      => $ip,
        ],
        [ '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' ]
    );

    if ( false === $result ) {
        wp_send_json_error( [ 'message' => __( 'Database error. Please try again.', 'glitch-tech' ) ] );
    }

    // Send notification email to agency
    $to      = 'hello@theglitchtech.com';
    $subject = 'New Lead: ' . $name . ' — ' . $service;
    $headers = [ 'Content-Type: text/html; charset=UTF-8', 'From: Glitch Tech Website <noreply@theglitchtech.com>' ];
    $body    = gt_contact_email_template( $name, $email, $phone, $company, $service, $message, $budget );
    wp_mail( $to, $subject, $body, $headers );

    // Send confirmation to client
    $client_subject = 'We got your message — Glitch Tech';
    $client_body    = '<div style="font-family:sans-serif;max-width:600px;margin:auto;background:#0A0A0A;color:#fff;padding:40px;border-radius:8px">';
    $client_body   .= '<h2 style="color:#FF3B3B;font-size:24px">Thanks, ' . esc_html( $name ) . '!</h2>';
    $client_body   .= '<p style="color:#888;line-height:1.7">We\'ve received your message and will get back to you within <strong style="color:#fff">24 hours</strong>.</p>';
    $client_body   .= '<p style="color:#888">In the meantime, check out our work at <a href="https://theglitchtech.com/work/" style="color:#00E5CC">theglitchtech.com/work</a></p>';
    $client_body   .= '<p style="color:#555;font-size:13px;margin-top:40px">— The Glitch Tech Team | hello@theglitchtech.com</p>';
    $client_body   .= '</div>';
    wp_mail( $email, $client_subject, $client_body, $headers );

    wp_send_json_success( [ 'message' => __( 'Message sent successfully!', 'glitch-tech' ) ] );
}

function gt_contact_email_template( $name, $email, $phone, $company, $service, $message, $budget ) {
    ob_start();
    ?>
    <div style="font-family:sans-serif;max-width:600px;margin:auto;background:#0A0A0A;color:#fff;padding:40px;border-radius:8px">
        <div style="border-bottom:2px solid #FF3B3B;padding-bottom:20px;margin-bottom:30px">
            <h2 style="color:#FF3B3B;margin:0;font-size:22px">New Lead from theglitchtech.com</h2>
        </div>
        <table style="width:100%;border-collapse:collapse">
            <?php
            $rows = compact( 'name', 'email', 'phone', 'company', 'service', 'budget' );
            foreach ( $rows as $label => $value ) :
                if ( empty( $value ) ) continue;
                ?>
                <tr>
                    <td style="padding:10px 0;color:#888;font-size:13px;width:120px;text-transform:uppercase;letter-spacing:1px"><?php echo esc_html( ucfirst( $label ) ); ?></td>
                    <td style="padding:10px 0;color:#fff;font-size:15px"><?php echo esc_html( $value ); ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td style="padding:10px 0;color:#888;font-size:13px;text-transform:uppercase;letter-spacing:1px;vertical-align:top">Message</td>
                <td style="padding:10px 0;color:#fff;font-size:15px;line-height:1.7"><?php echo nl2br( esc_html( $message ) ); ?></td>
            </tr>
        </table>
        <p style="color:#555;font-size:12px;margin-top:40px;border-top:1px solid #1E1E1E;padding-top:20px">
            Glitch Tech Lead Management System | <?php echo esc_html( date( 'Y-m-d H:i:s' ) ); ?>
        </p>
    </div>
    <?php
    return ob_get_clean();
}

// =========================================================
// ONBOARDING FORM SUBMISSION
// =========================================================
add_action( 'wp_ajax_gt_submit_onboarding',        'gt_handle_onboarding' );
add_action( 'wp_ajax_nopriv_gt_submit_onboarding', 'gt_handle_onboarding' );

function gt_handle_onboarding() {
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'gt_nonce' ) ) {
        wp_send_json_error( [ 'message' => __( 'Security check failed.', 'glitch-tech' ) ] );
    }

    // Sanitize all fields
    $business_name    = isset( $_POST['business_name'] )    ? sanitize_text_field( wp_unslash( $_POST['business_name'] ) )    : '';
    $industry         = isset( $_POST['industry'] )         ? sanitize_text_field( wp_unslash( $_POST['industry'] ) )         : '';
    $website          = isset( $_POST['website'] )          ? esc_url_raw( wp_unslash( $_POST['website'] ) )                  : '';
    $location         = isset( $_POST['location'] )         ? sanitize_text_field( wp_unslash( $_POST['location'] ) )         : '';
    $company_size     = isset( $_POST['company_size'] )     ? sanitize_text_field( wp_unslash( $_POST['company_size'] ) )     : '';
    $service_required = isset( $_POST['service_required'] ) ? sanitize_text_field( wp_unslash( implode( ', ', (array) $_POST['service_required'] ) ) ) : '';
    $goals            = isset( $_POST['goals'] )            ? wp_kses_post( wp_unslash( $_POST['goals'] ) )                   : '';
    $target_audience  = isset( $_POST['target_audience'] )  ? wp_kses_post( wp_unslash( $_POST['target_audience'] ) )         : '';
    $competitors      = isset( $_POST['competitors'] )      ? sanitize_text_field( wp_unslash( $_POST['competitors'] ) )      : '';
    $timeline         = isset( $_POST['timeline'] )         ? sanitize_text_field( wp_unslash( $_POST['timeline'] ) )         : '';
    $brand_colors     = isset( $_POST['brand_colors'] )     ? sanitize_text_field( wp_unslash( $_POST['brand_colors'] ) )     : '';
    $brand_voice      = isset( $_POST['brand_voice'] )      ? sanitize_text_field( wp_unslash( $_POST['brand_voice'] ) )      : '';
    $reference_sites  = isset( $_POST['reference_sites'] )  ? sanitize_text_field( wp_unslash( $_POST['reference_sites'] ) )  : '';
    $budget           = isset( $_POST['budget'] )           ? sanitize_text_field( wp_unslash( $_POST['budget'] ) )           : '';
    $how_found        = isset( $_POST['how_found'] )        ? sanitize_text_field( wp_unslash( $_POST['how_found'] ) )        : '';
    $agreed           = isset( $_POST['agreed'] )           ? 1                                                                : 0;
    $email            = isset( $_POST['email'] )            ? sanitize_email( wp_unslash( $_POST['email'] ) )                 : '';

    // Required fields validation
    if ( empty( $business_name ) || ! is_email( $email ) || empty( $service_required ) ) {
        wp_send_json_error( [ 'message' => __( 'Please complete all required fields.', 'glitch-tech' ) ] );
    }

    if ( ! $agreed ) {
        wp_send_json_error( [ 'message' => __( 'Please agree to the terms.', 'glitch-tech' ) ] );
    }

    // Store in DB
    global $wpdb;
    $wpdb->insert(
        $wpdb->prefix . 'gt_onboarding',
        [
            'business_name'    => $business_name,
            'industry'         => $industry,
            'website'          => $website,
            'location'         => $location,
            'company_size'     => $company_size,
            'service_required' => $service_required,
            'goals'            => $goals,
            'target_audience'  => $target_audience,
            'competitors'      => $competitors,
            'timeline'         => $timeline,
            'brand_colors'     => $brand_colors,
            'brand_voice'      => $brand_voice,
            'reference_sites'  => $reference_sites,
            'budget'           => $budget,
            'how_found'        => $how_found,
            'agreed'           => $agreed,
        ],
        [ '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d' ]
    );

    $headers = [ 'Content-Type: text/html; charset=UTF-8', 'From: Glitch Tech <noreply@theglitchtech.com>' ];

    // Agency notification
    wp_mail(
        'hello@theglitchtech.com',
        'New Onboarding Brief: ' . $business_name,
        '<div style="font-family:sans-serif;background:#0A0A0A;color:#fff;padding:40px;border-radius:8px"><h2 style="color:#00E5CC">New Project Brief Received</h2><p><strong>Business:</strong> ' . esc_html( $business_name ) . '</p><p><strong>Industry:</strong> ' . esc_html( $industry ) . '</p><p><strong>Services:</strong> ' . esc_html( $service_required ) . '</p><p><strong>Budget:</strong> ' . esc_html( $budget ) . '</p><p><strong>Timeline:</strong> ' . esc_html( $timeline ) . '</p><p><strong>Goals:</strong> ' . nl2br( esc_html( $goals ) ) . '</p></div>',
        $headers
    );

    // Client confirmation
    if ( ! empty( $email ) ) {
        wp_mail(
            $email,
            'Your Project Brief — Glitch Tech',
            '<div style="font-family:sans-serif;max-width:600px;margin:auto;background:#0A0A0A;color:#fff;padding:40px;border-radius:8px"><h2 style="color:#FF3B3B">Welcome to Glitch Tech!</h2><p style="color:#888;line-height:1.7">We\'ve received your project brief for <strong style="color:#fff">' . esc_html( $business_name ) . '</strong>. Our team will review your requirements and reach out within <strong style="color:#00E5CC">48 hours</strong> with a customized proposal.</p><p style="color:#555;font-size:12px;margin-top:40px">Glitch Tech Pvt. Ltd. | hello@theglitchtech.com | Lalitpur, Kathmandu, Nepal</p></div>',
            $headers
        );
    }

    wp_send_json_success( [ 'message' => __( 'Brief submitted successfully!', 'glitch-tech' ) ] );
}
