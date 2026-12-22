# MaltaVisions landing page → WordPress: build brief for Cursor

Read this whole file before writing code. It explains what is already built and verified, what is left, and the rules that keep the page pixel-perfect.

---

## 0. Kick-off prompt (paste into Cursor)

> You are building the maltavisions.com landing page in WordPress as a custom block theme with ACF PRO blocks and Contact Form 7.
> The approved design is `reference/landing-page-standalone.html`. It is the source of truth: the WordPress front end must match it pixel for pixel at 1440, 1024, 768 and 390px wide.
> A starter theme already exists in `theme/maltavisions` and already renders the page identically (0.000% pixel difference). Do not rebuild or restyle it.
> Your job is Stage 2: turn the hard-coded copy in each block's `render.php` into ACF fields, one block at a time, without changing any markup, class or CSS. Follow `CURSOR_INSTRUCTIONS.md` exactly. Use `blocks/faq` as the pattern. After every block, run `tools/visual-diff.mjs` and keep the mismatch at 0.000%.

---

## 1. What's in this package

```
CURSOR_INSTRUCTIONS.md      ← this file
reference/
  landing-page-standalone.html   single-file design (images + fonts embedded). SOURCE OF TRUTH.
  screenshots/                   full-page PNGs at 1440, 1024, 768, 390 + menu open (desktop, mobile)
source/                     the same page split into readable parts
  index.html                     assembles the parts below (open it in a browser: identical to the reference)
  sections/01-header.html … 11-footer.html   markup per section, default state
  css/tokens.css, fonts.css, shell.css (header, menu, hero, footer), one CSS file per section
  js/main.js                     all behaviour (menu, hero picker, tabs, AI steps, product tour, FAQ, prototype form)
  data/hero-projects.json        hero showcase data
assets/
  logo/   SVG logos (coral M; light/dark/mono/brand-red), icons
  images/ Fairwave, Guardian Angel, NEC, Easy Social Feed screenshots
  fonts/  Bricolage Grotesque + Instrument Sans variable woff2 (OFL), latin + latin-ext
theme/maltavisions/         STARTER THEME: install this, then finish Stage 2
tools/visual-diff.mjs       pixel diff: reference vs a WordPress URL
```

---

## 2. Golden rules (do not break these)

1. **Same markup, same classes, same CSS.** Every block's HTML must stay identical to `source/sections/*.html`. Only text nodes and attribute values change, and they must come from fields.
2. **Do not restyle.** No Tailwind, no Sass rewrite, no renaming classes, no "cleaning up" CSS, no core blocks (Group/Columns/Buttons) for layout inside sections. The CSS in the theme is a 1:1 copy of the reference.
3. **Do not let WordPress styles touch the sections.** `theme.json` already sets block gap 0, root padding 0, no fluid type, no default palettes. Do not enable `appearanceTools`, a constrained layout on post content, or any global styles for these blocks.
4. **Default content = reference content.** Every field's `default_value` is the reference copy, and every `render.php` falls back to that copy when a field is empty (see `blocks/faq/render.php`). A freshly inserted block must look exactly like the reference.
5. **Measure, don't eyeball.** After each change, run the visual diff (section 7). The target is **0.000%** at every width with default content.
6. **Accessibility stays intact.** Keep every `aria-*`, `role`, `id`/`aria-controls` pair, `hidden`, `tabindex`, heading level and the `.mv-skip` link. Generate numbered ids (`cx-tab-1`, `fq-q1` …) from the loop index.

---

## 3. Requirements

- WordPress 6.5+ (tested on 7.2 beta), PHP 8.0+
- **ACF PRO 6.x** (ACF Blocks and the Repeater field are PRO features). The existing site already uses ACF; confirm it is the PRO licence.
- Contact Form 7 5.9+ (tested on 6.x)
- An SMTP plugin on staging and live (for example WP Mail SMTP) so CF7 mail actually arrives

---

## 4. Status: what is already done and verified

The starter theme was installed on a clean WordPress, the landing page pattern inserted on the front page, and compared with the reference:

| Width | Mismatch |
|---|---|
| 1440 | 0.000% |
| 1024 | 0.000% |
| 768  | 0.000% |
| 390  | 0.000% |

Also checked on that install: fullscreen menu (open, Escape, focus trap), hero project picker, services tabs, FAQ accordion, CF7 validation messages, successful send → thank-you state → "Send another message", and no console errors.

| Block | Folder | Reference | State |
|---|---|---|---|
| Site header + menu | `blocks/site-header` | 01-header, 02-menu | Stage 1 (static) |
| Hero + showcase | `blocks/hero` | 03-hero | Stage 1 (static) |
| Services picker | `blocks/services` | 04-services | Stage 1 (static) |
| More ways we can help | `blocks/more-services` | 05-more-services | Stage 1 (static) |
| How we work | `blocks/process` | 06-process | Stage 1 (static) |
| AI case study | `blocks/ai-case-study` | 07-ai | Stage 1 (static) |
| Product spotlight | `blocks/product-spotlight` | 08-product | Stage 1 (static) |
| FAQ | `blocks/faq` | 09-faq | **Done** (ACF fields, worked example) |
| Contact | `blocks/contact` | 10-contact | **Done** (ACF fields + CF7) |
| Site footer | `blocks/site-footer` | 11-footer | Stage 1 (static) |

How the theme is wired:

- `functions.php` registers every `blocks/*/block.json`. Each block.json has an `acf` key (ACF PRO renders it with fields) **and** a core `render` key pointing at the same `render.php`, so the page still renders if ACF is off.
- `mv_field( 'name' )` wraps `get_field()` and returns null without ACF. Use it in all render templates.
- `acf-json/` is the ACF local JSON folder (save and load). Field groups are versioned in the theme. Commit them.
- `templates/front-page.html`: header template part → `<main id="main">` with post content → footer template part.
- `parts/header.html` = `mv/site-header` block, `parts/footer.html` = `mv/site-footer` block.
- `patterns/landing-page.php` inserts all section blocks in order.
- `body` gets the class `mv-page` (the reference's page wrapper), plus a few WordPress-only rules at the end of `assets/css/shell.css` (accent variable, admin bar offset).
- Fonts are self-hosted through `theme.json` (`fontFace`). Do not add Google Fonts.
- `mv_logo( $word_colour, $height )` prints the inline SVG logo from `assets/logo/logo-inline.svg`.
- `assets/js/site.js` holds all front-end behaviour (from `source/js/main.js`, minus the prototype contact form). `blocks/contact/view.js` handles the CF7 thank-you state.

---

## 5. Set up staging

1. Copy `theme/maltavisions` to `wp-content/themes/`, activate it.
2. Install and activate ACF PRO and Contact Form 7. Field groups load automatically from `acf-json` (if ACF shows "Sync available", sync them).
3. **CF7 form:** Contact → Add New → title "Book a call".
   - Form tab: paste `theme/maltavisions/cf7/book-a-call-form.txt` exactly.
   - Mail tab: follow `cf7/mail-template.txt`. Use a From address on the site's own domain.
   - Keep `[checkbox service exclusive …]`: it gives single-choice chips that are optional. (CF7 radio buttons are always required.)
   - The submit is a plain `<button class="ct-btn">` so the arrow icon stays. CF7 handles it.
4. **Front page:** Pages → Add New "Home" → insert the pattern "MaltaVisions landing page" → publish. Settings → Reading → static front page = Home.
5. Select the Contact block → choose the "Book a call" form in the sidebar. (Or set it once in code with `add_filter( 'mv_default_contact_form_id', fn() => 123 );`.)
6. Run the visual diff against staging (section 7). Expect 0.000% before you change anything.

---

## 6. Stage 2: turn each static block into fields

Work one block at a time, in this order: footer → header → hero → services → more-services → process → ai-case-study → product-spotlight. For each block:

1. Open its `render.php` and the matching `source/sections/*.html`.
2. Create a field group `acf-json/group_mv_<block>.json` (location: Block is equal to `mv/<block>`), using `acf-json/group_mv_faq.json` as the template. Key prefix: `field_mv_<block>_`. Set every `default_value` to the reference copy.
3. Replace each hard-coded string with `mv_field()` + a fallback to the same reference string. For repeated items, use a Repeater and a PHP default array (exactly as in `blocks/faq/render.php`).
4. Escape everything: `esc_html()` for text, `esc_attr()` for attributes, `esc_url()` for links, `wp_kses_post()` for rich text. Use Text/Textarea fields (`new_lines: ""`) for single-line copy so no `<p>` or `<br>` sneaks in. Use WYSIWYG (basic toolbar, no media) only where the reference has paragraphs with links.
5. Links: use ACF Link fields (url, title, target). Output `target`/`rel="noopener"` only if set.
6. Run the visual diff. It must still be 0.000% with default content. Then change a field in the editor and check that it updates.

### Fields per block (suggested; keep names short and consistent)

- **site-footer:** Options page "Site settings" (create with `acf_add_options_page`): `footer_blurb`, `contact_email`. Navigate and Legal lists from `wp_nav_menu` locations `primary` and `legal`, printed with the reference markup (see "Menus" below). Year stays dynamic (`date_i18n( 'Y' )`; site.js also updates it).
- **site-header:** Same options page: `header_cta` (link, "Start a project"), `menu_cta` (link), `menu_note` (text), `contact_email`. Menu items from location `primary`, numbered `01, 02 …` from the index.
- **hero:** `eyebrow`, `title` (keep the reference line structure/spans: read the markup and expose each line/span as its own field rather than one big field), `lead`, `primary_cta` (link), `secondary_cta` (link), `projects` (repeater: `title`, `kind`, `role`, `link`, `image` (return ID), `focus` (text, e.g. `38% 0%`), `tint`, `glow` (colour pickers), `glass` (number 0–1), `start` (true/false, which project is shown first)).
  - JS: `site.js` currently has the project list hard-coded (`var P = [...]`, `cur = 2`). Print the data from PHP instead: `<script type="application/json" id="mv-hero-data">{"projects":[…],"start":2}</script>` (via `wp_json_encode`) inside the block, and change site.js to `JSON.parse` it. Keep the same property names.
- **services:** `eyebrow`, `title`, `intro`, `tabs` (repeater: chip label, panel heading, text, bullet list (repeater or textarea, one per line), example/proof line, links). Rebuild the tab/panel ids from the index.
- **more-services:** `eyebrow`, `title`, `items` (repeater: heading, text, link).
- **process:** `eyebrow`, `title`, `steps` (repeater: heading, text), plus the closing line with its links.
- **ai-case-study:** `eyebrow`, `title`, `intro`, `case_title`, `case_text`, `steps` (repeater: label, stage title, stage aria-label). The stage illustrations are markup/CSS: keep them static in the template. JS: `titles`/`labels` arrays in site.js → read from `data-title`/`data-label` on each `.ai-step` button.
- **product-spotlight:** `eyebrow`, `title`, `text`, `image` (ID), `features` (repeater: title, text, zoom (number), origin (text)), links. JS: the `F` array in site.js → read from `data-zoom`, `data-origin`, `data-title`, `data-text` on each `.pd-feat` button.

### Images

Switch theme images to Media Library images in Stage 2 (ACF Image field, return ID), and output them with
`wp_get_attachment_image( $id, 'full', false, array( 'class' => …, 'alt' => …, 'loading' => …, 'fetchpriority' => … ) )`.
- Always pass `loading`/`fetchpriority` explicitly. WordPress otherwise guesses, and it gives `fetchpriority="high"` to the first image in the hero, which is a hidden one. Rule: active hero image `fetchpriority="high"` (no lazy), other hero images `loading="lazy"`, product image `loading="lazy"`.
- Keep `width`/`height` attributes. Add a `sizes` value that matches the layout (hero frame ≈ `(min-width: 900px) 62vw, 100vw`).
- Keep the `aria-hidden` / `is-active` logic exactly as in the reference markup.

### Menus

Do not use the default `wp_nav_menu()` markup. Get the items with `wp_get_nav_menu_items()` for the menu at the `primary`/`legal` location and print the reference markup yourself (`<li><a><span class="mv-menu-num">01</span><span class="mv-menu-label">Work</span></a></li>` in the menu; plain links in the footer). Add `aria-current="page"` to the current item.

---

## 7. Pixel-perfect QA

```bash
cd tools
npm install                  # pixelmatch, pngjs, playwright
npx playwright install chromium
node visual-diff.mjs https://staging.example.com/ ../reference/landing-page-standalone.html
```

- Run it **logged out** (the admin bar shifts everything) and with caching/minify plugins either off or already configured. It screenshots both pages at 1440/1024/768/390 (reduced motion, fonts loaded, images decoded), writes `tools/out/<width>-{ref,wp,diff}.png`, and prints the mismatch. Exit code 1 if any width is above 0.05%.
- Red pixels in `*-diff.png` show exactly where WordPress differs. Fix the cause (extra wrapper margins, `<p>` from wpautop, a missing class, a different image size), never by changing the reference CSS.
- Also check by hand: menu open on desktop and mobile (compare with `reference/screenshots/menu-open-*.png`), each services tab, each AI step, each product feature, FAQ open/close, and the form's error and thank-you states.
- Performance: optimisation plugins must not reorder or inline CSS in a way that changes the cascade order (tokens → shell → block styles). `site.js` is already `defer`.

---

## 8. Things that are easy to get wrong (already handled, don't undo)

- `.mv-page` is a class on `<body>`, and `--mv-accent` is set in `shell.css` (the reference sets it inline on a wrapper div).
- WordPress's own block-theme skip link is removed (`functions.php`). The design's `.mv-skip` link is in the header block.
- CF7: its CSS is disabled and `wpcf7_autop_or_not` is off, so there are no `<p>`/`<br>` and no clashing styles. `blocks/contact/style.css` ends with an adapter that maps CF7's markup (`.wpcf7-list-item`, `.wpcf7-not-valid-tip`, `.wpcf7-response-output`) to the reference look. The thank-you panel appears on the `wpcf7mailsent` event.
- In the block editor, ACF previews use the same CSS (`add_editor_style` + block styles), but front-end scripts don't run there. Blocks therefore show their default state (first tab, first FAQ open). That's expected.
- Use `mv_field()`, not `get_field()`, so templates don't fatal if ACF is ever deactivated.

---

## 9. Definition of done

- [ ] Visual diff 0.000% at 1440, 1024, 768, 390 with default content (logged out)
- [ ] Every block's copy, links and images editable in Gutenberg; defaults equal the reference
- [ ] Header/footer menus managed in Appearance → Menus (or the Navigation screen); CTAs and email in "Site settings"
- [ ] CF7 sends to the right inbox (SMTP), Reply-To is the visitor, spam protection on (Akismet or reCAPTCHA v3/Turnstile)
- [ ] Keyboard: skip link, menu (Tab trap, Escape returns focus), hero picker (arrow keys), tabs (arrow keys), FAQ, form, all with visible focus
- [ ] No PHP notices with `WP_DEBUG` on; no console errors
- [ ] Lighthouse mobile: Performance ≥ 90, Accessibility 100, Best Practices ≥ 95, SEO ≥ 95
- [ ] `acf-json` committed; no field groups that exist only in the database
- [ ] Before going live: remove `<meta name="robots" content="noindex">` if your staging setup adds it, set the real page title/description (SEO plugin), add the favicon (`assets/logo/maltavisions-icon-dark.svg` or a PNG export) under Settings → General → Site Icon
