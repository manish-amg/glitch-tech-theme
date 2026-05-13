# Glitch Tech Theme — Deployment Guide

**Theme:** Glitch Tech | **Site:** theglitchtech.com | **Host:** GoDaddy Shared Linux

---

## Method A: WordPress Admin Upload (Recommended — Easiest)

1. **Create the zip** (run from the parent folder):
   ```bash
   cd "/Users/manisamg/Documents/New project"
   zip -r glitch-tech-theme.zip glitch-tech-theme/ -x "*.DS_Store" -x "*/.git/*" -x "*/deploy/*"
   ```

2. **Upload in WP Admin:**
   - Go to `Appearance → Themes → Add New → Upload Theme`
   - Select `glitch-tech-theme.zip` → **Install Now** → **Activate**

3. **Post-activation setup** — see checklist below.

---

## Method B: FTP Upload (cPanel / Shared Hosting)

1. **Connect via FTP:**
   - Host: `theglitchtech.com` (or GoDaddy FTP hostname from cPanel)
   - Port: `21`
   - Username / Password: from GoDaddy cPanel → FTP Accounts

2. **Upload folder:**
   - Navigate to `/public_html/wp-content/themes/`
   - Upload the entire `glitch-tech-theme/` folder

3. **Activate:** WP Admin → `Appearance → Themes` → Activate **Glitch Tech**

---

## Method C: SSH/SFTP (if SSH access is enabled)

```bash
# From your local machine:
rsync -avz --exclude='.git' --exclude='.DS_Store' --exclude='deploy/' \
  "/Users/manisamg/Documents/New project/glitch-tech-theme/" \
  user@theglitchtech.com:/home3/theglitchtech/public_html/wp-content/themes/glitch-tech-theme/
```

---

## Method D: GitHub Actions Auto-Deploy

See `deploy/github-actions-deploy.yml` — push to `main` branch triggers automatic FTP deploy.

**Setup:**
1. Go to GitHub → Settings → Secrets → New secret
2. Add: `FTP_HOST`, `FTP_USER`, `FTP_PASSWORD`
3. Push to `main` to deploy

---

## Post-Deployment Checklist

### Required (do in this order)

- [ ] **Activate theme** — Appearance → Themes → Glitch Tech → Activate
- [ ] **Flush rewrite rules** — Settings → Permalinks → Save Changes
  _(This is critical for CPT slugs `/work/`, `/case-studies/` and the sitemap to work)_
- [ ] **Set homepage** — Settings → Reading → Static page → select "Home"
- [ ] **Assign menus** — Appearance → Menus:
  - Create/assign **Primary Navigation** (pages: Home, About, Services, Work, Blog, Contact)
  - Create/assign **Footer Column 1** (Services links)
  - Create/assign **Footer Column 2** (Company links)

### Configure Theme Settings

- [ ] Settings → **Glitch Tech Settings** → fill in:
  - Phone number (e.g. `+977 9800000000`)
  - WhatsApp number (e.g. `9779800000000`) — enables floating button
  - Address Line 1 & 2
  - Google Maps Embed URL
  - All social media URLs
  - Hero headline & subtext
  - CTA button text & URLs
  - Default OG Image (upload a 1200×630px image, paste the attachment ID)
  - Google Analytics ID (e.g. `G-XXXXXXXXXX`)
  - Google Search Console verification meta

### Add wp-config.php constants

- [ ] Add constants from `deploy/wp-config-additions.php` to `wp-config.php`
  - Set `GT_SLACK_WEBHOOK` if you want Slack lead notifications

### Content Setup

- [ ] Create required pages:
  - **Home** (use Front Page template or set as static front page)
  - **About** (About Page template)
  - **Services** (Services Page template)
  - **Contact** (Contact Page template)
  - **Blog** (set as Posts Page in Settings → Reading)
  - **Privacy Policy** (standard WP page)
  - **Get Started** (Onboarding form page — use `[onboarding_form]` shortcode or template)

- [ ] Add at least **1 portfolio item** (Portfolio CPT) — required for portfolio archive to show
- [ ] Add at least **1 case study** (Case Study CPT)
- [ ] Add **team members** (Team Member CPT)
- [ ] Add **testimonials** (Testimonial CPT) — star rating, company, role

### Testing

- [ ] Test contact form → check `hello@theglitchtech.com` inbox within 5 minutes
- [ ] Test onboarding form → check **GT Admin → Onboarding Briefs**
- [ ] Verify sitemap: `https://theglitchtech.com/sitemap.xml`
- [ ] Verify SEO: view page source → check for JSON-LD `<script>` blocks
- [ ] Check GA4: visit site → real-time in GA4 dashboard
- [ ] Run **Google PageSpeed Insights** on homepage
- [ ] Test on mobile (375px, 414px, 768px)
- [ ] Test WhatsApp button (bottom right)
- [ ] Test cookie consent banner (clear localStorage, reload)

---

## Troubleshooting

**Portfolio/case study pages return 404:**
→ Settings → Permalinks → Save Changes (flushes rewrite rules)

**Contact form not sending:**
→ Install WP Mail SMTP plugin and configure with GoDaddy SMTP or SendGrid

**Sitemap 404 (`/sitemap.xml`):**
→ Make sure there's no conflicting rewrite rule. Settings → Permalinks → Save Changes.

**Theme not activating (critical error):**
→ Check PHP version (requires 8.1+) in cPanel → PHP Version Selector
→ Check for plugin conflicts — deactivate all plugins, activate theme, then re-enable plugins

**WhatsApp button not showing:**
→ Settings → Glitch Tech Settings → enter WhatsApp number (digits only, include country code)

---

## Recommended Plugins

| Plugin | Purpose |
|--------|---------|
| WP Mail SMTP | Reliable email delivery (use SendGrid or Mailgun) |
| Cloudflare | CDN + WAF + caching |
| WP Rocket or W3 Total Cache | Page caching |
| Smush or ShortPixel | Image optimization |
| Wordfence Security | Malware scanning + firewall |
| Yoast SEO | Extended SEO (optional — theme has custom SEO built-in) |
| Gravity Forms | Advanced forms (optional — theme has AJAX forms built-in) |
