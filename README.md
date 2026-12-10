# RansTech Digital — WordPress Theme

A custom one-page WordPress theme for **RansTech Digital**, an AI automation agency
(n8n workflows, AI agents, CRM automation and AI voice receptionists).

The front page is the whole marketing site: hero, services, process, AI voice
receptionist section, capabilities, benefits, pricing, FAQ and contact. It was
converted from an earlier React/Vite page and is now a self-contained classic
theme — **no plugins required**.

- **Version:** 1.10.1 (see `style.css`)
- **Requires:** WordPress 6.0+, PHP 7.4+
- **License:** GPL-2.0-or-later (see `LICENSE`)

## Install

1. Download or clone this repository.
2. Zip the theme folder, or copy it to `wp-content/themes/ranstech-digital/`.
3. In WordPress go to **Appearance → Themes → Add New → Upload Theme**, choose the
   ZIP, install and activate.
4. (Recommended) **Settings → Permalinks** → choose *Post name* and save, so the
   `/about/` link in the header resolves.
5. Optional: **Settings → RansTech Settings → Install demo content** creates one
   *unpublished* case study draft with a fill-in template. Nothing invented is
   ever published, and half-written entries do not appear on the page.

The repository root *is* the theme folder, so the ZIP must contain the files at its
top level (not nested in an extra directory).

## File layout

```
.
├── style.css                 Theme header + generic page/blog/404 styles
├── functions.php             Theme setup, asset loading, Customizer, helpers
├── front-page.php            The one-page marketing site
├── header.php  footer.php    Global header and footer
├── index.php  page.php       Blog/archive fallback and inner pages
├── single.php  404.php       Single post and 404 templates
├── page-case-studies.php     The /case-studies/ page (rendered by the theme)
├── page-tools.php            The /tools/ page (rendered by the theme)
├── inc/
│   ├── growth-pack.php       Forms, leads, testimonials, case studies, pricing,
│   │                         stats, shortcodes, settings page, SEO/meta, demo content
│   ├── extras.php            Organization + FAQPage structured data, click analytics
│   ├── case-studies.php      Case study data + card renderer (real posts only)
│   ├── case-study-route.php  Makes /case-studies/ work without creating a page
│   ├── tools.php             The Tools library: post type, GitHub resolution,
│   │                         /tools/ route, /tools/download/<id>/ endpoint

├── template-parts/
│   ├── contact-form.php      Contact form used on the front page and shortcode
│   └── cta-band.php          Reusable call-to-action band
└── assets/
    ├── css/                  main.css → custom.css → extras.css → design.css
    │                         → case-studies.css
    ├── js/                   main.js, extras.js
    └── images/               logo.png, favicon.png, clients/ (optional photos)
```

### About the CSS layers

Stylesheets are deliberately layered and override each other in this order
(`functions.php` and `inc/growth-pack.php` set the enqueue dependencies):

1. `assets/css/main.css` — Tailwind-compiled base + original design
2. `assets/css/custom.css` — design refinements
3. `assets/css/extras.css` — styles for the merged former plugins
4. `assets/css/design.css` — final design pass
5. `assets/css/case-studies.css` — case study page and cards
   `assets/js/case-studies.js` — category filter chips, loaded on that page only
6. `assets/css/tools.css` — the Tools page and download cards, loaded there only

Change a rule in the **latest** layer that touches it, or later layers will
override you.

## Configuration

### Appearance → Customize

| Section | Settings |
| --- | --- |
| **Contact** | Contact email, booking link (Calendly), LinkedIn URL, WhatsApp URL |
| **Voice demo** | Ships with a real recorded call in `assets/audio/` (9 clips, two speakers). Both the homepage player and `[rgp_voice_demo]` play those clips; a Settings → voice audio URL overrides them, and the device voice is only a last-resort fallback |

### Settings → RansTech Settings

Notification email, WhatsApp number and pre-filled message, demo phone number,
voice demo audio URL, lead magnet file, accent colour, GA4 measurement ID
(loads only after cookie consent), announcement bar, home page SEO title and meta
description, social share image, stat counters, floating WhatsApp / back-to-top
toggles, and the **n8n webhook URL** used by lead forms.

Lead submissions are saved as `Leads`, emailed to the team, and POSTed as JSON to
the webhook if one is set. Leads are stored locally — no third-party service is
required.

## Shortcodes

| Shortcode | Renders |
| --- | --- |
| `[rgp_contact_form]` | Contact form (submits without JavaScript too) |
| `[rgp_lead_magnet]` | Lead magnet opt-in |
| `[rgp_testimonials]` | Testimonials grid |
| `[rgp_case_studies]` | Case studies grid |
| `[rgp_stats]` | Animated stat counters |
| `[rgp_voice_demo]` | AI voice demo player |
| `[rgp_savings_calculator]` | Automation savings calculator |
| `[rx_lead_form]` | Legacy alias for the contact form |

## Content types

- **Leads** (`rgp_lead`) — form submissions, admin-only
- **Testimonials** (`rgp_testimonial`) — supports a featured image for the reviewer photo
- **Case Studies** (`rgp_case_study`) — shown on the `/case-studies/` page (also `/case-study/`)

### Case studies page

`/case-studies/` (and `/case-study/`) is served by the theme (`page-case-studies.php`),
so it works as soon as the theme is active — there is no page to create.

**There is no built-in demo set.** The page shows only real, published Case Studies
from wp-admin. Until at least one exists it shows an empty state explaining that case
studies are published once a project is finished and the client agrees to it. Nothing
invented ever appears on this page.

**Adding a real case study:** wp-admin → **Case Studies → Add New**.

| Field | What to put in it |
|---|---|
| Title | The outcome in one line, e.g. "After-hours calls answered for a plumbing company" |
| Editor | The story: the starting problem, what you built, what changed |
| Client / industry | The client's name **or** a description if unnamed ("a plumbing company, three vans") |
| Before / After | The situation either side of the work |
| Headline result | The honest outcome, in words. Only use a number if you measured it. |
| Tools used | Comma-separated; these become chips on the card |

Published entries (not demo imports) are badged **"Client project"**. Posts created by
the demo installer carry the `_rgp_demo` meta flag and can never show that badge.

The hero statistics are computed from the studies present (count, service areas) — they
are never hardcoded, so they cannot overstate the work.

## Tools library (`/tools/`)

A page where the tools RansTech builds are offered for download. Adding one takes
**two fields**: the tool name (the normal title) and its GitHub repository URL.

- **wp-admin → Tools → Add tool.** The editor resolves the URL on save and shows
  what it found (`v1.2.0 · 2 MB · release`) or what is wrong, in red.
- **Resolution order:** the newest release's archive (`.zip` preferred), then the
  repository's **default branch** as a ZIP. The branch is read from the API, not
  assumed, because older repos still use `master`.
- **Downloads** go through `/tools/download/<id>/`, which redirects to GitHub's
  CDN. Large files never touch this server, the download count is real, and a
  broken repository shows a readable message instead of a dead link.
- **Only public tools are downloadable.** A private, password-protected or draft
  tool returns 404 for visitors; an editor can still test it while logged in.
- **Limits:** resolution is cached 6 hours and failures 3 minutes, so page views
  do not spend GitHub API calls. An optional read-only token in *RansTech
  Settings* lifts the anonymous 60-per-hour limit — not needed for a handful of
  tools.

Caveat worth knowing: a branch ZIP is a *source* download. If a tool needs a
build step, publish a GitHub release with the built archive attached and that is
what visitors get instead.

**Clearing old demo entries:** if a previous version seeded demo case studies, remove
them with **Settings → RansTech Settings → Remove demo content**. That also clears demo
testimonials and the private demo page; real content is untouched.

Client photos are optional. Drop a square image in `assets/images/clients/` named
after the reviewer (`daniel-brooks.jpg`), or set a featured image in wp-admin. With
neither, a coloured initials avatar is shown. See
`assets/images/clients/README.txt`.

## Header, logo and links

The header logo (`assets/images/logo.png`), favicon, and the `/about/` page link
are theme files and paths rather than admin settings. Edit `header.php` to change
the navigation, and replace `assets/images/` to rebrand.

## Development notes

- No build step: CSS and JS are committed as-is. If you edit outside WordPress,
  keep the file structure above intact.
- There is no PHP linting in CI yet; run `php -l` on changed files before deploying.
- Never commit credentials. The n8n webhook URL belongs in wp-admin or the
  `RTSU_WEBHOOK_URL` constant, not in this repository.
