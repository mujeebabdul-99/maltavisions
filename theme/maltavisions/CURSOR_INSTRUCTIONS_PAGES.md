# MaltaVisions site pages → WordPress: build brief for Cursor

This brief covers every page **except the landing page**: Work, Case study, Services, Products, About, Contact, 404 and Legal.
It builds on the landing-page handoff (`maltavisions-landing-handoff`: the `theme/maltavisions` block theme, ACF PRO blocks, Contact Form 7, `tools/visual-diff.mjs`). Finish or at least install that first. Everything here is added to the same theme.

Read the whole file before writing code.

---

## 0. Kick-off prompt (paste into Cursor)

> We are adding the inner pages of maltavisions.com to the existing `maltavisions` block theme (ACF PRO blocks + Contact Form 7).
> The approved designs are the static pages in `site/` (work.html, case-study-guardian-angel.html, services.html, products.html, about.html, contact.html, 404.html, legal.html). They are the source of truth: the WordPress front end must match them pixel for pixel at 1440, 1024, 768 and 390px wide.
> Follow `CURSOR_INSTRUCTIONS_PAGES.md` exactly. Reuse the existing landing blocks where this brief says so. Build each new section as an ACF block whose `render.php` outputs exactly the markup in the matching `site/*.html`, with CSS copied 1:1 from `site/css/`. Do one page at a time and run `tools/visual-diff.mjs` against its reference page after each one; the mismatch must stay at 0.000% with default content.

---

## 1. What's in this package

```
CURSOR_INSTRUCTIONS_PAGES.md   ← this file
README.md
site/                          static reference pages (default state) — SOURCE OF TRUTH
  index.html                   landing page (same as the landing handoff, nav links point at these pages)
  work.html  case-study-guardian-angel.html  services.html  products.html
  about.html  contact.html  404.html  legal.html
  css/tokens.css, css/fonts.css
  css/site.css                 shared by all inner pages: base, buttons, pg-* building blocks, inner header + menu, footer
  css/sections/*.css           landing sections reused on inner pages (contact, faq, process, more-services, product)
  css/pages/<page>.css         one file per page
  css/landing/*.css            landing page only
  js/site-pages.js             all inner-page behaviour (menu, filters, pillars, accordions, legal switch, FAQ, product tour)
  js/landing.js                landing page behaviour
  assets/images, assets/fonts, assets/logo
screenshots/                   full-page PNGs of every page at 1440 and 390
design-source/                 the original design files (.dc.html). Use them only to read data lists (projects, pillars, principles…);
                               build from site/*.html, never from these.
tools/visual-diff.mjs          pixel diff: reference page vs a WordPress URL
```

Open any `site/*.html` in a browser: the pages link to each other and every interaction works.

---

## 2. Golden rules (same as the landing page)

1. **Same markup, same classes, same CSS.** A block's HTML is the matching slice of `site/<page>.html`. Only text and attribute values change, and they come from fields.
2. **No restyling.** No Tailwind, no renamed classes, no core Group/Columns/Buttons for layout. CSS files are copied 1:1.
3. **WordPress must not add styles to these sections.** `theme.json` already zeroes block gap and root padding. Keep it that way.
4. **Default content = reference content.** Field `default_value`s and the `render.php` fallbacks are the reference copy, so a freshly inserted block looks exactly like the reference (pattern: `blocks/faq/render.php`).
5. **Measure.** `tools/visual-diff.mjs` after every page: 0.000% at 1440/1024/768/390, logged out.
6. **Accessibility stays.** Keep every `aria-*`, `role`, `hidden`, heading level, `id`/`aria-controls` pair and the skip link. Build numbered ids from loop indexes.

---

## 3. Shared pieces (do these first)

### 3.1 Inner header + menu → block `mv/site-header-inner`
- Markup: the `<div class="sh">…</div>` at the top of any inner page in `site/` (skip link, header bar with the inline nav, Start a project, Menu button, and the fullscreen menu). CSS: the header/menu part of `site/css/site.css`.
- Difference from the landing header: it sits in normal flow (not over the hero) and shows the five links inline from 1100px up. Below 1100px only the Menu button shows.
- Nav items: from the `primary` menu location via `wp_get_nav_menu_items()`, printed as the reference markup (`<li><a href aria-current>` in `.sh-nav`; numbered `<li>` in `.mv-menu-links`). Set `aria-current="page"` on the current item (a menu item whose object is the current page, or the Work item on a single project).
- "Start a project" + menu CTA + email + menu note: from the "Site settings" options page created for the landing (`header_cta`, `contact_email`, `menu_note`).
- Template part `parts/header-inner.html` = `<!-- wp:mv/site-header-inner /-->`.

### 3.2 Inner footer → block `mv/site-footer-inner`
- Markup: `<footer class="sf">…</footer>`. CSS: the footer part of `site/css/site.css`. Navigate list from location `primary`, Legal list from location `legal`. Year from `date_i18n( 'Y' )`.
- Template part `parts/footer-inner.html`.
- (The landing keeps its own `mv/site-footer`; both look the same.)

### 3.3 CSS and JS loading
- Enqueue `site/css/site.css` (copy to `assets/css/site.css`) on every page **except the front page**, after `tokens.css`. The front page keeps `shell.css`.
- Copy `site/css/pages/*.css` into the block folder of the block that owns those styles (`style: file:./style.css` in block.json), so CSS only loads where the block is used. Where one page file serves several blocks of that page, put it in the page's first block and declare the others' `style` as that handle, or split it by section; either way keep the rule order the same.
- Section CSS for reused landing blocks is already in those blocks.
- `site/js/site-pages.js`: copy to `assets/js/site-pages.js` and enqueue on inner pages (defer). Every part checks for its markup first. You may split it into per-block `view.js` files later; behaviour must not change.

### 3.4 Templates
| Template | Header part | Content | Footer part |
|---|---|---|---|
| `templates/page.html` (inner pages) | header-inner | `<main id="main">` + post content | footer-inner |
| `templates/single-portfolio.html` (case study) | header-inner | case study blocks (see 5) | footer-inner |
| `templates/page-legal.html` (custom template "Legal") | header-inner | post content | footer-inner |
| `templates/404.html` | header-inner | `mv/not-found` block | footer-inner |
| `templates/front-page.html` | unchanged (landing) | | |

Register `page-legal` under `customTemplates` in theme.json. On inner pages the `<main>` is a Group with `tagName: main`, `anchor: main`, default layout, exactly like `front-page.html`.

### 3.5 URLs
The live site already uses `/portfolios/`, `/portfolio/<slug>/`, `/our-services/`, `/about/`, `/contact/`. **Keep those URLs** (SEO). In the reference pages, `work.html` = `/portfolios/`, `case-study-guardian-angel.html` = `/portfolio/guardian-angel/`, `services.html` = `/our-services/`, `products.html` = a new `/products/` page, `legal.html` = `/privacy-policy/` and `/terms-of-service/`.

---

## 4. Blocks to reuse from the landing (no changes)

| Block | Used on |
|---|---|
| `mv/contact` (CF7) | Work, Services, About, Contact |
| `mv/faq` | Services, Contact |
| `mv/process` | Services |
| `mv/more-services` | Services |
| `mv/product-spotlight` | Products |

Only one FAQ and one Contact block per page (their ids are fixed).

---

## 5. New blocks, page by page

Each row: block name → slice of the reference page → fields. CSS from `site/css/pages/<page>.css`.

### Work (`/portfolios/`) — `site/work.html`
- **Data:** the existing `portfolio` post type (check its slug in the current site; create it if missing). ACF group "Project": `kind` (text, e.g. Client project), `group` (select: client / ai / product — or a `project_type` taxonomy), `role` (textarea, one sentence), `tags` (repeater or text, one per line), `card_image` (image ID), `image_focus` (text, e.g. `30% 0%`), `link_url` + `link_label` (where the card goes: the case study, an external site or a page), `has_case_study` (true/false: link to the single page).
- **`mv/work-index`** → the whole `<section class="pg-hero">` on work.html: eyebrow, H1 (field for the text and a field for the coral `<em>` word), lede, then the count, the filter bar, the grid `<ul class="wk-grid">` and the index `<ul class="wk-index" hidden>`, and the note. Projects come from a `WP_Query` on `portfolio` (menu_order), or a relationship field "projects to show". Print every project in **both** lists with `data-group`, exactly as in the reference; `site-pages.js` does the filtering, renumbering and card sizes.
  - Filter chips are generated from the groups that have projects, with counts. First chip = All.
  - Card classes for the initial (All) state come from the same rule as the JS `cardClass()` (wide/narrow pairs, a lone last card is `is-full`).
  - A project without an image shows the SpecterAI-style illustration markup (`.wk-ill`) — keep it as the fallback.
- Then `mv/contact`.

### Case study (`/portfolio/<slug>/`) — `site/case-study-guardian-angel.html`
Single template for `portfolio`, made of blocks so each case study can differ:
- **`mv/case-hero`** → `<section class="pg-hero cs-hero">`: back link (to the Work page), eyebrow, title (post title), lede, spec list (repeater: label, value, optional link).
- **`mv/case-frame`** → `<div class="cs-stage">`: image (ID), `tint` and `glow` colours (set `--cs-tint` / the glow gradient inline on `.cs`), alt.
- **`mv/case-body`** → `<section class="pg-sec pg-sec--paper">`: chapters repeater (`kicker`, `heading`, `text` (WYSIWYG basic), optional `features` repeater (title, text), optional `quote` (text, name, role), optional `results` repeater (value, label)). The sidebar TOC is built from the chapters (`#cs-<n>` anchors) and has a CTA link field.
- **`mv/case-next`** → `<nav class="cs-next">`: next project (by menu_order, wrapping to the first), its title and permalink. Label "Next project".
- Bracketed placeholders in the reference (client goal, kit builder details, quote, results) are content to fill in; do not ship them as text on the live site.

### Services (`/our-services/`) — `site/services.html`
- **`mv/services-hero`** → `<section class="pg-hero">` with eyebrow, H1 + `<em>`, lede, jump links. The jump links are generated from the pillars of the `mv/services-pillars` block on the same page (or a small repeater: number, label).
- **`mv/services-pillars`** → `<section class="pg-sec" id="sv-pillars">`: pillars repeater (`name`, `title`, `summary`, `cta_label`, `cta_link`, `proof` repeater (label, link), `items` repeater (title, text)), `start` (which pillar is open first). First pillar gets `is-on` + `aria-expanded="true"`. Panels expand on hover and click (`site-pages.js`).
  - Important: keep `.sv-pillars{height:var(--sv-h)}` and the absolutely positioned `.sv-detail` (`width:max(100%,720px)`). That is what stops the closed panels from growing tall. Under 1000px everything stacks and every pillar shows its details.
- `mv/more-services` (landing block).
- **`mv/ways-to-work`** → the paper section "Pick the setup that fits.": intro fields + 3 cards (repeater: label, title, text, bullet list, link). The second card is the dark one (CSS `:nth-child(2)`): keep that rule.
- `mv/process`, `mv/faq`, `mv/contact`.

### Products (`/products/`) — `site/products.html`
- **`mv/products-hero`** → `<section class="pg-hero pp-hero">`: eyebrow, H1 + `<em>`, lede, shelf repeater (status label, `live` true/false, name, text, networks list, two links). A card with `live` false uses `.pp-card--next`.
- `mv/product-spotlight` (landing block).
- **`mv/why-we-build`** → paper section with intro + 3 numbered items (repeater: title, text).
- **`mv/plugin-band`** → the dark band with heading, text, button and the decorative code block (keep it `aria-hidden`; the code lines can stay hard-coded).

### About (`/about/`) — `site/about.html`
- **`mv/about-hero`** → hero + "at a glance" repeater (value, label). Values in brackets are placeholders until real figures exist.
- **`mv/statement`** → paper section: eyebrow + statement (WYSIWYG limited to `<strong>`; the strong parts are the dark words, the rest is light).
- **`mv/principles`** → dark section: intro + repeater (title, text). First item open. One open at a time (`site-pages.js`).
- **`mv/founder`** → photo (image ID; until there is one, keep the initials placeholder markup), note, name, role, LinkedIn link.
- **`mv/client-list`** → eyebrow, repeater (name, link), button.
- `mv/contact`.

### Contact (`/contact/`) — `site/contact.html`
- **`mv/contact-hero`** → eyebrow, H1 + `<em>`, lede, three "ways" cards (repeater: icon (select: calendar / mail / tool, inline SVGs from the reference), title, text, link; the first card is the coral one), meta line (repeater: label, value).
- `mv/contact` (its anchor is `contact`, which the first card links to).
- **`mv/next-steps`** → paper section: intro + 3 steps (repeater: step label, title, text).
- `mv/faq`.

### 404 — `site/404.html`
- **`mv/not-found`** → `<main class="nf-main">` content: code line, heading, text, links repeater. The big M is inline SVG (decorative, `aria-hidden`). Used only in `templates/404.html` (put `class="nf-main"` on the template's `<main>` Group, or render the `<main>` inside the block and leave it out of the template — pick one, never both).

### Legal (`/privacy-policy/`, `/terms-of-service/`) — `site/legal.html`
- The reference switches between the two documents on one page. **On WordPress make them two pages** with the "Legal" template (better for SEO and for linking). Keep the look identical: the switch becomes two links styled exactly like the buttons (`.lg-switch a` with the same CSS as `.lg-switch button`, `aria-current="page"` instead of `aria-pressed`). Remove the legal switch part of `site-pages.js` once that is done.
- **`mv/legal-doc`** → hero (title = page title, "Last updated" date field, applies-to text) + paper section: summary text, sections repeater (heading, body as WYSIWYG). The TOC and numbering are built from the sections. The dashed `.lg-help` boxes in the reference are placeholders: they disappear once body text exists.
- The legal text itself must come from MaltaVisions' legal adviser.

---

## 6. Content that is still a placeholder

Shown in coral brackets in the reference. Fill these in through the fields, don't hard-code them:
- About: founding year, number of projects, Sajid's founder note and portrait
- Case study (Guardian Angel): client goal, kit builder description, client quote, results
- Contact: reply time, working hours, call tool
- Services: a project for "Custom websites"
- Products: the "Next product" card (or remove it)
- Legal: all legal text, last-updated dates
- "Ask about care plans" currently links to Contact: point it at the care/maintenance page if there is one
- SpecterAI's card links to the AI section on the home page until it has its own case study

---

## 7. Pixel-perfect QA

```bash
cd tools && npm install && npx playwright install chromium
node visual-diff.mjs https://staging.example.com/portfolios/ ../site/work.html
node visual-diff.mjs https://staging.example.com/our-services/ ../site/services.html
# …one run per page
```

- Logged out, caching/minify configured or off. Target 0.000% at 1440/1024/768/390 with the default content. Red pixels in `tools/out/*-diff.png` show where to look.
- With real content (other projects, longer copy) the diff will no longer be zero: that's expected. Run it with the default content first, then check real content by eye against `screenshots/`.
- Check by hand: menu open/close (Escape, focus trap), Work filters and Grid/Index switch, Services pillars (hover, click, keyboard Tab + Enter), About principles, FAQ, product tour, contact form errors and thank-you state, Legal TOC links.

---

## 8. Definition of done

- [ ] Every page matches its `site/*.html` reference (0.000% at 4 widths, default content, logged out)
- [ ] All copy, links and images editable in Gutenberg; defaults = reference copy; no bracketed placeholders on live pages
- [ ] Projects managed as `portfolio` posts; Work and case studies read from them
- [ ] Old URLs kept (`/portfolios/`, `/portfolio/<slug>/`, `/our-services/`, `/about/`, `/contact/`); any changed URL has a 301
- [ ] Menus from Appearance → Menus (`primary`, `legal`); current page marked
- [ ] Keyboard and screen reader checks pass; no console errors; no PHP notices with `WP_DEBUG`
- [ ] Lighthouse mobile ≥ 90 performance, 100 accessibility on every page
- [ ] `acf-json` committed for every new field group
