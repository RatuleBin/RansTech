# RansTech Digital — WordPress Theme

A custom one-page WordPress theme for **RansTech Digital**, an AI automation agency
(n8n workflows, AI agents, CRM automation and AI voice receptionists).

The front page is the whole marketing site: hero, services, process, AI voice
receptionist section, capabilities, benefits, pricing, FAQ and contact. It was
converted from an earlier React/Vite page and is now a self-contained classic
theme — **no plugins required**.

- **Version:** 1.20.0 (see `style.css`)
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
├── index.php  page.php       Blog/archive/search fallback and inner pages
├── single.php  404.php       Single post and 404 templates
├── searchform.php            The search form (header band, empty states)
├── single-rgp_case_study.php One case study at /case-study/{slug}/
├── page-case-studies.php     The /case-studies/ page (rendered by the theme)
├── page-tools.php            The /tools/ page (rendered by the theme)
├── page-youtube-seo.php      The /youtube-seo/ sub-service page
├── inc/
│   ├── growth-pack.php       Forms, leads, testimonials, case studies, pricing,
│   │                         stats, shortcodes, settings page, SEO/meta, demo content
│   ├── extras.php            Organization + FAQPage structured data, click analytics
│   ├── case-studies.php      Case study data, card teaser + single-page renderer
│   ├── case-study-route.php  /case-studies/ list and /case-study/{slug}/ pages
│   ├── tools.php             The Tools library: post type, GitHub resolution,
│   │                         /tools/ route, /tools/download/<id>/ endpoint
│   ├── youtube-seo.php       /youtube-seo/ route, page copy data, portfolio
│   │                         URL, Service + FAQ structured data
│   └── sitemap.php           /wp-sitemap-routes-1.xml: the URLs the theme
│                             serves itself (they are not WordPress pages)

├── template-parts/
│   ├── contact-form.php      Contact form used on the front page and shortcode
│   └── cta-band.php          Reusable call-to-action band
└── assets/
    ├── css/                  main.css → custom.css → extras.css → design.css
    │                         → case-studies.css → clean.css (the visual language)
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
7. `assets/css/youtube-seo.css` — the YouTube SEO sub-service page, loaded there only
8. `assets/css/clean.css` — the visual language: colour, type, borders, spacing
   and surfaces for every page, loaded last on purpose

Change a rule in the **latest** layer that touches it, or later layers will
override you.

### The visual language

`clean.css` does not add a design on top of the earlier layers; it replaces the
paint. Earlier sheets keep their layout and behaviour rules, and this one sets
how the page looks: one typeface (Inter, with the system stack behind it), one
accent colour, and a three-step tone scale instead of decoration.

| Token | Value | Used for |
| --- | --- | --- |
| `--paper` | `#ffffff` | the page and most cards |
| `--mist` | `#f1f3f4` | alternating sections, panels, quiet chips |
| `--ink` | `#202124` | the anchor bands: value strip, reviews, closing panel, footer |

Cards are white with a `1px` `#d5d8dc` border and a 1px lift; there are no
gradients, glows or glass anywhere. On an ink band the type switches to
`--on-dark` and `--on-dark-muted`, and cards stay white so a review reads the
same wherever it sits. The voice demo card is permanently ink because it is a
phone.

- Tokens live in the `:root` block at the top of the file. To use Chrome blue
  instead of the brand coral, change `--coral` to `#1a73e8` and `--coral-hi` to
  `#1765cc`; nothing else needs touching.
- Radii stay at 8/12/16px, shadows are reduced to a 1px hint, and gradients,
  blurred glows, grid backdrops and glass effects are switched off rather than
  deleted, so an older layer can be re-enabled by removing one rule.
- The header is a constant 72px with a hairline; `html { scroll-padding-top }`
  and the sticky offsets on the case study and YouTube SEO pages follow it.
- Anything that was drawn light-on-dark (heroes, reviews, the closing panel, the
  footer) is re-inked in this layer, so the sections read the same on white.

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
| `[rgp_case_studies]` | The same case study cards as `/case-studies/` |
| `[rgp_stats]` | Animated stat counters |
| `[rgp_voice_demo]` | AI voice demo player |
| `[rgp_savings_calculator]` | Automation savings calculator |
| `[rx_lead_form]` | Legacy alias for the contact form |

## Content types

- **Leads** (`rgp_lead`) — form submissions, admin-only
- **Testimonials** (`rgp_testimonial`) — supports a featured image for the reviewer photo
- **Case Studies** (`rgp_case_study`) — listed on `/case-studies/`, each with its own page at `/case-study/{slug}/`

### Case studies page

`/case-studies/` (and `/case-study/`) is served by the theme (`page-case-studies.php`),
so it works as soon as the theme is active — there is no page to create.

Each published case study also gets a page of its own at `/case-study/{slug}/`
(`/case-studies/{slug}/` resolves to the same entry), rendered by
`single-rgp_case_study.php`: the full write-up, the call replay, the price table,
what was used and a link back to the list. The list itself shows a card per study —
category, title, client, read time, the opening paragraph and the result — so it
stays scannable however many studies you publish. Both spellings are served by
`inc/case-study-route.php`, which needs nothing from you beyond the permalink
structure (any structure other than "Plain" works).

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

## YouTube SEO (`/youtube-seo/`)

A sub-service page in the same family as the White Label Web Development page:
one service, its own URL, its own title and description, and its own proof.

- **Served by the theme**, so `/youtube-seo/` works as soon as the theme is
  active — there is no page to create. The layout lives in
  `page-youtube-seo.php`, the route and the page's data in `inc/youtube-seo.php`.
- **Editable copy:** publish a page with the slug `youtube-seo` and its title
  becomes the `<h1>` while its first paragraph becomes the lede. Assigning the
  *YouTube SEO* template does the same thing. Once that page exists, its own
  title, description and permalink are used for SEO — the routed defaults step
  aside.
- **The portfolio** is a PDF in Google Drive, linked and embeddable from the
  page. Change it with the `ranstech_youtube_seo_portfolio_url` filter (the
  embed is derived from the same ID), or point it at a file on this server:

  ```php
  add_filter( 'ranstech_youtube_seo_portfolio_url', function () {
      return 'https://example.com/wp-content/uploads/youtube-portfolio.pdf';
  } );
  ```

- **Structured data:** `Service`, `FAQPage` and `BreadcrumbList` are printed only
  on this page, from `ranstech_youtube_seo_faqs()`. The FAQ questions on the page
  and the schema come from the same array, so they cannot drift apart.
- **Claims:** the page states what the portfolio shows (SEO score up to 90+,
  subscriber growth before/after, monetization, ads, promotion) and promises no
  ranking, view count or subscriber number.
- **Links in:** the footer *Company* column, and the contact form offers
  "YouTube SEO" as an enquiry type.
- **Structure:** a hero, then a sticky jump navigation (`The problem`, `What we
  change`, `How it works`, `Portfolio`, `How to start`, `Questions`) that pins
  under the header, then six numbered sections with matching `id`s. The jump
  bar is the reason the page can be long without the visitor having to scroll
  through it: `scroll-margin-top` on the sections keeps each anchor clear of
  both sticky bars.
- **Cards:** every card on this page is a `.service-card.ys-card` with a
  CSS-drawn top rule (`::after`). There are no inline colours and no `<i>` bars,
  so a new card looks like the others without any extra markup.
- **The portfolio is one document, and is laid out as one:** a panel with a
  header (PDF badge, what it is, size), the Drive viewer behind a `<details>`
  toggle so the 7 MB file is only fetched when asked for, and a footer with the
  "Open in Google Drive" button. Beside it, `What it covers` is a numbered
  contents list built from the same `ranstech_youtube_seo_portfolio_items()`
  array as the panel, so the two cannot disagree. With only one of the two
  panels present (no PDF, or no items) the remaining one fills the row.
- **The jump bar tracks the reader:** `main.js` marks the section in view with
  `.is-current` and `aria-current="true"`, using `rootMargin` to match the two
  sticky bars.
- **The page closes on its own next step:** a dark panel (`#book`) with the
  booking button, the contact email and WhatsApp. It does not print the
  homepage contact form (`template-parts/contact-form.php`), which asked
  generic questions this page had already answered; the two "Talk to us"
  offers point at `#book`.

### No decorative characters in the copy

The theme prints no emoji and no decorative glyphs in readable text. Where a
mark used to be a character it is now drawn in CSS, so it cannot end up in the
copy, in a translation file or in a search result:

| Used to be | Now |
| --- | --- |
| `✓` in `[check-list]` | `.check-list li::before` background image |
| `↓` between workflow steps | a gradient connector line |
| `+` in FAQ and embed toggles | `.fc-plus`, rotated 45° when open |
| `★` `☆` in `[rgp_reviews]` and the reviews slider | `.rgp-star` / `.t-stars i` shapes, `role=\"img\"` + `aria-label` |
| `▶` / `■` on the audio buttons and the case study call replay | CSS triangles from `.is-playing` |
| `×` on the announcement bar | two CSS bars |
| `→` after a link or button | removed; the label carries the meaning |
| `·` between meta items | `.rt-sep`, a 3px dot |

Em dashes and en dashes are not used as punctuation either: sentences are split,
or a comma or colon does the work. Keep it that way when editing copy, and use
`|` (not `–`) as the title separator, which `document_title_separator` already
sets.

## Search, archives and the single post

`index.php` answers the blog index, category/tag/date archives and search
results; `single.php` and `404.php` cover the rest. All three share:

- the page-header band (`.rt-page-head`) with an eyebrow, an `<h1>` and a lede,
  built from the query by `ranstech_archive_header()` — a search page used to
  have no heading at all;
- the search form in `searchform.php` (visible label for screen readers, text
  on the button so it works with no CSS);
- a result count, `the_posts_pagination()` and an empty state that offers the
  search box and the four pages people usually want next;
- the editorial styles at the end of `assets/css/design.css`.

Reading time on cards and on the post itself comes from
`ranstech_reading_time()`.

A post or page written with `<!--nextpage-->` gets its page links from
`wp_link_pages()` in `single.php` and `page.php`, styled as `.rt-article__pages`.

### Titles, canonical URLs and robots

While no SEO plugin is active, `inc/growth-pack.php` prints the head tags:

- every request gets its own `og:url`, and a `rel=canonical` that matches it:
  core only prints a canonical for singular content, so archives, search and
  every later page of a paginated view used to point at the homepage;
- search results and the 404 page carry `noindex, follow`;
- with "latest posts" as the front page, `/page/2/` is the post list, not the
  marketing page: `front-page.php` hands paged requests to `index.php`.

Activating Yoast, Rank Math, AIOSEO or SEOPress switches all of this off, so the
plugin is the only source of those tags.

## Sitemap

WordPress's own sitemaps only list posts, pages and taxonomies, so `/tools/`,
`/case-studies/` and `/youtube-seo/` — served by rewrite rules — and the private
case study post type were invisible to search engines. `inc/sitemap.php`
registers one extra provider, `/wp-sitemap-routes-1.xml`, listing exactly the
URLs `ranstech_theme_route_urls()` returns. It is linked from the sitemap index
automatically.

## Header, logo and links

The header logo (`assets/images/logo.png`), favicon, and the `/about/` page link
are theme files and paths rather than admin settings. Edit `header.php` to change
the navigation, and replace `assets/images/` to rebrand.

The header carries four links: About, Services, Voice AI and Case Studies.
Tools and FAQs are reached from the footer (Free Tools, FAQs), the homepage
sections and the page bodies, so they are not repeated in the header.

## Development notes

- No build step: CSS and JS are committed as-is. If you edit outside WordPress,
  keep the file structure above intact.
- There is no PHP linting in CI yet; run `php -l` on changed files before deploying.
- Never commit credentials. The n8n webhook URL belongs in wp-admin or the
  `RTSU_WEBHOOK_URL` constant, not in this repository.
