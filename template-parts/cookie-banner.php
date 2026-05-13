<?php
/**
 * Glitch Tech — GDPR Cookie Consent Banner
 * Minimal dark bar shown until user accepts/declines.
 * State stored in localStorage key 'gt_cookies'.
 *
 * @package GlitchTech
 */
?>
<div id="gt-cookie-banner" class="gt-cookie-banner" role="dialog" aria-live="polite" aria-label="<?php esc_attr_e( 'Cookie consent', 'glitch-tech' ); ?>" aria-describedby="gt-cookie-desc" style="display:none;">
    <div class="gt-cookie-banner__inner gt-container">
        <p id="gt-cookie-desc" class="gt-cookie-banner__text">
            <?php esc_html_e( 'We use cookies to enhance your experience and analyse site traffic. By clicking Accept, you consent to our use of cookies.', 'glitch-tech' ); ?>
            <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" class="gt-cookie-banner__link">
                <?php esc_html_e( 'Privacy Policy', 'glitch-tech' ); ?>
            </a>
        </p>
        <div class="gt-cookie-banner__actions">
            <button id="gt-cookie-accept" class="gt-btn gt-btn--primary gt-btn--sm" type="button">
                <?php esc_html_e( 'Accept', 'glitch-tech' ); ?>
            </button>
            <button id="gt-cookie-decline" class="gt-btn gt-btn--ghost gt-btn--sm" type="button">
                <?php esc_html_e( 'Decline', 'glitch-tech' ); ?>
            </button>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';
    var banner = document.getElementById('gt-cookie-banner');
    if (!banner) return;

    var consent = localStorage.getItem('gt_cookies');
    if (consent === 'accepted' || consent === 'declined') return;

    // Show after slight delay so page loads first
    setTimeout(function() {
        banner.style.display = '';
        banner.classList.add('gt-cookie-banner--visible');
    }, 800);

    document.getElementById('gt-cookie-accept').addEventListener('click', function() {
        localStorage.setItem('gt_cookies', 'accepted');
        hideBanner();
    });

    document.getElementById('gt-cookie-decline').addEventListener('click', function() {
        localStorage.setItem('gt_cookies', 'declined');
        hideBanner();
    });

    function hideBanner() {
        banner.classList.remove('gt-cookie-banner--visible');
        banner.classList.add('gt-cookie-banner--hiding');
        setTimeout(function() {
            banner.style.display = 'none';
        }, 400);
    }
})();
</script>
