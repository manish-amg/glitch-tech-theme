<?php
/**
 * Glitch Tech — Lead Notification System
 * HTML email notifications for new leads + client confirmation + Slack webhook.
 *
 * @package GlitchTech
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Send HTML email to hello@theglitchtech.com on new lead.
 *
 * @param array $data Lead data array.
 */
function gt_notify_new_lead( $data ) {
    $to      = 'hello@theglitchtech.com';
    $name    = isset( $data['name'] )    ? sanitize_text_field( $data['name'] )    : 'Unknown';
    $service = isset( $data['service'] ) ? sanitize_text_field( $data['service'] ) : 'General';
    $subject = sprintf( 'New Lead: %s — %s', $name, $service );

    $rows = '';
    $labels = [
        'name'    => 'Name',
        'email'   => 'Email',
        'phone'   => 'Phone',
        'company' => 'Company',
        'service' => 'Service',
        'budget'  => 'Budget',
        'message' => 'Message',
    ];
    foreach ( $labels as $key => $label ) {
        $val = isset( $data[ $key ] ) ? esc_html( $data[ $key ] ) : '—';
        $rows .= "<tr><td style='padding:8px 12px;background:#1a1a1a;color:#888;font-family:monospace;font-size:12px;text-transform:uppercase;width:120px;'>{$label}</td><td style='padding:8px 12px;background:#111;color:#f0f0f0;font-family:sans-serif;font-size:14px;'>{$val}</td></tr>";
    }

    $body = "<!DOCTYPE html><html><body style='background:#0A0A0A;margin:0;padding:32px;font-family:sans-serif;'>
<div style='max-width:600px;margin:0 auto;background:#111;border:1px solid #222;border-radius:8px;overflow:hidden;'>
  <div style='background:#FF3B3B;padding:24px 32px;'>
    <h1 style='margin:0;color:#fff;font-size:20px;font-weight:700;letter-spacing:1px;'>🔔 NEW LEAD — GLITCH TECH</h1>
  </div>
  <div style='padding:32px;'>
    <p style='color:#888;font-size:14px;margin:0 0 24px;'>A new lead has been submitted via the contact form on theglitchtech.com</p>
    <table style='width:100%;border-collapse:collapse;border-radius:6px;overflow:hidden;'>{$rows}</table>
    <div style='margin-top:32px;padding:16px;background:#0A0A0A;border-left:3px solid #FF3B3B;border-radius:0 4px 4px 0;'>
      <p style='margin:0;color:#888;font-size:12px;font-family:monospace;'>Received: " . gmdate( 'Y-m-d H:i:s T' ) . "</p>
    </div>
  </div>
  <div style='padding:16px 32px;background:#0A0A0A;border-top:1px solid #1a1a1a;'>
    <p style='margin:0;color:#444;font-size:11px;text-align:center;'>Glitch Tech Pvt. Ltd. · Lalitpur-10, Kathmandu Valley, Nepal</p>
  </div>
</div>
</body></html>";

    wp_mail( $to, $subject, $body, [ 'Content-Type: text/html; charset=UTF-8' ] );
}

/**
 * Send confirmation email to the lead.
 *
 * @param array $data Lead data array.
 */
function gt_notify_lead_client( $data ) {
    $email = isset( $data['email'] ) ? sanitize_email( $data['email'] ) : '';
    if ( ! $email ) return;

    $name  = isset( $data['name'] ) ? sanitize_text_field( $data['name'] ) : 'there';
    $first = explode( ' ', $name )[0];

    $subject = sprintf( "Thanks for reaching out, %s! — Glitch Tech", $first );

    $body = "<!DOCTYPE html><html><body style='background:#0A0A0A;margin:0;padding:32px;font-family:sans-serif;'>
<div style='max-width:600px;margin:0 auto;background:#111;border:1px solid #222;border-radius:8px;overflow:hidden;'>
  <div style='background:#0A0A0A;padding:32px;text-align:center;border-bottom:1px solid #1a1a1a;'>
    <h1 style='margin:0;color:#FF3B3B;font-size:28px;font-weight:800;letter-spacing:-1px;'>GLITCH TECH</h1>
    <p style='margin:4px 0 0;color:#888;font-size:12px;font-family:monospace;letter-spacing:2px;'>WE BREAK THE BORING</p>
  </div>
  <div style='padding:40px 32px;'>
    <h2 style='color:#fff;font-size:22px;margin:0 0 16px;'>Hey " . esc_html( $first ) . ", we got your message! 👋</h2>
    <p style='color:#aaa;font-size:15px;line-height:1.7;margin:0 0 20px;'>Thanks for reaching out to Glitch Tech. We've received your enquiry and our team will review it and get back to you within <strong style='color:#fff;'>24 hours</strong>.</p>
    <p style='color:#aaa;font-size:15px;line-height:1.7;margin:0 0 32px;'>In the meantime, feel free to check out our recent work or follow us on social media to see what we've been up to.</p>

    <div style='background:#0A0A0A;border:1px solid #1a1a1a;border-radius:8px;padding:24px;margin-bottom:32px;'>
      <h3 style='color:#00E5CC;font-size:13px;font-family:monospace;letter-spacing:2px;text-transform:uppercase;margin:0 0 16px;'>What happens next?</h3>
      <div style='display:flex;flex-direction:column;gap:12px;'>
        <div style='display:flex;gap:12px;align-items:flex-start;'>
          <span style='background:#FF3B3B;color:#fff;border-radius:50%;width:24px;height:24px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0;line-height:24px;text-align:center;'>1</span>
          <p style='color:#aaa;font-size:14px;margin:0;'>Our team reviews your requirements</p>
        </div>
        <div style='display:flex;gap:12px;align-items:flex-start;'>
          <span style='background:#FF3B3B;color:#fff;border-radius:50%;width:24px;height:24px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0;line-height:24px;text-align:center;'>2</span>
          <p style='color:#aaa;font-size:14px;margin:0;'>We schedule a discovery call to understand your goals</p>
        </div>
        <div style='display:flex;gap:12px;align-items:flex-start;'>
          <span style='background:#FF3B3B;color:#fff;border-radius:50%;width:24px;height:24px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0;line-height:24px;text-align:center;'>3</span>
          <p style='color:#aaa;font-size:14px;margin:0;'>We send you a tailored proposal within 48 hours</p>
        </div>
      </div>
    </div>

    <p style='color:#888;font-size:13px;margin:0;'>Questions? Reply to this email or call us at <a href='tel:+977' style='color:#00E5CC;'>" . esc_html( gt_option( 'gt_phone', '+977 9800000000' ) ) . "</a></p>
  </div>
  <div style='padding:24px 32px;background:#0A0A0A;border-top:1px solid #1a1a1a;text-align:center;'>
    <p style='margin:0 0 8px;color:#444;font-size:11px;'>Glitch Tech Pvt. Ltd. · Lalitpur-10, Kathmandu Valley, Nepal</p>
    <p style='margin:0;'><a href='https://theglitchtech.com' style='color:#FF3B3B;font-size:11px;text-decoration:none;'>theglitchtech.com</a></p>
  </div>
</div>
</body></html>";

    wp_mail( $email, $subject, $body, [ 'Content-Type: text/html; charset=UTF-8', 'From: Glitch Tech <hello@theglitchtech.com>' ] );
}

/**
 * Send Slack webhook notification (if GT_SLACK_WEBHOOK defined).
 *
 * @param array $data Lead data.
 */
function gt_slack_notify( $data ) {
    if ( ! defined( 'GT_SLACK_WEBHOOK' ) || ! GT_SLACK_WEBHOOK ) return;

    $name    = isset( $data['name'] )    ? sanitize_text_field( $data['name'] )    : 'Unknown';
    $email   = isset( $data['email'] )   ? sanitize_email( $data['email'] )        : '—';
    $service = isset( $data['service'] ) ? sanitize_text_field( $data['service'] ) : '—';
    $budget  = isset( $data['budget'] )  ? sanitize_text_field( $data['budget'] )  : '—';

    $payload = wp_json_encode( [
        'text'        => "🔔 *New Lead from theglitchtech.com!*",
        'attachments' => [
            [
                'color'  => '#FF3B3B',
                'fields' => [
                    [ 'title' => 'Name',    'value' => $name,    'short' => true ],
                    [ 'title' => 'Email',   'value' => $email,   'short' => true ],
                    [ 'title' => 'Service', 'value' => $service, 'short' => true ],
                    [ 'title' => 'Budget',  'value' => $budget,  'short' => true ],
                ],
                'footer' => 'Glitch Tech CRM',
                'ts'     => time(),
            ],
        ],
    ] );

    wp_remote_post( GT_SLACK_WEBHOOK, [
        'headers'  => [ 'Content-Type' => 'application/json' ],
        'body'     => $payload,
        'timeout'  => 5,
        'blocking' => false,
    ] );
}
