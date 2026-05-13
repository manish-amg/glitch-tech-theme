# Glitch Tech — WordPress Theme

> Custom WordPress theme for **Glitch Tech Pvt. Ltd.** — Kathmandu's boldest creative digital agency.
> Site: [theglitchtech.com](https://theglitchtech.com) | Location: Lalitpur-10, Kathmandu Valley, Nepal

---

## Overview

A fully custom WordPress theme built for a creative digital marketing agency. Features include:
- Glitch animation effects (GSAP + custom CSS)
- Lenis smooth scrolling
- AJAX contact + multi-step onboarding forms with DB storage
- Custom admin dashboard for lead management
- Custom Post Types: Portfolio, Case Studies, Team, Testimonials
- Custom SEO system with JSON-LD schema, OG tags, and XML sitemap
- HTML email notifications + Slack webhook integration
- WCAG 2.1 AA accessibility compliance
- GDPR cookie consent banner
- WhatsApp floating button
- Portfolio lightbox with keyboard/touch navigation
- Video testimonial modal
- Search with tabbed results (Blog / Portfolio / Case Studies)
- Gutenberg editor styles

---

## Requirements

| Requirement | Minimum |
|------------|---------|
| WordPress | 6.4+ |
| PHP | 8.1+ |
| MySQL | 5.7+ |
| Browser | Chrome 90+, Firefox 88+, Safari 14+, Edge 90+ |

---

## Installation

See [`deploy/DEPLOYMENT.md`](deploy/DEPLOYMENT.md) for full instructions. Quick start:

1. Zip the theme folder: `zip -r glitch-tech-theme.zip glitch-tech-theme/`
2. WP Admin → Appearance → Themes → Add New → Upload Theme
3. Activate the theme
4. Go to Settings → Permalinks → Save Changes
5. Configure Settings → Glitch Tech Settings

---

## Configuration

All settings are at **Settings → Glitch Tech Settings**.

### Contact Information
| Setting | Key | Description |
|---------|-----|-------------|
| Phone | `gt_phone` | Shown in footer and client emails |
| WhatsApp Number | `gt_whatsapp` | Digits only with country code (e.g. `9779812345678`) — enables floating button |
| Address Line 1 | `gt_address_1` | Primary address line |
| Address Line 2 | `gt_address_2` | Secondary address (optional) |
| Google Maps URL | `gt_maps_url` | Embed URL for contact page map |

### Social Links
`gt_social_facebook`, `gt_social_instagram`, `gt_social_linkedin`, `gt_social_tiktok`, `gt_social_youtube`

### Homepage Hero
| Setting | Key | Description |
|---------|-----|-------------|
| Headline | `gt_hero_headline` | H1 text on front page |
| Subtext | `gt_hero_subtext` | Paragraph below headline |
| CTA 1 Text | `gt_hero_cta1_text` | Primary button label |
| CTA 1 URL | `gt_hero_cta1_url` | Primary button link |
| CTA 2 Text | `gt_hero_cta2_text` | Ghost button label |
| CTA 2 URL | `gt_hero_cta2_url` | Ghost button link |

### SEO Defaults
| Setting | Key | Description |
|---------|-----|-------------|
| Default OG Image | `gt_og_image_id` | Attachment ID for fallback social image |
| Google Analytics ID | `gt_ga_id` | e.g. `G-XXXXXXXXXX` |
| GSC Verification | `gt_gsc_meta` | Google Search Console meta content value |

---

## Custom Post Types

### Portfolio (`portfolio`)
Archive slug: `/work/` | Taxonomy: `portfolio_category`

| Meta Field | Key | Description |
|-----------|-----|-------------|
| Client Name | `_gt_client_name` | Client company name |
| Project URL | `_gt_project_url` | Live project link |
| Services Used | `_gt_services_used` | Comma-separated service list |
| Year Completed | `_gt_year_completed` | 4-digit year |
| Challenge | `_gt_challenge` | Project challenge description |
| Solution | `_gt_solution` | How Glitch Tech solved it |
| Results | `_gt_results` | Outcomes / results |

### Case Study (`case_study`)
Archive slug: `/case-studies/` | Taxonomy: `industry`

| Meta Field | Key | Description |
|-----------|-----|-------------|
| Client | `_gt_client` | Client name |
| Industry | `_gt_industry` | Industry sector |
| Challenge | `_gt_challenge` | Business challenge |
| Solution | `_gt_solution` | Strategic solution |
| Results Headline | `_gt_results_headline` | Short results summary |
| Results Stats | `_gt_results_stats` | JSON array: `[{"label":"ROI","value":"320%"}]` |

### Team Member (`team_member`)
No archive.

| Meta Field | Key | Description |
|-----------|-----|-------------|
| Role | `_gt_role` | Job title |
| LinkedIn URL | `_gt_linkedin_url` | LinkedIn profile |
| Twitter URL | `_gt_twitter_url` | Twitter/X profile |
| Short Bio | `_gt_bio_short` | 2–3 sentence bio |

### Testimonial (`testimonial`)
No archive.

| Meta Field | Key | Description |
|-----------|-----|-------------|
| Company | `_gt_company` | Client's company |
| Role | `_gt_role` | Client's job title |
| Rating | `_gt_rating` | 1–5 star rating |
| Client Image URL | `_gt_client_image_url` | Headshot URL |
| Video URL | `_gt_video_url` | YouTube/Vimeo embed URL |

---

## Shortcodes

### `[gt_cta]` — Call to action button
```
[gt_cta text="Get Started" url="/contact/" style="primary"]
[gt_cta text="View Work" url="/work/" style="ghost"]
```
Attributes: `text`, `url`, `style` (`primary` or `ghost`)

### `[gt_stat]` — Stat block
```
[gt_stat num="300+" label="Happy Clients"]
[gt_stat num="5yrs" label="In Business"]
```
Attributes: `num`, `label`

### `[gt_services_grid]` — Services grid
```
[gt_services_grid limit="6"]
```
Queries pages with `single-service.php` template. Attributes: `limit`

### `[gt_testimonials]` — Testimonials grid
```
[gt_testimonials limit="3"]
```
Attributes: `limit` (default: 3)

### `[gt_team]` — Team member grid
```
[gt_team limit="4"]
```
Attributes: `limit` (default: 4)

---

## JavaScript Events

The theme fires these custom events for child theme extensibility:

| Event | Element | When |
|-------|---------|------|
| `gt:menuOpen` | `document` | Mobile menu opens |
| `gt:menuClose` | `document` | Mobile menu closes |
| Custom GSAP animations | — | On scroll via ScrollTrigger |

**Example:**
```js
document.addEventListener('gt:menuOpen', function() {
  console.log('Menu opened');
});
```

---

## Hooks & Filters

### Actions
| Hook | Description |
|------|-------------|
| `after_switch_theme` → `gt_create_tables` | Creates `wp_gt_leads` and `wp_gt_onboarding` DB tables |
| `wp_dashboard_setup` | Adds GT Stats dashboard widget |
| `admin_menu` → `gt_add_leads_pages` | Adds GT Leads menu in WP Admin |

### Filters
| Filter | Description |
|--------|-------------|
| `script_loader_tag` | Adds `defer` attribute to `gt-glitch` and `gt-animations` scripts |
| `rest_endpoints` | Removes user enumeration endpoints for non-admins |
| `excerpt_length` | Sets excerpt length to 20 words |
| `excerpt_more` | Sets excerpt "more" text to `...` |

### Custom Functions
| Function | File | Description |
|----------|------|-------------|
| `gt_option($key, $default)` | `inc/theme-options.php` | Wrapper for `get_option()` |
| `gt_icon($name, $size)` | `inc/helpers.php` | Returns inline SVG icon |
| `gt_breadcrumbs()` | `template-parts/components/breadcrumbs.php` | Breadcrumb nav |
| `gt_reading_time($post_id)` | `functions.php` | Returns "X min read" string |
| `gt_notify_new_lead($data)` | `inc/notifications.php` | Sends lead email to agency |
| `gt_notify_lead_client($data)` | `inc/notifications.php` | Sends confirmation to lead |
| `gt_slack_notify($data)` | `inc/notifications.php` | Posts to Slack webhook |

---

## Child Theme

To extend without modifying theme files:

1. Create folder: `wp-content/themes/glitch-tech-child/`
2. Create `style.css`:
   ```css
   /*
    * Theme Name: Glitch Tech Child
    * Template:   glitch-tech-theme
    */
   @import url('../glitch-tech-theme/assets/css/main.css');
   ```
3. Create `functions.php`:
   ```php
   <?php
   add_action('wp_enqueue_scripts', function() {
       wp_enqueue_style(
           'glitch-tech-child',
           get_stylesheet_uri(),
           ['gt-main'],
           wp_get_theme()->get('Version')
       );
   });
   ```
4. Activate the child theme in WP Admin → Appearance → Themes.

---

## FAQ

**Q: The portfolio/case study pages return 404.**
A: Go to Settings → Permalinks → Save Changes. This flushes rewrite rules for CPT slugs.

**Q: The sitemap returns 404 (`/sitemap.xml`).**
A: Same fix — Settings → Permalinks → Save Changes.

**Q: Contact form submits but no email arrives.**
A: GoDaddy shared hosting has unreliable PHP mail. Install **WP Mail SMTP** and configure with SendGrid or Gmail SMTP.

**Q: The AJAX form returns a 0 or empty response.**
A: Usually a nonce mismatch. Ensure the theme is activated (not a child theme issue), and `gt_nonce` nonce is being generated.

**Q: Menu isn't showing in the header.**
A: Go to Appearance → Menus → create a menu → assign location **Primary Navigation**.

**Q: WhatsApp button isn't appearing.**
A: Settings → Glitch Tech Settings → enter your WhatsApp number (digits only, with country code, e.g. `9779812345678`).

**Q: How do I add process steps to a service page?**
A: Assign the "Service Detail" page template, then in the Service Page Details meta box enter JSON:
```json
[{"step":"01","title":"Discovery","desc":"We audit your brand."},{"step":"02","title":"Strategy","desc":"We build the plan."}]
```

---

## Credits

- **GSAP (GreenSock Animation Platform)** — [gsap.com](https://gsap.com) — Standard License
- **Lenis Smooth Scroll** — [github.com/studio-freight/lenis](https://github.com/studio-freight/lenis) — MIT License
- **Google Fonts** — Syne, DM Sans, JetBrains Mono — [fonts.google.com](https://fonts.google.com) — Open Font License
- Built by **Manisam G** for Glitch Tech Pvt. Ltd.

---

## Version History

| Version | Date | Notes |
|---------|------|-------|
| 1.0.0 | 2025 | Phase 1 — Core theme setup |
| 2.0.0 | 2025 | Phase 2 — CPTs, AJAX forms, SEO, shortcodes |
| 3.0.0 | 2025 | Phase 3 — Admin dashboard, notifications, lightbox, video, cookie banner |
| 4.0.0 | 2025 | Phase 4 — QA, performance, accessibility, deployment package |
