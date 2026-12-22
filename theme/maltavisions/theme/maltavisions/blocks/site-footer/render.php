<?php
/**
 * Block: Site footer
 *
 * STAGE 1 (static): markup copied 1:1 from the reference (source/sections/11-footer.html).
 * STAGE 2: replace hard-coded copy with ACF fields, keeping every element, class and attribute.
 *
 * @var array $block ACF block settings.
 */
defined( 'ABSPATH' ) || exit;
?>
<footer class="mv-footer">
<div class="mv-wrap">
<div class="mv-footer-top">
<h2 class="mv-lead">Have something in mind?</h2>
<a class="mv-mail" href="mailto:hello@maltavisions.com">hello@maltavisions.com</a>
</div>
<div class="mv-fgrid">
<div class="mv-fbrand">
<a class="mv-logo" href="#top" aria-label="MaltaVisions home"><?php echo mv_logo( '#171513', '34px' ); // phpcs:ignore ?></a>
<p class="mv-desc">MaltaVisions designs and develops WordPress websites, WooCommerce stores and digital products.</p>
</div>
<nav class="mv-fgroup" aria-labelledby="mv-fg-nav">
<h2 id="mv-fg-nav">Navigate</h2>
<ul>
<li><a href="https://maltavisions.com/portfolios/">Work</a></li>
<li><a href="https://maltavisions.com/our-services/">Services</a></li>
<li><a href="https://easysocialfeed.com/">Products</a></li>
<li><a href="https://maltavisions.com/about/">About</a></li>
<li><a href="https://maltavisions.com/contact/">Contact</a></li>
</ul>
</nav>
<nav class="mv-fgroup" aria-labelledby="mv-fg-legal">
<h2 id="mv-fg-legal">Legal</h2>
<ul>
<li><a href="#">Privacy policy</a></li>
<li><a href="#">Terms of service</a></li>
</ul>
</nav>
</div>
<div class="mv-fbottom">
<p style="margin: 0">© 2026 MaltaVisions</p>
<a href="#top">Back to top<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M8 14V3M3.5 7 8 2.5 12.5 7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
</div>
</div>
</footer>
