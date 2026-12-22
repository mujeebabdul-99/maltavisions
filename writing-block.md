# MaltaVisions — Complete WordPress to Astro Migration Project

## 1. Project Overview

We are planning to migrate the existing MaltaVisions website from a traditional WordPress frontend to a modern Astro-based frontend while retaining WordPress as our Headless CMS.

**Existing staging website:** https://staging4.maltavisions.com/

**Expected production website:** https://maltavisions.com/

**Project objective:**

Rebuild the existing MaltaVisions website using Astro, React and TypeScript, with a strong focus on:

- Excellent website performance.
- SEO preservation and improvement.
- Maintainable and reusable frontend architecture.
- Easy content management through the existing WordPress Gutenberg editor.
- Minimal unnecessary JavaScript.
- Responsive and accessible user experience.
- Automated content synchronization and deployment.
- A scalable architecture that can eventually be reused for other agency websites.

We do not want to abandon WordPress or its content-management capabilities. WordPress will remain responsible for managing website content, while Astro will handle the complete public-facing frontend.

This is a migration and frontend architecture improvement, not an unnecessary redesign. Preserve the existing website's identity, content, functionality, branding and user experience unless improvements are technically necessary or explicitly approved.

---

# 2. Architecture Decisions — Already Finalized

These decisions are locked. Do not reconsider or replace them without identifying a genuine technical blocker and explaining the reason.

### A. WordPress as Headless CMS

Keep the existing WordPress installation as the backend.

Continue using:

- WordPress admin dashboard.
- Gutenberg block editor.
- Existing pages and posts.
- Existing media library.
- Existing menus/navigation.
- Existing content structures.
- Existing custom post types, if any.
- Existing taxonomies and relationships.
- Existing publishing workflow.

We are NOT using ACF.

We are NOT using Yoast, Rank Math or another dedicated SEO plugin.

Do not introduce these plugins as part of the migration.

Inspect the existing WordPress installation to understand how content is structured and exposed.

Use the WordPress REST API as the primary content integration method.

Consider WPGraphQL only if the existing data relationships, querying requirements or performance characteristics provide a clear technical justification.

### B. Astro + React + TypeScript

Astro will be the primary frontend framework.

React will be used selectively for interactive components.

Responsibilities:

**Astro:**
- Page routing.
- Layouts and templates.
- Static site generation.
- Server-side rendering where necessary.
- WordPress content fetching.
- SEO implementation.
- Metadata management.
- Sitemap generation.
- Image handling.
- Overall page rendering.

**React:**
- Interactive portfolio filtering where appropriate.
- Carousels and sliders.
- Complex navigation interactions when needed.
- Interactive selectors.
- Other components that genuinely require client-side state.

Use React only when it adds value.

Do not build every section as a React component or hydrate the entire website unnecessarily.

Prefer Astro components, semantic HTML, CSS and lightweight JavaScript for ordinary website sections and interactions.

Use TypeScript for project code and maintain clear component interfaces.

### C. Rendering Strategy

Use static site generation (SSG) as the default rendering strategy.

Most MaltaVisions pages are content-driven, so they should be pre-rendered into HTML.

Use server-side rendering or other on-demand rendering only where there is a genuine requirement, such as:
- Secure unpublished content previews.
- Dynamic user-specific functionality.
- Server-side form processing, where appropriate.
- Other features requiring runtime execution.

Do not introduce an unnecessary Node.js runtime for ordinary public-facing pages.

The final deployment architecture should be determined after inspecting the current hosting environment and project requirements.

### D. Custom SEO Implementation

Implement our own SEO system in Astro.

SEO functionality must not depend on Yoast or Rank Math.

Preserve all existing metadata and indexing behaviour discovered during the initial audit.

Implement:

- SEO titles.
- Meta descriptions.
- Canonical URLs.
- Open Graph metadata.
- Social sharing metadata.
- Robots directives.
- XML sitemap.
- Robots.txt.
- Structured data.
- Organization schema.
- Article/BlogPosting schema where relevant.
- BreadcrumbList where applicable.
- Appropriate page-type metadata.

Where no existing SEO metadata is available, introduce sensible fallback generation.

We also need an editorial solution for managing individual page SEO titles and descriptions through WordPress.

Prefer a lightweight, first-party WordPress integration if custom editorial fields are required. It must not introduce dependency on an SEO plugin or ACF.

For example, evaluate a small custom Gutenberg sidebar or native WordPress metadata integration using REST-visible registered post meta.

Do not sacrifice editorial usability to achieve the headless architecture.

### E. Hosting and Deployment

Prefer a static hosting architecture with CDN delivery.

Use:
- GitHub for version control.
- Automated CI/CD.
- Automated Astro builds.
- Staging deployment.
- Production deployment after approval.

The WordPress backend must remain available to editors.

Do not change DNS, production hosting, production WordPress configuration or existing live website files without explicit approval.

---

# 3. Understanding the Existing Website

Before making architectural decisions, inspect the actual staging website:

https://staging4.maltavisions.com/

Do not rely exclusively on the homepage.

Review all important pages, their content, interactions, assets and page structures.

The known public website areas include:

### Homepage

Currently includes content such as:

- Hero section.
- Main CTA.
- Selected work.
- Services overview.
- Working process.
- AI-related showcase.
- Product showcase.
- FAQ.
- Contact CTA.
- Header and footer.

Verify the actual current sections and their order.

### Work / Portfolio

Existing archive URL:

`/portfolios/`

Individual portfolio pages use URLs similar to:

`/portfolio/project-slug/`

The website was previously observed to contain approximately 19 portfolio projects, including website and plugin projects.

Do not hardcode this count. Fetch and verify the current WordPress content.

Existing functionality includes:
- Portfolio listing.
- Project cards.
- Website/plugin categorization.
- Category filters.
- Project thumbnails.
- Individual project detail pages.
- Project descriptions.
- Technologies and services information.
- External project links.

### Services

Existing URL:

`/our-services/`

Inspect its complete content, service sections, CTAs, illustrations, cards and interactive elements.

### About

Existing URL:

`/about/`

Inspect:
- Company information.
- Team profiles.
- CEO information.
- Company statistics.
- Images.
- External profiles.
- Other content sections.

### Contact

Inspect the existing contact experience.

Known fields include:
- Name.
- Email.
- Website URL, where applicable.
- Project type.
- Project description.

Verify the actual form implementation, submission endpoint, email notifications, validation, spam protection and success/error messages.

Do not assume the current form is working correctly just because it is visible.

### Legal Pages

Inspect privacy policy, terms and any other existing legal pages.

### Important URL preservation requirement

Preserve existing URL structures wherever possible.

Examples:

- `/`
- `/about/`
- `/our-services/`
- `/portfolios/`
- `/portfolio/project-slug/`

Do not arbitrarily rename, pluralize or restructure existing URLs.

Build a complete URL inventory during the audit.

---

# 4. Phase 1 — Technical Discovery and Existing Website Audit

This is the first task.

Do not start implementing the new website until this audit is complete.

Inspect the following:

## A. WordPress Codebase

Identify:

- WordPress version.
- PHP version.
- Active theme.
- Child theme, if any.
- Active plugins.
- Custom plugins.
- Custom PHP functionality.
- Custom JavaScript.
- Custom CSS.
- Existing functions and hooks.
- Custom post types.
- Custom taxonomies.
- Registered REST API endpoints.
- Gutenberg-specific customizations.
- Existing shortcodes.
- Custom Gutenberg blocks.
- Theme templates and template parts.

Do not assume the active WordPress theme is responsible for all frontend functionality.

Identify whether any important functionality is being provided by plugins, custom code or theme-level logic.

## B. Gutenberg Content Audit

This is one of the most important parts of the project.

The website is based on Gutenberg blocks rather than Elementor, Divi or ACF-driven layouts.

Inspect how the existing pages are built.

Identify:
- Core Gutenberg blocks.
- Custom Gutenberg blocks.
- Reusable blocks.
- Synced patterns.
- Unsynced patterns.
- Nested blocks.
- Columns and groups.
- Cover blocks.
- Buttons.
- Image galleries.
- Embeds.
- Custom HTML blocks.
- Shortcodes.
- Dynamic blocks.
- Any plugin-provided blocks.

Create an inventory of the actual blocks used on each important page.

Determine whether block content is available through the unauthenticated WordPress REST API or requires authenticated requests.

Investigate:
- `content.rendered`
- `content.raw`
- Block serialization.
- Server-rendered dynamic blocks.
- `parse_blocks()` where appropriate.
- Reusable block references.
- Synced pattern content.

Do not assume all Gutenberg blocks can be recreated merely by fetching JSON through the REST API.

Document any blocks that rely on PHP rendering, plugins or theme-specific styles.

## C. Existing Content Model

Identify how all content is stored.

For example:

- Standard WordPress pages.
- Posts.
- Portfolio custom post type, if present.
- Portfolio categories or taxonomies.
- Navigation menus.
- Team member information.
- Homepage settings.
- Any other structured content.

Determine which content should come directly from WordPress and which content is part of the frontend design system.

Do not create duplicate hardcoded content when an existing WordPress source already exists.

## D. WordPress REST API Audit

Inspect existing endpoints.

Evaluate:
- Pages endpoint.
- Posts endpoint.
- Custom post type endpoints.
- Taxonomy endpoints.
- Media endpoints.
- Navigation/menu endpoints.
- Custom endpoints.
- Pagination.
- Featured image relationships.
- Embedded content.
- Rendered content.
- Authentication requirements.

Use pagination properly. WordPress REST API collection requests should not assume that all records can be retrieved in a single request.

WordPress generally limits `per_page` to 100.

Handle:
- API failures.
- Missing fields.
- Empty content.
- Missing images.
- Invalid slugs.
- Rate limits or hosting restrictions.
- Cache behaviour.

Do not expose WordPress credentials, application passwords or private API secrets in browser JavaScript or publicly generated frontend assets.

## E. Existing SEO and HTML Audit

We are not using a dedicated SEO plugin.

Inspect the currently generated website HTML and WordPress code to determine whether metadata is being generated through:

- Theme code.
- WordPress core.
- Custom functions.
- Manual HTML.
- Other plugins or scripts.

Identify existing:
- Title tags.
- Meta descriptions.
- Canonical tags.
- Open Graph tags.
- Robots directives.
- Structured data.
- XML sitemap.
- Robots.txt.
- Breadcrumbs.
- Image alt attributes.
- Internal linking patterns.

Do not assume there is no SEO implementation simply because there is no SEO plugin.

Document the existing behaviour before replacing anything.

## F. Existing Integrations

Identify:

- Contact form implementation.
- Email services.
- Analytics.
- Google Tag Manager.
- Meta Pixel.
- Other advertising pixels.
- Chat widgets.
- Third-party APIs.
- External fonts.
- Embedded content.
- Any other tracking or marketing integrations.

Check whether scripts are duplicated or loaded unnecessarily.

## G. Existing Performance Baseline

Record the current performance of the WordPress website before migration.

Evaluate:
- Mobile Lighthouse score.
- Desktop Lighthouse score.
- LCP.
- INP.
- CLS.
- Total JavaScript.
- Total CSS.
- Image sizes.
- Font loading.
- Third-party scripts.
- Network requests.
- Page weight.
- Caching.
- Current CDN behaviour.

Use consistent testing conditions so the old and new implementations can be compared fairly.

---

# 5. Phase 2 — Gutenberg Integration Architecture

This is a critical architectural decision.

We want to retain Gutenberg as the content editor while replacing WordPress's frontend rendering with Astro.

Do not blindly convert every Gutenberg block into a React component.

Evaluate a hybrid rendering strategy.

## Preferred rendering approach

### A. Standard Gutenberg blocks

For standard blocks, investigate whether WordPress's existing server-rendered HTML through `content.rendered` provides the required output.

Where possible:
- Fetch the rendered HTML.
- Preserve the original block content.
- Preserve appropriate Gutenberg classes.
- Implement the corresponding frontend styles.
- Ensure responsive output.
- Ensure the resulting HTML is valid and accessible.

Do not create unnecessary React components for ordinary paragraphs, headings, images, lists and buttons.

### B. Custom Gutenberg Blocks

Identify all custom blocks and determine their dependencies.

For each custom block, document:

- Block name.
- Block attributes.
- Stored content structure.
- Existing output.
- PHP rendering dependencies.
- JavaScript dependencies.
- Styling dependencies.
- Frontend migration strategy.

For important interactive blocks, recreate their functionality using reusable Astro or React components.

### C. Dynamic Blocks

Some Gutenberg blocks are dynamically rendered through PHP.

Do not assume that their serialized block markup contains their complete frontend output.

Evaluate the best method:
- Existing WordPress rendered HTML.
- Dedicated WordPress REST endpoint.
- WordPress block rendering endpoint.
- A lightweight custom integration plugin.
- Reimplementation as a frontend component.

Prefer reusing the existing WordPress rendering when it is reliable and consistent.

### D. Reusable Blocks and Synced Patterns

Check how reusable content is stored and referenced.

Ensure that changes to a synced Gutenberg pattern are reflected in the Astro frontend after the next content refresh/build.

### E. Content Sanitization

Be careful when rendering WordPress HTML inside Astro.

Do not blindly inject arbitrary raw API content.

Use a suitable sanitization strategy that preserves legitimate Gutenberg output and embeds while preventing unsafe HTML or script injection.

Avoid unnecessarily stripping legitimate content, formatting or required attributes.

Document any HTML transformation or sanitization rules.

---

# 6. Phase 3 — Proposed Astro Project Architecture

Create a clean, scalable project structure.

Use this as a conceptual starting point, not a rigid structure that must be copied without investigation.

```text
maltavisions-astro/
│
├── public/
│   ├── favicon.svg
│   ├── robots.txt
│   └── assets/
│
├── src/
│   ├── assets/
│   │
│   ├── components/
│   │   ├── common/
│   │   │   ├── Header.astro
│   │   │   ├── Footer.astro
│   │   │   ├── Navigation.astro
│   │   │   └── Button.astro
│   │   │
│   │   ├── homepage/
│   │   ├── services/
│   │   ├── portfolio/
│   │   ├── about/
│   │   └── contact/
│   │
│   ├── layouts/
│   │   └── MainLayout.astro
│   │
│   ├── pages/
│   │   ├── index.astro
│   │   ├── about.astro
│   │   ├── our-services.astro
│   │   ├── contact.astro
│   │   ├── portfolios/
│   │   │   └── index.astro
│   │   ├── portfolio/
│   │   │   └── [slug].astro
│   │   └── other-required-pages/
│   │
│   ├── lib/
│   │   ├── wordpress/
│   │   │   ├── client.ts
│   │   │   ├── pages.ts
│   │   │   ├── posts.ts
│   │   │   ├── portfolios.ts
│   │   │   ├── media.ts
│   │   │   └── menus.ts
│   │   │
│   │   ├── seo/
│   │   │   ├── metadata.ts
│   │   │   └── schema.ts
│   │   │
│   │   └── utils/
│   │
│   ├── styles/
│   │   ├── global.css
│   │   └── variables.css
│   │
│   └── types/
│       └── wordpress.ts
│
├── tests/
│
├── astro.config.mjs
├── package.json
├── tsconfig.json
└── README.md
```

Adapt the project structure after inspecting the actual requirements.

Keep data fetching separate from visual components.

Avoid:
- Duplicated API requests.
- Hardcoded WordPress content.
- Giant components.
- Unnecessary React usage.
- Unmanaged global state.
- Unnecessary packages.
- Duplicate styling systems.
- Unclear naming conventions.

Create reusable components and TypeScript interfaces.

---

# 7. Phase 4 — WordPress Data Integration

Build a reusable WordPress API integration layer.

Use environment variables for configuration.

Example:

```env
WORDPRESS_API_URL=
PUBLIC_SITE_URL=
WORDPRESS_PREVIEW_SECRET=
```

Do not hardcode staging or production API URLs throughout the codebase.

The integration layer must support:

- Pages.
- Posts, if required.
- Portfolio content.
- Categories and taxonomies.
- Featured images.
- Media.
- Menus.
- Navigation.
- Pagination.
- Embedded media.
- Gutenberg-rendered content.

## Portfolio integration

The portfolio section is particularly important.

Verify the actual WordPress post type and taxonomy names before implementing API calls.

Preserve the existing URL structure:

```text
/portfolios/
/portfolio/[slug]/
```

The archive must display the current WordPress portfolio content.

The individual detail template should dynamically render each project.

Use appropriate data fields discovered during the audit.

Do not make assumptions about custom fields or ACF.

## Images

Use WordPress media as the original content source.

Inspect:
- Featured image URLs.
- Image sizes.
- Responsive image metadata.
- Image alt text.
- Captions.
- Image galleries.
- Embedded images.

Use Astro's image optimization where possible.

Support remote image optimization through an appropriate integration or image service if necessary.

Do not assume that images referenced through an external WordPress URL are automatically optimized by Astro.

Optimize the critical LCP image and use appropriate lazy loading for images below the fold.

Avoid layout shifts by supplying image dimensions or aspect ratios.

## Content publishing and rebuilding

A published WordPress change must eventually appear on the Astro website.

Design an automated workflow:

1. Editor publishes or updates content in WordPress.
2. WordPress triggers a secure webhook.
3. The webhook starts the appropriate Astro deployment/build process.
4. Astro fetches the updated content.
5. The new static website is deployed.
6. CDN caches are refreshed where necessary.

Handle:
- New content.
- Updated content.
- Deleted content.
- Updated featured images.
- Changed slugs.
- Updated navigation.
- Updated reusable patterns.
- Draft content.
- Failed deployments.

Avoid triggering unnecessary full builds for irrelevant WordPress changes.

Investigate whether the hosting/build platform supports incremental builds. Do not assume that it does.

Implement webhook authentication, event validation and basic retry/error handling.

---

# 8. Phase 5 — Editorial Content Management

Content editors must continue using the existing Gutenberg interface.

This is a firm requirement.

A content editor should be able to:

- Update homepage content.
- Change headings and paragraphs.
- Replace images.
- Update project details.
- Publish portfolio projects.
- Update service descriptions.
- Update About page content.
- Add or update FAQ entries.
- Manage navigation where supported.
- Publish and update ordinary WordPress pages.

Do not require developers to change frontend code for ordinary content updates.

Where the existing Gutenberg structure is suitable, reuse it.

Where the current frontend requires structured data that cannot be conveniently managed through existing Gutenberg content, propose the simplest WordPress-native editorial solution.

Do not introduce ACF.

Do not introduce a third-party page builder.

Do not unnecessarily rebuild the existing editorial workflow.

---

# 9. Phase 6 — Custom SEO Implementation

Build reusable SEO functionality.

Create a consistent SEO component that can generate page-specific metadata.

For every page, support:

- Title.
- Description.
- Canonical URL.
- Index/noindex directives.
- Open Graph title.
- Open Graph description.
- Open Graph image.
- Social metadata.

Use sensible fallbacks when page-specific metadata is not available.

However, ensure editors have a way to update metadata in WordPress without requiring code changes.

Evaluate registering appropriate WordPress post metadata and exposing it through REST.

If needed, create a small custom Gutenberg sidebar for SEO title, description, social image and indexability controls.

This should be a minimal first-party integration, not a complete SEO plugin.

## Structured data

Generate relevant structured data based on page type.

Potential types include:

- Organization.
- WebSite.
- Service, where appropriate.
- Article/BlogPosting, where appropriate.
- BreadcrumbList.
- Other genuinely relevant schema.

Do not generate irrelevant schema simply to increase the number of structured-data types.

Avoid duplicate structured data.

Do not claim ratings, reviews, awards or business details that cannot be verified from existing content.

## Sitemap

Generate a valid XML sitemap.

Ensure it includes:
- Public indexable pages.
- Published portfolio pages.
- Other relevant published content.

Exclude:
- Drafts.
- Previews.
- Noindex pages.
- Staging-only URLs.
- Invalid or duplicate routes.

Preserve appropriate canonical URLs.

## Redirects

Preserve existing URLs wherever possible.

Where URL changes are necessary, implement real HTTP 301 redirects at the hosting or server level.

Do not depend on a meta refresh for SEO-critical redirects.

Build a redirect mapping report for any changed or removed URLs.

## Staging protection

The staging website must not accidentally become indexed as a second version of production.

Implement and verify appropriate staging protection.

Use an environment-specific setting for:
- Canonical origin.
- Robots directives.
- Sitemap availability.
- Analytics where appropriate.

Do not accidentally launch production with staging noindex settings.

---

# 10. Phase 7 — Performance Strategy

Performance is a primary reason for choosing Astro.

We want an HTML-first frontend with minimal client-side JavaScript.

Follow these rules:

### HTML
- Generate static HTML for standard pages.
- Keep content accessible without JavaScript.
- Use semantic HTML.
- Avoid client-side rendering for ordinary text and images.

### React
- Load React components only when necessary.
- Use the correct Astro hydration directive.
- Prefer `client:visible` for non-critical components that are only required when visible.
- Use `client:idle` for appropriate non-critical interactions.
- Use `client:load` only where immediate interaction is necessary.

Do not automatically assign a hydration directive to every component.

### CSS
- Reuse consistent styles.
- Remove unused styles.
- Avoid unnecessarily large CSS frameworks.
- Use responsive layouts.
- Avoid layout shifts.
- Maintain consistent typography and spacing.

### Images
- Use optimized formats.
- Serve appropriate image dimensions.
- Avoid loading oversized images.
- Use responsive image output.
- Prioritize the LCP image.
- Lazy-load appropriate below-the-fold assets.
- Avoid lazy-loading the main hero/LCP image.

### Fonts
- Audit existing fonts and weights.
- Prefer optimized WOFF2 files.
- Self-host where appropriate.
- Avoid loading unnecessary font weights.
- Configure font-display correctly.
- Prevent unnecessary layout shifts.

### Third-party scripts
Audit analytics, GTM, Meta Pixel, chat widgets and other third-party integrations.

Avoid duplicate tracking.

Delay non-critical scripts appropriately without breaking consent or analytics requirements.

## Performance acceptance targets

Use the following as targets for representative pages:

| Metric | Target |
|---|---:|
| LCP | <= 2.5 seconds |
| INP | < 200 ms |
| CLS | <= 0.1 |

Also compare:
- Total JavaScript.
- Total CSS.
- Total page weight.
- Number of network requests.
- Image transfer size.
- Lighthouse performance.
- Actual field performance when available.

These are targets, not guaranteed outcomes.

Do not optimize only for a high Lighthouse score while sacrificing real website functionality.

---

# 11. Phase 8 — Interactive Components

Preserve the existing website interactions.

First inspect how each component currently works.

Potential components include:

- Header navigation.
- Mobile navigation.
- Portfolio category filters.
- Project carousel.
- Service selector.
- FAQ accordion.
- Contact form.
- CTA interactions.
- Animations.
- Sliders.
- Any other interactive elements identified during discovery.

Use Astro components and CSS when appropriate.

Use React for interactions that benefit from component state or more complex client-side behaviour.

For React components:
- Keep props typed.
- Avoid unnecessary dependencies.
- Ensure accessibility.
- Support keyboard interactions.
- Include appropriate loading and error states.
- Avoid hydration mismatches.
- Avoid creating a global application state unnecessarily.

The website should remain usable with JavaScript disabled wherever the interaction is not essential.

---

# 12. Phase 9 — Contact Form and Backend Functionality

The existing contact form is business-critical.

Inspect the current WordPress form implementation before replacing it.

Identify:
- Current backend/plugin.
- Submission endpoint.
- Email delivery.
- Validation.
- Spam protection.
- File uploads, if applicable.
- Confirmation messages.
- Error handling.
- Email notification templates.
- CRM integrations, if any.

Preserve the existing functionality.

If the existing WordPress form backend can be safely reused, prefer that over rebuilding the entire system.

If a new endpoint is required, implement it securely.

Consider:
- Server-side validation.
- CSRF protection where applicable.
- Rate limiting.
- Honeypot or CAPTCHA where appropriate.
- Email delivery reliability.
- Server-side spam protection.
- Privacy requirements.
- Safe handling of submitted data.

Do not place secret API keys in frontend code.

Provide clear success and failure messages.

Test actual form submissions and email delivery.

---

# 13. Phase 10 — Design and Frontend Implementation

We are migrating the existing MaltaVisions website, not designing a completely new brand.

Use the current staging website as the source of truth for:

- Visual identity.
- Colors.
- Typography.
- Layout.
- Spacing.
- Component appearance.
- Images.
- Animation.
- Responsive behaviour.
- Content hierarchy.
- Navigation.
- Buttons.
- Cards.
- Overall user experience.

Audit every major page at desktop, tablet and mobile sizes.

Create a basic design system containing:
- Colors.
- Typography.
- Spacing.
- Breakpoints.
- Container widths.
- Buttons.
- Links.
- Cards.
- Section layouts.
- Form elements.

Build reusable components rather than writing page-specific duplicated code.

Preserve the current branding and visual consistency.

Do not introduce a new UI framework or completely different visual style without justification.

If a current design pattern creates a genuine performance, usability or accessibility issue, document the problem and recommend an improvement.

Do not silently remove existing sections or functionality.

---

# 14. Phase 11 — Accessibility

Treat accessibility as part of implementation.

Requirements:
- Semantic HTML.
- Correct heading hierarchy.
- Descriptive image alt text.
- Accessible form labels.
- Keyboard navigation.
- Visible focus states.
- Appropriate contrast.
- Accessible accordions and menus.
- Screen-reader-friendly buttons.
- Meaningful link labels.
- Reduced-motion support.
- Correct ARIA usage where necessary.

Use WCAG 2.2 AA as the target.

Do not use ARIA unnecessarily when native HTML provides the correct semantics.

---

# 15. Phase 12 — Testing and Quality Assurance

Do not consider the migration finished simply because the homepage visually works.

Create a proper QA process.

## A. Page Testing

Verify:
- Homepage.
- About.
- Services.
- Portfolio archive.
- Every individual portfolio page.
- Contact.
- Privacy policy.
- Terms and other legal pages.
- Any other indexed URLs discovered during the audit.

## B. Functional Testing

Verify:
- Header navigation.
- Footer links.
- Mobile menu.
- Portfolio filters.
- Carousels.
- FAQ interactions.
- Forms.
- CTA buttons.
- External links.
- Images.
- Embeds.
- Responsive layouts.

## C. SEO Testing

Compare old and new:
- URLs.
- Page titles.
- Meta descriptions.
- Canonical tags.
- Robots tags.
- Open Graph data.
- Structured data.
- Headings.
- Internal links.
- Image alt attributes.
- Sitemap entries.

Verify:
- No unexpected noindex directives.
- No staging URLs in production metadata.
- No broken redirects.
- No accidental duplicate pages.
- No broken canonical URLs.

## D. Performance Testing

Test representative pages on mobile and desktop.

Use:
- Lighthouse.
- PageSpeed Insights.
- WebPageTest where useful.
- Chrome DevTools.
- Search Console after production deployment.

Compare the results with the original WordPress baseline.

## E. Automated Testing

Evaluate appropriate tools such as:
- Playwright for browser-based testing.
- Vitest for relevant unit tests.
- TypeScript checks.
- Astro build validation.
- Link validation.
- HTML and accessibility checks.

Use the smallest reasonable testing setup.

Do not add dependencies without a clear reason.

## F. Content Parity

Verify that all existing published content appears correctly.

Check:
- Content text.
- Formatting.
- Images.
- Galleries.
- Project descriptions.
- Links.
- Navigation.
- Embedded media.
- Gutenberg-specific content.

Identify content that cannot be reproduced accurately and report it before release.

---

# 16. Phase 13 — GitHub and Deployment Workflow

Establish a predictable development workflow.

Suggested process:

1. Developers work on feature branches.
2. Changes are committed to GitHub.
3. Pull requests receive review.
4. Automated checks run.
5. Approved changes deploy to staging.
6. QA verifies the staging website.
7. Production deployment occurs only after approval.

The publishing workflow should be separate from ordinary code deployments where possible.

WordPress content updates should trigger the appropriate content rebuild.

Use environment variables for:
- WordPress API origin.
- Public website origin.
- Deployment credentials.
- Webhook secrets.
- Preview secrets.
- Other required environment-specific values.

Never commit secrets to GitHub.

## Production safety

The existing production website must remain untouched during the migration development phase.

The existing staging website must also be treated carefully.

Do not overwrite or delete its WordPress files, database or content.

Build the Astro implementation in a separate project/repository or isolated development environment.

The first deployment should be to an isolated Astro preview/staging environment.

Do not change DNS or production routing until migration approval.

Keep rollback options available.

---

# 17. Development Execution Methodology

Do not attempt to implement the entire migration in one large operation.

Follow these phases in order.

## Phase A — Discovery

Inspect the codebase, WordPress admin architecture (where access is available), staging website, Gutenberg content, APIs and integrations.

Produce:
1. Technical inventory.
2. Page and URL inventory.
3. Gutenberg block inventory.
4. WordPress API assessment.
5. Plugin and integration dependency report.
6. SEO audit.
7. Performance baseline.
8. Risk assessment.

Do not modify the website in this phase.

## Phase B — Architecture Proposal

Based on real findings, produce:
1. Proposed Astro architecture.
2. React component strategy.
3. Gutenberg rendering strategy.
4. WordPress API integration strategy.
5. Content publishing workflow.
6. Custom SEO architecture.
7. Hosting and deployment plan.
8. Security considerations.
9. Testing strategy.

Highlight any decisions that still require approval.

Do not start large-scale implementation until the architecture is reviewed.

## Phase C — Proof of Concept

Implement a limited proof of concept covering:

1. Homepage.
2. Portfolio archive.
3. One individual portfolio page.

Demonstrate:
- WordPress API integration.
- Gutenberg content preservation.
- Static generation.
- Responsive design.
- SEO metadata.
- Image optimization.
- Required interactions.
- Staging deployment.

Compare the proof of concept against the existing website.

## Phase D — Full Implementation

Once the proof of concept is accepted:

- Build remaining pages.
- Complete reusable components.
- Complete portfolio integration.
- Complete the content management workflow.
- Complete forms and integrations.
- Implement custom SEO.
- Implement publishing automation.
- Complete accessibility and responsive work.

## Phase E — QA and Release Preparation

Complete all functional, visual, performance and SEO testing.

Prepare a migration report with outstanding issues and approval requirements.

## Phase F — Production Migration

Only after explicit approval:

- Final content synchronization.
- Backup.
- Deployment.
- Redirect verification.
- DNS/routing changes, if required.
- Production validation.
- Search Console verification.
- Monitoring.
- Rollback readiness.

---

# 18. Important Engineering Rules

These rules must be followed throughout the project.

1. Never invent file paths, existing plugins, WordPress fields, API endpoints or post type names. Inspect first.

2. Never assume ACF exists. We are not using ACF.

3. Never add Yoast, Rank Math or other SEO plugins. We are building our own SEO system.

4. Never replace Gutenberg with another page builder.

5. Never rebuild all Gutenberg blocks as React components without proving that this is necessary.

6. Never hydrate the entire website unnecessarily.

7. Never hardcode content that should be fetched from WordPress.

8. Never expose WordPress credentials or private API keys in client-side code.

9. Never change production configuration or DNS without explicit approval.

10. Never delete or overwrite existing WordPress content, media or configuration.

11. Never remove existing website functionality merely because implementing it in Astro is difficult.

12. Never assume an external API or integration works. Test it.

13. Never assume all Gutenberg blocks are static. Inspect dynamic rendering requirements.

14. Never claim performance improvements without comparing actual measurements.

15. Never introduce dependencies without explaining their purpose.

16. Keep the project maintainable and document non-obvious decisions.

17. Maintain a clear separation between CMS content, frontend presentation and interactive functionality.

18. Prefer proven, simple solutions over unnecessary abstractions.

19. Validate every important URL and page type.

20. Report blockers honestly rather than implementing an unreliable workaround.

---

# 19. Required Final Deliverables

At the end of the migration, we should have:

### Architecture
- Astro + React + TypeScript frontend.
- Headless WordPress integration.
- Reusable frontend components.
- Documented content model.
- Documented Gutenberg rendering strategy.

### Content Management
- Existing Gutenberg workflow preserved.
- WordPress REST API integration.
- Content publishing webhooks.
- Editorial SEO controls.
- Secure content previews.

### SEO
- Complete custom SEO implementation.
- Metadata parity.
- Structured data.
- XML sitemap.
- Robots.txt.
- Canonical management.
- Redirect mapping.

### Performance
- Static-first architecture.
- Optimized images and fonts.
- Minimal necessary JavaScript.
- Performance test reports.

### Functionality
- All existing important interactions.
- Portfolio filtering.
- Responsive navigation.
- Working contact form.
- Preserved integrations.

### Engineering
- Clean GitHub repository.
- Environment configuration.
- Build and deployment pipeline.
- Automated tests.
- README.
- Deployment documentation.
- WordPress integration documentation.
- Maintenance documentation.

### Migration Reporting
- Old vs new URL comparison.
- Old vs new performance comparison.
- SEO validation.
- Outstanding issues.
- Rollback procedure.

---

# 20. How I Expect You to Work as the Development Assistant

Act as a senior full-stack architect specializing in Astro, React, TypeScript, WordPress headless CMS and performance-focused website migrations.

Think critically before implementing.

Do not simply agree with every assumption. Identify technical weaknesses and suggest better alternatives when needed.

For every significant architectural decision:

- Explain what you recommend.
- Explain why.
- Identify alternatives.
- Explain disadvantages and risks.
- Consider development effort.
- Consider ongoing maintenance.
- Consider editor usability.
- Consider SEO and performance implications.

When inspecting the codebase:

- Read existing files before modifying them.
- Reuse existing assets and functionality where appropriate.
- Do not assume that a file is unused without checking references.
- Avoid unnecessary restructuring.
- Avoid breaking existing workflows.

When implementing:

- Work in small, reviewable phases.
- Keep code clean and readable.
- Use TypeScript appropriately.
- Handle API failures.
- Handle missing content.
- Add sensible error states.
- Validate changes.
- Keep documentation updated.

Do not start making large code changes immediately.

First understand what already exists.

---

# 21. Your First Task — Start With Discovery Only

Begin by inspecting the currently available project files and repository.

Then investigate the existing staging website:

https://staging4.maltavisions.com/

If browser, WordPress admin or terminal access is available, use it to validate actual implementation details rather than guessing.

If an access credential or integration is missing, clearly identify what cannot be inspected. Never invent findings.

Your first response must contain the following:

**A. Existing Website Understanding**
- Website structure.
- Important pages.
- Existing functionality.
- Content organization.

**B. WordPress Technical Findings**
- Theme.
- Plugins.
- Custom code.
- Gutenberg blocks.
- Content types.
- APIs.
- Integrations.

**C. Migration Feasibility**
- What can be reused.
- What must be recreated.
- What needs custom development.

**D. Proposed Architecture**
- Astro.
- React.
- TypeScript.
- WordPress REST API.
- Gutenberg rendering.
- SEO.
- Performance.
- Deployment.

**E. Risk Assessment**
- Technical blockers.
- Editorial limitations.
- SEO risks.
- Security concerns.
- Performance considerations.

**F. Implementation Roadmap**
- Development phases.
- Dependencies.
- Priorities.
- Testing.
- Expected deliverables.

**G. Decisions Requiring Approval**
List only genuine unresolved architectural or business decisions.

Do not repeat questions that have already been answered by this project context.

Do not begin full implementation before presenting the discovery report and proposed architecture.

Our goal is to make MaltaVisions a well-engineered Astro-powered website while retaining WordPress's editorial convenience, protecting existing SEO and creating an architecture that our development team can confidently maintain and reuse.

Start with the audit. Do not code blindly.