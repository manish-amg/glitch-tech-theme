#!/usr/bin/env bash
# =============================================================
#  Glitch Tech — Local Deploy Helper
#  Usage:
#    bash deploy/deploy.sh              → push current branch
#    bash deploy/deploy.sh "fix: nav"   → commit + push with message
#    bash deploy/deploy.sh --check      → dry-run, show what would deploy
# =============================================================
set -euo pipefail

THEME_DIR="$(cd "$(dirname "$0")/.." && pwd)"
cd "$THEME_DIR"

BRANCH=$(git rev-parse --abbrev-ref HEAD)
MSG="${1:-}"

echo ""
echo "┌─────────────────────────────────────────┐"
echo "│  Glitch Tech — Deploy to theglitchtech.com  │"
echo "└─────────────────────────────────────────┘"
echo "  Branch : $BRANCH"
echo "  Dir    : $THEME_DIR"
echo ""

# ── Dry-run mode ──────────────────────────────────────────────
if [ "${1:-}" = "--check" ]; then
  echo "Changed files since last commit:"
  git status --short
  echo ""
  echo "➡  Run without --check to commit + push."
  exit 0
fi

# ── Check for uncommitted changes ─────────────────────────────
if [ -n "$(git status --porcelain)" ]; then
  if [ -n "$MSG" ] && [ "$MSG" != "--check" ]; then
    echo "📦 Staging all changes..."
    git add -A
    git commit -m "$MSG"
    echo "✅ Committed: $MSG"
  else
    echo "⚠️  Uncommitted changes detected."
    git status --short
    echo ""
    echo "Run:  bash deploy/deploy.sh \"your commit message\""
    exit 1
  fi
fi

# ── Push to remote ─────────────────────────────────────────────
echo "🚀 Pushing $BRANCH → origin..."
git push origin "$BRANCH"

echo ""
echo "✅ Pushed. GitHub Actions will FTP-deploy to GoDaddy automatically."
echo "   Track progress: https://github.com/$(git remote get-url origin | sed 's/.*github.com[:/]//' | sed 's/\.git//')/actions"
echo ""
