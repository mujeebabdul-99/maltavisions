<?php
/**
 * Block: Hero
 *
 * STAGE 1 (static): markup copied 1:1 from the reference (source/sections/03-hero.html).
 * STAGE 2: replace hard-coded copy with ACF fields, keeping every element, class and attribute.
 *
 * @var array $block ACF block settings.
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="mv-hero" aria-labelledby="mv-h1">

<div class="mv-glow" style="background: radial-gradient(closest-side, #a07a4c, transparent)" aria-hidden="true"></div>

<div class="mv-glow" style="background: radial-gradient(closest-side, #d62b2b, transparent)" aria-hidden="true"></div>

<div class="mv-glow is-active" style="background: radial-gradient(closest-side, #b08a3e, transparent)" aria-hidden="true"></div>

<div class="mv-wrap">
<p class="mv-eyebrow">WordPress &amp; Digital Product Studio</p>
<h1 class="mv-h1" id="mv-h1"><span class="mv-l">Websites worth</span> <span class="mv-l mv-l2">exploring.</span></h1>
<div class="mv-aside">
<p class="mv-lede">MaltaVisions designs and develops custom WordPress websites, WooCommerce stores and digital products for businesses and agencies.</p>
<div class="mv-actions">
<a class="mv-btn mv-btn--primary" href="https://maltavisions.com/contact/">Start a project<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
<a class="mv-btn mv-btn--ghost" href="https://maltavisions.com/portfolios/">View selected work</a>
</div>
</div>

<div class="mv-stage" role="group" aria-label="Selected work">
<div class="mv-stage-panel" style="background-color: #211b12" aria-hidden="true"></div>
<div class="mv-stage-grid">
<div class="mv-info" style="--mv-glass-a: 0.72">
<h2 class="mv-stage-label">Selected work</h2>
<div class="mv-cap" id="mv-cap" aria-live="polite">
<p class="mv-meta">03 / 03 · Client project</p>
<h3 class="mv-cap-title">New England Conservatory</h3>
<p class="mv-role">Custom WordPress features and blocks</p>
<a class="mv-cap-link" href="https://necmusic.edu/">Visit the site<span class="mv-sr">: New England Conservatory</span><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
</div>
<ul class="mv-sel" aria-label="Choose a project">

<li><button type="button" aria-pressed="false" aria-controls="mv-media mv-cap"><span class="mv-num" aria-hidden="true">01</span><span>Fairwave</span><span class="mv-dot" aria-hidden="true"></span></button></li>

<li><button type="button" aria-pressed="false" aria-controls="mv-media mv-cap"><span class="mv-num" aria-hidden="true">02</span><span>Guardian Angel</span><span class="mv-dot" aria-hidden="true"></span></button></li>

<li><button type="button" aria-pressed="true" aria-controls="mv-media mv-cap"><span class="mv-num" aria-hidden="true">03</span><span>New England Conservatory</span><span class="mv-dot" aria-hidden="true"></span></button></li>

</ul>
</div>
<div class="mv-media" id="mv-media">
<div class="mv-frame">
<div class="mv-shot">

<img class="mv-img" loading="lazy" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/fairwave-home.jpg' ) ); ?>" width="1800" height="915" alt="Fairwave homepage: the headline “Local specialty coffee, collected.” over a photo of a coffee farmer walking between banana plants." aria-hidden="true" style="object-position: 38% 0%">

<img class="mv-img" loading="lazy" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/guardian-angel-home.jpg' ) ); ?>" width="1800" height="834" alt="Guardian Angel homepage: the headline “Wearable 360° lights designed for every activity.” beside a hand holding a GA safety light." aria-hidden="true" style="object-position: 30% 0%">

<img class="mv-img is-active" fetchpriority="high" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/nec-home.jpg' ) ); ?>" width="1800" height="709" alt="New England Conservatory homepage: the headline “Advance your artistry.” over a photo of students performing in an orchestra." aria-hidden="false" loading="eager" style="object-position: 0% 0%">

</div>
</div>
</div>
</div>
</div>
</div>
</section>
