<?php
/**
 * Block: Product spotlight
 *
 * STAGE 1 (static): markup copied 1:1 from the reference (source/sections/08-product.html).
 * STAGE 2: replace hard-coded copy with ACF fields, keeping every element, class and attribute.
 *
 * @var array $block ACF block settings.
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="pd" aria-labelledby="pd-title">
<div class="pd-wrap">
<div class="pd-panel">

<div class="pd-copy">
<p class="pd-eyebrow">Our product</p>
<h2 class="pd-h2" id="pd-title">Easy Social Feed</h2>
<p class="pd-lede">Our own WordPress plugin for embedding social media feeds. We took it over, rebuilt it with a modern look, and continue to develop it.</p>
<ul class="pd-nets" aria-label="Supported networks">
<li class="pd-nets-label" aria-hidden="true">Works with</li>
<li>Instagram</li>
<li>Facebook</li>
<li>YouTube</li>
<li>X</li>
<li>TikTok</li>
</ul>

<p class="pd-tour-label" id="pd-tour">Take a quick look</p>
<ul class="pd-feats" aria-labelledby="pd-tour">
<li><button class="pd-feat" type="button" aria-pressed="true" aria-controls="pd-shot"><span class="pd-feat-n" aria-hidden="true">01</span><span>All your networks in one grid</span><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></button></li>
<li><button class="pd-feat" type="button" aria-pressed="false" aria-controls="pd-shot"><span class="pd-feat-n" aria-hidden="true">02</span><span>Let visitors filter by network</span><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></button></li>
<li><button class="pd-feat" type="button" aria-pressed="false" aria-controls="pd-shot"><span class="pd-feat-n" aria-hidden="true">03</span><span>Edit your wall live, on the page</span><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></button></li>
</ul>

<div class="pd-ctas">
<a class="pd-btn" href="https://easysocialfeed.com/">Visit Easy Social Feed<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4.5 11.5 11.5 4.5M5.5 4.5h6v6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
<a class="pd-ghost" href="https://wordpress.org/plugins/easy-facebook-likebox/">View on WordPress.org</a>
</div>
</div>

<div class="pd-visual">
<div class="pd-frame">
<div class="pd-shot" id="pd-shot">
<img loading="lazy" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/easy-social-feed-wall-editor.jpg' ) ); ?>" width="1800" height="975" alt="Easy Social Feed live editor: a social wall with Instagram, X, YouTube and TikTok filters beside layout settings." style="transform: scale(1.3); transform-origin: 24% 18%">
</div>
<p class="pd-caption" aria-live="polite"><span><b>One grid.</b> Posts from every connected network sit together in a single social wall.</span></p>
</div>
</div>

</div>
</div>
</section>
