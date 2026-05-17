#!/usr/bin/env bash
# =============================================================
#  Glitch Tech — Content Migration Script
#  Run this on your server (GoDaddy SSH) or locally via WP-CLI
#
#  Usage:
#    EXPORT from old site:  bash migrate-content.sh export
#    IMPORT to new site:    bash migrate-content.sh import
# =============================================================

set -euo pipefail

# ── Config — edit these before running ────────────────────────
WP_PATH="/home/theglitchtech/public_html"   # Path to WordPress root on server
BACKUP_DIR="/home/theglitchtech/backups/migration-$(date +%Y%m%d-%H%M%S)"
EXPORT_FILE="$BACKUP_DIR/glitch-tech-content.xml"
DB_BACKUP="$BACKUP_DIR/database.sql"
OLD_URL="https://theglitchtech.com"          # Current live URL
NEW_URL="https://theglitchtech.com"          # New URL (same if deploying in-place)
# ──────────────────────────────────────────────────────────────

mkdir -p "$BACKUP_DIR"

case "${1:-help}" in

# =============================================================
# EXPORT — run on the OLD site before switching theme
# =============================================================
export)
  echo "📦 Starting content export from $OLD_URL..."

  # 1. Full database backup
  echo "  → Backing up database..."
  cd "$WP_PATH"
  wp db export "$DB_BACKUP" --allow-root
  echo "  ✅ Database saved: $DB_BACKUP"

  # 2. Export all WordPress content (posts, pages, CPTs, media, menus, options)
  echo "  → Exporting all content..."
  wp export \
    --post_type=all \
    --post_status=publish,draft,private \
    --filename_format="{site}-content.xml" \
    --dir="$BACKUP_DIR" \
    --allow-root
  echo "  ✅ Content exported: $BACKUP_DIR/*.xml"

  # 3. Export theme options (Glitch Tech Settings)
  echo "  → Exporting theme options..."
  wp option get gt_phone       --allow-root > "$BACKUP_DIR/options.txt" 2>/dev/null || true
  wp option get gt_whatsapp    --allow-root >> "$BACKUP_DIR/options.txt" 2>/dev/null || true
  wp option get gt_address_1   --allow-root >> "$BACKUP_DIR/options.txt" 2>/dev/null || true
  wp option get gt_address_2   --allow-root >> "$BACKUP_DIR/options.txt" 2>/dev/null || true
  wp option get gt_maps_url    --allow-root >> "$BACKUP_DIR/options.txt" 2>/dev/null || true
  wp option get gt_social_fb   --allow-root >> "$BACKUP_DIR/options.txt" 2>/dev/null || true
  wp option get gt_social_ig   --allow-root >> "$BACKUP_DIR/options.txt" 2>/dev/null || true
  wp option get gt_social_li   --allow-root >> "$BACKUP_DIR/options.txt" 2>/dev/null || true
  wp option get gt_social_tt   --allow-root >> "$BACKUP_DIR/options.txt" 2>/dev/null || true
  wp option get gt_ga_id       --allow-root >> "$BACKUP_DIR/options.txt" 2>/dev/null || true
  echo "  ✅ Options saved: $BACKUP_DIR/options.txt"

  # 4. Export menu structure
  echo "  → Exporting menus..."
  wp menu list --fields=slug,name,locations --format=json --allow-root > "$BACKUP_DIR/menus.json" 2>/dev/null || true
  echo "  ✅ Menus saved: $BACKUP_DIR/menus.json"

  # 5. Copy uploads folder
  echo "  → Backing up uploads (this may take a while)..."
  cp -r "$WP_PATH/wp-content/uploads" "$BACKUP_DIR/uploads" 2>/dev/null || \
    echo "  ⚠️  Could not copy uploads — do it manually via FTP"

  echo ""
  echo "✅ EXPORT COMPLETE"
  echo "   Backup location: $BACKUP_DIR"
  echo "   Files:"
  ls -lh "$BACKUP_DIR/"
  ;;

# =============================================================
# IMPORT — run AFTER activating the new Glitch Tech theme
# =============================================================
import)
  IMPORT_DIR="${2:-$BACKUP_DIR}"   # Pass backup dir as second arg

  if [ ! -d "$IMPORT_DIR" ]; then
    echo "❌ Import directory not found: $IMPORT_DIR"
    echo "   Usage: bash migrate-content.sh import /path/to/backup-dir"
    exit 1
  fi

  echo "📥 Starting content import into $NEW_URL..."
  cd "$WP_PATH"

  # 1. Activate the new theme
  echo "  → Activating Glitch Tech theme..."
  wp theme activate glitch-tech-theme --allow-root
  echo "  ✅ Theme activated"

  # 2. Flush rewrite rules (required for CPT slugs)
  echo "  → Flushing permalinks..."
  wp rewrite flush --allow-root
  echo "  ✅ Permalinks flushed"

  # 3. Import WordPress content
  XML_FILE=$(ls "$IMPORT_DIR"/*.xml 2>/dev/null | head -1)
  if [ -f "$XML_FILE" ]; then
    echo "  → Importing content from $XML_FILE..."
    wp import "$XML_FILE" --authors=create --allow-root
    echo "  ✅ Content imported"
  else
    echo "  ⚠️  No XML file found in $IMPORT_DIR — skipping content import"
  fi

  # 4. Run URL search-replace if domain changed
  if [ "$OLD_URL" != "$NEW_URL" ]; then
    echo "  → Running URL search-replace ($OLD_URL → $NEW_URL)..."
    wp search-replace "$OLD_URL" "$NEW_URL" --all-tables --allow-root
    echo "  ✅ URLs updated"
  fi

  # 5. Restore uploads
  if [ -d "$IMPORT_DIR/uploads" ]; then
    echo "  → Restoring uploads..."
    cp -rn "$IMPORT_DIR/uploads/." "$WP_PATH/wp-content/uploads/"
    echo "  ✅ Uploads restored"
  fi

  # 6. Re-import theme options
  echo "  → Re-importing theme options (if options.txt exists)..."
  if [ -f "$IMPORT_DIR/options.txt" ]; then
    echo "  ℹ️  Options file found — re-enter these in WP Admin → Settings → Glitch Tech Settings:"
    cat "$IMPORT_DIR/options.txt"
  fi

  # 7. Set static homepage
  echo "  → Setting homepage..."
  HOME_ID=$(wp post list --post_type=page --name="home" --field=ID --allow-root 2>/dev/null | head -1)
  BLOG_ID=$(wp post list --post_type=page --name="blog" --field=ID --allow-root 2>/dev/null | head -1)
  if [ -n "$HOME_ID" ]; then
    wp option update show_on_front page --allow-root
    wp option update page_on_front "$HOME_ID" --allow-root
    echo "  ✅ Homepage set (ID: $HOME_ID)"
  fi
  if [ -n "$BLOG_ID" ]; then
    wp option update page_for_posts "$BLOG_ID" --allow-root
    echo "  ✅ Blog page set (ID: $BLOG_ID)"
  fi

  # 8. Assign primary menu
  echo "  → Assigning menus..."
  PRIMARY_MENU=$(wp menu list --field=slug --allow-root 2>/dev/null | head -1)
  if [ -n "$PRIMARY_MENU" ]; then
    wp menu location assign "$PRIMARY_MENU" primary --allow-root 2>/dev/null || true
    echo "  ✅ Menu '$PRIMARY_MENU' assigned to Primary location"
  fi

  # 9. Flush cache
  echo "  → Flushing cache..."
  wp cache flush --allow-root 2>/dev/null || true

  # 10. Create required DB tables for the theme
  echo "  → Creating theme database tables (leads, onboarding)..."
  wp eval 'gt_create_tables();' --allow-root 2>/dev/null || \
    echo "  ℹ️  Tables may already exist or function not yet loaded"

  echo ""
  echo "✅ IMPORT COMPLETE — $NEW_URL is live with the new Glitch Tech theme"
  echo ""
  echo "   Post-import checklist:"
  echo "   ☐ WP Admin → Settings → Glitch Tech Settings — fill phone, WhatsApp, social links"
  echo "   ☐ WP Admin → Appearance → Menus — verify Primary menu is assigned"
  echo "   ☐ Test contact form → hello@theglitchtech.com"
  echo "   ☐ Verify: $NEW_URL/sitemap.xml"
  echo "   ☐ Run Google PageSpeed Insights"
  ;;

# =============================================================
# QUICK DEPLOY — theme files only, no content migration
# =============================================================
quick-deploy)
  echo "⚡ Quick deploy — theme activation + permalink flush only..."
  cd "$WP_PATH"
  wp theme activate glitch-tech-theme --allow-root
  wp rewrite flush --allow-root
  wp cache flush --allow-root 2>/dev/null || true
  echo "✅ Done — $NEW_URL is live"
  ;;

# =============================================================
# ROLLBACK — restore old database if something goes wrong
# =============================================================
rollback)
  ROLLBACK_DB="${2:-}"
  if [ -z "$ROLLBACK_DB" ] || [ ! -f "$ROLLBACK_DB" ]; then
    echo "❌ Usage: bash migrate-content.sh rollback /path/to/database.sql"
    exit 1
  fi
  echo "⏪ Rolling back database from $ROLLBACK_DB..."
  cd "$WP_PATH"
  wp db import "$ROLLBACK_DB" --allow-root
  wp cache flush --allow-root 2>/dev/null || true
  echo "✅ Rollback complete — verify the site is working"
  ;;

*)
  echo "Glitch Tech — Content Migration Script"
  echo ""
  echo "Usage:"
  echo "  bash migrate-content.sh export                  — backup current site"
  echo "  bash migrate-content.sh import /path/to/backup  — import to new theme"
  echo "  bash migrate-content.sh quick-deploy            — activate theme only"
  echo "  bash migrate-content.sh rollback /path/to/db.sql — restore old database"
  ;;

esac
