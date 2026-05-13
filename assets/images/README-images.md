# Glitch Tech — Image Requirements & Guidelines

## Required Image Sizes

These sizes are registered in `functions.php` and used by WordPress for auto-cropping on upload:

| Handle | Dimensions | Ratio | Usage |
|--------|-----------|-------|-------|
| `gt-hero` | 1920 × 1080px | 16:9 | Hero section banners, single portfolio hero |
| `gt-portfolio` | 800 × 600px | 4:3 | Portfolio archive grid cards |
| `gt-card` | 400 × 300px | 4:3 | Blog post cards, search result thumbnails |
| `gt-square` | 400 × 400px | 1:1 | Team member photos |
| `gt-og` | 1200 × 630px | 1.91:1 | Open Graph / social sharing images |

> **Note:** WordPress generates these sizes automatically when you upload full-resolution images via the Media Library.

## Required Static Files (place in this folder)

| Filename | Dimensions | Usage |
|----------|-----------|-------|
| `logo.png` | 400 × 120px (2x) | WP login page, admin bar |
| `logo-white.png` | 400 × 120px | Site header (light-on-dark) |
| `og-default.jpg` | 1200 × 630px | Default OG image when page has no thumbnail |
| `favicon.ico` | 32 × 32px | Browser tab icon |
| `apple-touch-icon.png` | 180 × 180px | iOS home screen icon |

## Recommended Formats

1. **WebP** — Primary format. ~30% smaller than JPEG/PNG with equal quality.
2. **JPEG (fallback)** — For browsers without WebP support.
3. **PNG** — Only for logos, icons, and images with transparency.
4. **SVG** — For icons and simple illustrations (used inline via `gt_icon()`).

## Optimization Tools

- **Squoosh.app** — Browser-based, excellent quality, supports WebP. Free.
- **TinyPNG / TinyJPEG** — Batch compression API. Free tier: 500 images/month.
- **Smush (WP Plugin)** — Auto-compress on upload. Free tier available.
- **ShortPixel (WP Plugin)** — WebP conversion + CDN. Paid but affordable.

## Quality Settings

| Format | Recommended Quality |
|--------|-------------------|
| WebP | 80–85% |
| JPEG | 80% |
| PNG | Use TinyPNG for lossless compression |

## Performance Guidelines

1. **Never upload raw camera images** (5–20MB). Always compress first.
2. **Max file size per image:** 300KB for cards, 600KB for heroes.
3. **Always provide meaningful alt text** when uploading via WP Media Library.
4. **OG images** should have the Glitch Tech logo/branding overlaid.
5. **Team photos** should be square, high contrast, professional.

## WordPress Settings

After uploading images via the Media Library, you can set the Default OG Image:

1. Go to: `Settings → Glitch Tech Settings → SEO Defaults`
2. Enter the **Attachment ID** of your default OG image
3. Find the ID by clicking the image in Media Library → look at the URL (`post=XXXX`)
