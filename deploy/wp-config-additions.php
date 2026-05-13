<?php
/**
 * Glitch Tech Theme — wp-config.php additions
 * Add these constants to wp-config.php on the live server.
 * DO NOT commit wp-config.php to git.
 *
 * @package GlitchTech
 */

// =========================================================
// GLITCH TECH THEME OPTIONS
// =========================================================

// Optional: Slack webhook URL for lead notifications
// Get from: https://api.slack.com/messaging/webhooks
define( 'GT_SLACK_WEBHOOK', '' );

// =========================================================
// PERFORMANCE
// =========================================================
define( 'WP_CACHE',              true  );
define( 'COMPRESS_CSS',          true  );
define( 'COMPRESS_SCRIPTS',      true  );
define( 'CONCATENATE_SCRIPTS',   false ); // Keep false — CDN scripts can't be concatenated

// =========================================================
// SECURITY
// =========================================================
define( 'DISALLOW_FILE_EDIT',    true  ); // Disable theme/plugin editor in WP admin
define( 'DISALLOW_FILE_MODS',    false ); // Allow plugin/theme installs via WP admin
define( 'WP_DEBUG',              false );
define( 'WP_DEBUG_LOG',          false );
define( 'WP_DEBUG_DISPLAY',      false );

// Force HTTPS for admin
define( 'FORCE_SSL_ADMIN',       true  );

// =========================================================
// OPTIONAL TWEAKS
// =========================================================
// Increase memory limit if needed (GoDaddy often defaults to 256M)
// define( 'WP_MEMORY_LIMIT',    '512M' );

// Disable WordPress auto-updates (manage manually)
// define( 'WP_AUTO_UPDATE_CORE', false );

// Set the number of post revisions to save (saves DB space)
define( 'WP_POST_REVISIONS', 5 );

// =========================================================
// SALT KEYS
// =========================================================
// If not already set, generate fresh ones at:
// https://api.wordpress.org/secret-key/1.1/salt/
// Then paste them here and remove this comment block.
