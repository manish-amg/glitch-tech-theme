<?php
/**
 * Glitch Tech — Multi-Step Onboarding Form
 * 4-step project brief form with step indicator and AJAX submission.
 *
 * @package GlitchTech
 */
?>

<div class="gt-onboarding-wrap">

    <!-- Step indicator -->
    <div class="gt-step-indicator" role="list">
        <div class="gt-step active" role="listitem">
            <div class="gt-step-num">1</div>
            <div class="gt-step-label"><?php esc_html_e( 'Company', 'glitch-tech' ); ?></div>
        </div>
        <div class="gt-step" role="listitem">
            <div class="gt-step-num">2</div>
            <div class="gt-step-label"><?php esc_html_e( 'Project', 'glitch-tech' ); ?></div>
        </div>
        <div class="gt-step" role="listitem">
            <div class="gt-step-num">3</div>
            <div class="gt-step-label"><?php esc_html_e( 'Brand', 'glitch-tech' ); ?></div>
        </div>
        <div class="gt-step" role="listitem">
            <div class="gt-step-num">4</div>
            <div class="gt-step-label"><?php esc_html_e( 'Budget', 'glitch-tech' ); ?></div>
        </div>
    </div>

    <form id="gt-onboarding-form" novalidate autocomplete="on">

        <!-- ─── STEP 1: COMPANY INFO ──────────────────────── -->
        <div class="gt-step-content">
            <h3 style="font-family:'Syne',sans-serif;font-size:22px;margin-bottom:32px;color:var(--gt-white)">
                <?php esc_html_e( 'Tell us about your business', 'glitch-tech' ); ?>
            </h3>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div class="gt-form-group">
                    <label class="gt-form-label" for="ob-business-name"><?php esc_html_e( 'Business Name *', 'glitch-tech' ); ?></label>
                    <input type="text" id="ob-business-name" name="business_name" class="gt-form-input" required placeholder="<?php esc_attr_e( 'Your Business Name', 'glitch-tech' ); ?>">
                </div>
                <div class="gt-form-group">
                    <label class="gt-form-label" for="ob-email"><?php esc_html_e( 'Your Email *', 'glitch-tech' ); ?></label>
                    <input type="email" id="ob-email" name="email" class="gt-form-input" required placeholder="<?php esc_attr_e( 'hello@yourbusiness.com', 'glitch-tech' ); ?>">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div class="gt-form-group">
                    <label class="gt-form-label" for="ob-industry"><?php esc_html_e( 'Industry *', 'glitch-tech' ); ?></label>
                    <select id="ob-industry" name="industry" class="gt-form-input" required>
                        <option value=""><?php esc_html_e( 'Select your industry', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Real Estate', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Travel & Tourism', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Education', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Food & Beverage', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Retail / E-commerce', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Healthcare', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Technology', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Finance', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'NGO / Non-profit', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Other', 'glitch-tech' ); ?></option>
                    </select>
                </div>
                <div class="gt-form-group">
                    <label class="gt-form-label" for="ob-company-size"><?php esc_html_e( 'Company Size', 'glitch-tech' ); ?></label>
                    <select id="ob-company-size" name="company_size" class="gt-form-input">
                        <option value=""><?php esc_html_e( 'Select size', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Solo / Freelancer', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( '2–10 employees', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( '11–50 employees', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( '51–200 employees', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( '200+ employees', 'glitch-tech' ); ?></option>
                    </select>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div class="gt-form-group">
                    <label class="gt-form-label" for="ob-website"><?php esc_html_e( 'Current Website (if any)', 'glitch-tech' ); ?></label>
                    <input type="url" id="ob-website" name="website" class="gt-form-input" placeholder="https://yourwebsite.com">
                </div>
                <div class="gt-form-group">
                    <label class="gt-form-label" for="ob-location"><?php esc_html_e( 'Location (in Nepal)', 'glitch-tech' ); ?></label>
                    <input type="text" id="ob-location" name="location" class="gt-form-input" placeholder="<?php esc_attr_e( 'Kathmandu, Lalitpur...', 'glitch-tech' ); ?>">
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;margin-top:8px">
                <button type="button" class="gt-btn gt-btn-primary gt-magnetic" data-next-step>
                    <?php esc_html_e( 'Next: Project Details →', 'glitch-tech' ); ?>
                </button>
            </div>
        </div>

        <!-- ─── STEP 2: PROJECT INFO ──────────────────────── -->
        <div class="gt-step-content">
            <h3 style="font-family:'Syne',sans-serif;font-size:22px;margin-bottom:32px;color:var(--gt-white)">
                <?php esc_html_e( 'What do you need?', 'glitch-tech' ); ?>
            </h3>

            <div class="gt-form-group">
                <label class="gt-form-label"><?php esc_html_e( 'Services Required * (select all that apply)', 'glitch-tech' ); ?></label>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:8px">
                    <?php
                    $services_list = [
                        'Digital Marketing',
                        'Web Development',
                        'Brand Identity & Design',
                        'Social Media Marketing',
                        'Meta & Google Ads',
                        'SEO & Analytics',
                    ];
                    foreach ( $services_list as $svc ) :
                    ?>
                        <label style="display:flex;align-items:center;gap:10px;padding:12px 16px;background:var(--gt-card);border:1px solid var(--gt-border);border-radius:4px;cursor:pointer;transition:border-color 0.3s;font-size:14px">
                            <input type="checkbox" name="service_required[]" value="<?php echo esc_attr( $svc ); ?>" style="accent-color:var(--gt-cyan)">
                            <?php echo esc_html( $svc ); ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="gt-form-group">
                <label class="gt-form-label" for="ob-goals"><?php esc_html_e( 'What are your main goals? *', 'glitch-tech' ); ?></label>
                <textarea id="ob-goals" name="goals" class="gt-form-input" required placeholder="<?php esc_attr_e( 'e.g. Increase online sales by 50%, grow social media following, launch a new product...', 'glitch-tech' ); ?>"></textarea>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div class="gt-form-group">
                    <label class="gt-form-label" for="ob-target"><?php esc_html_e( 'Target Audience *', 'glitch-tech' ); ?></label>
                    <textarea id="ob-target" name="target_audience" class="gt-form-input" required style="min-height:100px" placeholder="<?php esc_attr_e( 'Who are your ideal customers? Age, location, interests...', 'glitch-tech' ); ?>"></textarea>
                </div>
                <div class="gt-form-group">
                    <label class="gt-form-label" for="ob-competitors"><?php esc_html_e( 'Top Competitors', 'glitch-tech' ); ?></label>
                    <textarea id="ob-competitors" name="competitors" class="gt-form-input" style="min-height:100px" placeholder="<?php esc_attr_e( 'List businesses you compete with...', 'glitch-tech' ); ?>"></textarea>
                </div>
            </div>

            <div class="gt-form-group">
                <label class="gt-form-label" for="ob-timeline"><?php esc_html_e( 'Project Timeline', 'glitch-tech' ); ?></label>
                <select id="ob-timeline" name="timeline" class="gt-form-input">
                    <option value=""><?php esc_html_e( 'When do you need this?', 'glitch-tech' ); ?></option>
                    <option><?php esc_html_e( 'ASAP (Rush project)', 'glitch-tech' ); ?></option>
                    <option><?php esc_html_e( 'Within 1 month', 'glitch-tech' ); ?></option>
                    <option><?php esc_html_e( '1–3 months', 'glitch-tech' ); ?></option>
                    <option><?php esc_html_e( '3–6 months', 'glitch-tech' ); ?></option>
                    <option><?php esc_html_e( 'Flexible', 'glitch-tech' ); ?></option>
                </select>
            </div>

            <div style="display:flex;justify-content:space-between;margin-top:8px">
                <button type="button" class="gt-btn gt-btn-ghost" data-prev-step><?php esc_html_e( '← Back', 'glitch-tech' ); ?></button>
                <button type="button" class="gt-btn gt-btn-primary gt-magnetic" data-next-step><?php esc_html_e( 'Next: Brand Assets →', 'glitch-tech' ); ?></button>
            </div>
        </div>

        <!-- ─── STEP 3: BRAND ASSETS ──────────────────────── -->
        <div class="gt-step-content">
            <h3 style="font-family:'Syne',sans-serif;font-size:22px;margin-bottom:32px;color:var(--gt-white)">
                <?php esc_html_e( 'Tell us about your brand', 'glitch-tech' ); ?>
            </h3>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div class="gt-form-group">
                    <label class="gt-form-label" for="ob-brand-colors"><?php esc_html_e( 'Brand Colors', 'glitch-tech' ); ?></label>
                    <input type="text" id="ob-brand-colors" name="brand_colors" class="gt-form-input" placeholder="<?php esc_attr_e( 'e.g. Red #FF3B3B, Black, White', 'glitch-tech' ); ?>">
                </div>
                <div class="gt-form-group">
                    <label class="gt-form-label" for="ob-brand-voice"><?php esc_html_e( 'Brand Voice', 'glitch-tech' ); ?></label>
                    <select id="ob-brand-voice" name="brand_voice" class="gt-form-input">
                        <option value=""><?php esc_html_e( 'Select tone', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Professional & Authoritative', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Friendly & Approachable', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Bold & Disruptive', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Playful & Creative', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Luxurious & Premium', 'glitch-tech' ); ?></option>
                    </select>
                </div>
            </div>

            <div class="gt-form-group">
                <label class="gt-form-label" for="ob-reference-sites"><?php esc_html_e( 'Reference Websites You Like', 'glitch-tech' ); ?></label>
                <textarea id="ob-reference-sites" name="reference_sites" class="gt-form-input" style="min-height:100px" placeholder="<?php esc_attr_e( 'List websites whose design or style you admire (optional)...', 'glitch-tech' ); ?>"></textarea>
            </div>

            <div class="gt-form-group">
                <label class="gt-form-label"><?php esc_html_e( 'Logo / Brand Assets', 'glitch-tech' ); ?></label>
                <div style="padding:20px;border:1px dashed var(--gt-border);border-radius:4px;text-align:center">
                    <p style="color:var(--gt-gray-400);font-size:13px;margin-bottom:8px"><?php esc_html_e( 'Please email your logo and brand files to:', 'glitch-tech' ); ?></p>
                    <a href="mailto:hello@theglitchtech.com" style="color:var(--gt-cyan);font-family:'JetBrains Mono',monospace;font-size:13px">hello@theglitchtech.com</a>
                    <p style="color:var(--gt-gray-600);font-size:11px;margin-top:8px"><?php esc_html_e( 'PNG, JPG, AI, PDF accepted', 'glitch-tech' ); ?></p>
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;margin-top:8px">
                <button type="button" class="gt-btn gt-btn-ghost" data-prev-step><?php esc_html_e( '← Back', 'glitch-tech' ); ?></button>
                <button type="button" class="gt-btn gt-btn-primary gt-magnetic" data-next-step><?php esc_html_e( 'Next: Budget →', 'glitch-tech' ); ?></button>
            </div>
        </div>

        <!-- ─── STEP 4: BUDGET & AGREEMENT ───────────────── -->
        <div class="gt-step-content">
            <h3 style="font-family:'Syne',sans-serif;font-size:22px;margin-bottom:32px;color:var(--gt-white)">
                <?php esc_html_e( 'Budget & Agreement', 'glitch-tech' ); ?>
            </h3>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div class="gt-form-group">
                    <label class="gt-form-label" for="ob-budget"><?php esc_html_e( 'Monthly Budget Range *', 'glitch-tech' ); ?></label>
                    <select id="ob-budget" name="budget" class="gt-form-input" required>
                        <option value=""><?php esc_html_e( 'Select budget', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Under NPR 25,000/month', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'NPR 25,000 – 50,000/month', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'NPR 50,000 – 150,000/month', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'NPR 150,000 – 500,000/month', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'NPR 500,000+/month', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'One-time project (discuss)', 'glitch-tech' ); ?></option>
                    </select>
                </div>
                <div class="gt-form-group">
                    <label class="gt-form-label" for="ob-how-found"><?php esc_html_e( 'How Did You Find Us?', 'glitch-tech' ); ?></label>
                    <select id="ob-how-found" name="how_found" class="gt-form-input">
                        <option value=""><?php esc_html_e( 'Select source', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Google Search', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Facebook / Instagram', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'LinkedIn', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Word of Mouth / Referral', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'TikTok', 'glitch-tech' ); ?></option>
                        <option><?php esc_html_e( 'Other', 'glitch-tech' ); ?></option>
                    </select>
                </div>
            </div>

            <!-- Agreement -->
            <div class="gt-form-group">
                <div style="padding:24px;background:var(--gt-card);border:1px solid var(--gt-border);border-radius:4px;margin-bottom:20px">
                    <p style="font-size:13px;color:var(--gt-gray-400);line-height:1.7;margin-bottom:12px">
                        <?php esc_html_e( 'By submitting this brief, you agree to Glitch Tech\'s service terms. Your information will be kept confidential and used solely to prepare your proposal. We will contact you within 48 hours.', 'glitch-tech' ); ?>
                    </p>
                    <label style="display:flex;align-items:flex-start;gap:12px;cursor:pointer">
                        <input type="checkbox" name="agreed" value="1" id="ob-agree" required style="accent-color:var(--gt-cyan);margin-top:2px;flex-shrink:0">
                        <span style="font-size:14px;color:var(--gt-white)">
                            <?php esc_html_e( 'I agree to Glitch Tech\'s Terms and Service Agreement *', 'glitch-tech' ); ?>
                        </span>
                    </label>
                </div>
            </div>

            <?php wp_nonce_field( 'gt_nonce', 'gt_onboarding_nonce' ); ?>

            <div style="display:flex;justify-content:space-between;align-items:center">
                <button type="button" class="gt-btn gt-btn-ghost" data-prev-step><?php esc_html_e( '← Back', 'glitch-tech' ); ?></button>
                <button type="submit" class="gt-btn gt-btn-primary gt-magnetic" style="min-width:200px;justify-content:center">
                    <?php esc_html_e( 'Submit Brief →', 'glitch-tech' ); ?>
                </button>
            </div>
        </div>

    </form>
</div>
