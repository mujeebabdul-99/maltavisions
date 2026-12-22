<?php
/**
 * Block: Site header + menu
 *
 * STAGE 1 (static): markup copied 1:1 from the reference (source/sections/01-header.html, source/sections/02-menu.html).
 * STAGE 2: replace hard-coded copy with ACF fields, keeping every element, class and attribute.
 *
 * @var array $block ACF block settings.
 */
defined( 'ABSPATH' ) || exit;
?>
<a class="mv-skip" href="#main">Skip to content</a>

<header class="mv-header" id="top">
<div class="mv-wrap mv-bar">
<a class="mv-logo" href="#top" aria-label="MaltaVisions home"><?php echo mv_logo( '#f6f2ec', 'var(--mv-logo-h)' ); // phpcs:ignore ?></a>
<div class="mv-head-actions">
<a class="mv-pill mv-cta-top" href="https://maltavisions.com/contact/">Start a project</a>
<button class="mv-menu-btn" type="button" aria-expanded="false" aria-controls="mv-menu">Menu<span class="mv-plus" aria-hidden="true"></span></button>
</div>
</div>
</header>

<div class="mv-menu" id="mv-menu" role="dialog" aria-modal="true" aria-label="Site menu" aria-hidden="true">
<div class="mv-menu-top">
<div class="mv-wrap mv-bar">
<a class="mv-logo" href="#top" aria-label="MaltaVisions home"><?php echo mv_logo( '#f6f2ec', 'var(--mv-logo-h)' ); // phpcs:ignore ?></a>
<button class="mv-close" type="button">Close<span class="mv-plus" aria-hidden="true"></span></button>
</div>
</div>
<div class="mv-wrap mv-menu-body">
<nav aria-label="Site">
<ul class="mv-menu-links">
<li><a href="https://maltavisions.com/portfolios/"><span class="mv-menu-num" aria-hidden="true">01</span><span class="mv-menu-label">Work</span></a></li>
<li><a href="https://maltavisions.com/our-services/"><span class="mv-menu-num" aria-hidden="true">02</span><span class="mv-menu-label">Services</span></a></li>
<li><a href="https://easysocialfeed.com/"><span class="mv-menu-num" aria-hidden="true">03</span><span class="mv-menu-label">Products</span></a></li>
<li><a href="https://maltavisions.com/about/"><span class="mv-menu-num" aria-hidden="true">04</span><span class="mv-menu-label">About</span></a></li>
<li><a href="https://maltavisions.com/contact/"><span class="mv-menu-num" aria-hidden="true">05</span><span class="mv-menu-label">Contact</span></a></li>
</ul>
</nav>
<div class="mv-menu-foot">
<a class="mv-btn mv-btn--primary mv-menu-cta" href="https://maltavisions.com/contact/">Start a project<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
<a class="mv-menu-mail" href="mailto:hello@maltavisions.com">hello@maltavisions.com</a>
<p class="mv-menu-note">WordPress websites, WooCommerce stores and digital products.</p>
</div>
</div>
</div>
