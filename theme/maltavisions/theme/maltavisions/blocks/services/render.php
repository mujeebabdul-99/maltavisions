<?php
/**
 * Block: Services picker
 *
 * STAGE 1 (static): markup copied 1:1 from the reference (source/sections/04-services.html).
 * STAGE 2: replace hard-coded copy with ACF fields, keeping every element, class and attribute.
 *
 * @var array $block ACF block settings.
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="cx" aria-labelledby="cx-title">
<div class="cx-wrap">

<div class="cx-intro">
<div>
<p class="cx-eyebrow">What we build</p>
<h2 class="cx-h2" id="cx-title">What would you like to build?</h2>
</div>
<p class="cx-lede">A new website, an online store, or functionality built around your business. Choose a starting point to see how we can help.</p>
</div>

<div class="cx-picker">
<p class="cx-say" id="cx-say">I want to build</p>
<div class="cx-tabs" role="tablist" aria-labelledby="cx-say">
<button class="cx-chip" type="button" role="tab" id="cx-tab-1" aria-controls="cx-panel-1" aria-selected="true" tabindex="0"><span class="cx-dot" aria-hidden="true"></span>a website</button>
<button class="cx-chip" type="button" role="tab" id="cx-tab-2" aria-controls="cx-panel-2" aria-selected="false" tabindex="-1"><span class="cx-dot" aria-hidden="true"></span>an online store</button>
<button class="cx-chip" type="button" role="tab" id="cx-tab-3" aria-controls="cx-panel-3" aria-selected="false" tabindex="-1"><span class="cx-dot" aria-hidden="true"></span>a custom plugin</button>
</div>
</div>

<div class="cx-panels">

<!-- ===== 01 — WordPress websites ===== -->
<div class="cx-panel is-on" id="cx-panel-1" role="tabpanel" aria-labelledby="cx-tab-1">
<div class="cx-card cx-dark">
<p class="cx-kicker"><b>01</b> / 03 · Service</p>
<h3 class="cx-h3">WordPress websites</h3>
<p class="cx-sum">Launch a new website or rethink the one you have.</p>
<p class="cx-desc">Custom WordPress websites that reflect your business and give your team control over everyday content. We can help with a new build, a redesign, or development from an existing design.</p>
<a class="cx-cta" href="https://maltavisions.com/contact/">Discuss a website project<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
</div>
<div class="cx-card cx-light">
<p class="cx-label">Typical scope</p>
<ul class="cx-scope">
<li><span class="cx-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m7.5 12.2 3 3 6-6.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>Custom WordPress builds and redesigns.</li>
<li><span class="cx-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m7.5 12.2 3 3 6-6.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>Editable Gutenberg layouts and blocks.</li>
<li><span class="cx-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m7.5 12.2 3 3 6-6.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>Development from supplied designs.</li>
</ul>
</div>
<div class="cx-card cx-light cx-ref">
<p class="cx-label">Related work</p>
<a href="https://maltavisions.com/portfolio/fair-wave/">Fairwave<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4.5 11.5 11.5 4.5M5.5 4.5h6v6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
<p>Custom WordPress development from a client-supplied design.</p>
</div>
</div>

<!-- ===== 02 — WooCommerce stores ===== -->
<div class="cx-panel" id="cx-panel-2" role="tabpanel" aria-labelledby="cx-tab-2">
<div class="cx-card cx-dark">
<p class="cx-kicker"><b>02</b> / 03 · Service</p>
<h3 class="cx-h3">WooCommerce stores</h3>
<p class="cx-sum">Create a shopping experience around your products and customers.</p>
<p class="cx-desc">WooCommerce stores built around your catalogue, shopping experience and business requirements, with attention to how customers browse and buy.</p>
<a class="cx-cta" href="https://maltavisions.com/contact/">Discuss an online store<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
</div>
<div class="cx-card cx-light cx-tall">
<p class="cx-label">Typical scope</p>
<ul class="cx-scope">
<li><span class="cx-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m7.5 12.2 3 3 6-6.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>Product and shop page layouts.</li>
<li><span class="cx-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m7.5 12.2 3 3 6-6.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>Cart and checkout experiences.</li>
<li><span class="cx-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m7.5 12.2 3 3 6-6.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>Store-specific features and integrations.</li>
</ul>
</div>
</div>

<!-- ===== 03 — Custom plugins & integrations ===== -->
<div class="cx-panel" id="cx-panel-3" role="tabpanel" aria-labelledby="cx-tab-3">
<div class="cx-card cx-dark">
<p class="cx-kicker"><b>03</b> / 03 · Service</p>
<h3 class="cx-h3">Custom plugins &amp; integrations</h3>
<p class="cx-sum">Add the functionality your business needs.</p>
<p class="cx-desc">When an off-the-shelf setup does not cover the task, we develop custom WordPress plugins and integrations around the way your business works.</p>
<a class="cx-cta" href="https://maltavisions.com/contact/">Discuss a custom build<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
</div>
<div class="cx-card cx-light">
<p class="cx-label">Typical scope</p>
<ul class="cx-scope">
<li><span class="cx-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m7.5 12.2 3 3 6-6.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>Custom WordPress plugins.</li>
<li><span class="cx-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m7.5 12.2 3 3 6-6.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>Connections between WordPress and other tools.</li>
<li><span class="cx-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m7.5 12.2 3 3 6-6.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>Features and workflows tailored to your requirements.</li>
</ul>
</div>
<div class="cx-card cx-light cx-ref">
<p class="cx-label">Related product</p>
<a href="https://easysocialfeed.com/">Easy Social Feed<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4.5 11.5 11.5 4.5M5.5 4.5h6v6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
<p>Our own WordPress plugin for embedding social media feeds.</p>
</div>
</div>

</div>
</div>
</section>
