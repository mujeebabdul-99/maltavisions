<?php
/**
 * Block: Ways to work (native Gutenberg).
 *
 * Markup from site/services.html `#sv-ways-title`.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = mv_about_str( $attributes, 'eyebrow', 'Ways to work with us' );
$title   = mv_about_str( $attributes, 'title', 'Pick the setup that fits.' );
$intro   = mv_about_str( $attributes, 'intro', 'Every engagement starts with a call and a written scope. No surprises later.' );
$ways    = mv_about_list( $attributes, 'ways', mv_ways_to_work_default() );
?>
<section class="pg-sec pg-sec--paper" aria-labelledby="sv-ways-title">
<div class="mv-wrap">
<div class="pg-intro">
<div>
<p class="pg-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
<h2 class="pg-h2" id="sv-ways-title"><?php echo esc_html( $title ); ?></h2>
</div>
<p><?php echo esc_html( $intro ); ?></p>
</div>
<ul class="sv-ways">
<?php foreach ( $ways as $way ) : ?>
<?php
if ( ! is_array( $way ) ) {
	continue;
}
$for    = isset( $way['for'] ) ? (string) $way['for'] : '';
$heading = isset( $way['title'] ) ? (string) $way['title'] : '';
$text   = isset( $way['text'] ) ? (string) $way['text'] : '';
$cta    = isset( $way['cta'] ) ? (string) $way['cta'] : '';
$url    = isset( $way['ctaUrl'] ) ? (string) $way['ctaUrl'] : '/contact/';
$points = isset( $way['points'] ) && is_array( $way['points'] ) ? $way['points'] : array();
if ( '' === $heading && '' === $text ) {
	continue;
}
?>
<li class="sv-way">
<?php if ( '' !== $for ) : ?>
<p class="sv-for"><?php echo esc_html( $for ); ?></p>
<?php endif; ?>
<?php if ( '' !== $heading ) : ?>
<h3><?php echo esc_html( $heading ); ?></h3>
<?php endif; ?>
<?php if ( '' !== $text ) : ?>
<p><?php echo esc_html( $text ); ?></p>
<?php endif; ?>
<?php if ( $points ) : ?>
<ul>
<?php foreach ( $points as $point ) : ?>
<?php if ( is_string( $point ) && '' !== $point ) : ?>
<li><?php echo esc_html( $point ); ?></li>
<?php endif; ?>
<?php endforeach; ?>
</ul>
<?php endif; ?>
<?php if ( '' !== $cta ) : ?>
<a class="mv-btn mv-btn--line" href="<?php echo esc_url( mv_href( '' !== $url ? $url : '/contact/' ) ); ?>"><?php echo esc_html( $cta ); ?></a>
<?php endif; ?>
</li>
<?php endforeach; ?>
</ul>
</div>
</section>
