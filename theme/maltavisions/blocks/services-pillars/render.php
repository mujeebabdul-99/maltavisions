<?php
/**
 * Block: Services pillars (native Gutenberg).
 *
 * Markup from site/services.html `#sv-pillars`.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$pillars = mv_about_list( $attributes, 'pillars', mv_services_pillars_default() );
?>
<section class="pg-sec sv" id="sv-pillars" aria-label="<?php echo esc_attr__( 'Our services', 'maltavisions' ); ?>" style="padding-top: 0">
<div class="mv-wrap">
<ul class="sv-pillars">
<?php foreach ( $pillars as $i => $pillar ) : ?>
<?php
if ( ! is_array( $pillar ) ) {
	continue;
}
$name = isset( $pillar['name'] ) ? (string) $pillar['name'] : '';
if ( '' === $name ) {
	continue;
}
$slug    = isset( $pillar['id'] ) ? sanitize_html_class( (string) $pillar['id'] ) : '';
$slug    = '' !== $slug ? $slug : 'p' . ( $i + 1 );
$open    = 0 === $i;
$panel   = 'sv-panel-' . $slug;
$heading = isset( $pillar['heading'] ) ? (string) $pillar['heading'] : $name;
$summary = isset( $pillar['summary'] ) ? (string) $pillar['summary'] : '';
$cta     = isset( $pillar['cta'] ) ? (string) $pillar['cta'] : '';
$cta_url = isset( $pillar['ctaUrl'] ) ? (string) $pillar['ctaUrl'] : '/contact/';
$proof_l = isset( $pillar['proofLabel'] ) ? (string) $pillar['proofLabel'] : '';
$proof   = isset( $pillar['proof'] ) && is_array( $pillar['proof'] ) ? $pillar['proof'] : array();
$items   = isset( $pillar['items'] ) && is_array( $pillar['items'] ) ? $pillar['items'] : array();
?>
<li class="sv-p<?php echo $open ? ' is-on' : ''; ?>">
<button class="sv-tab" type="button" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $panel ); ?>">
<span class="sv-num" aria-hidden="true"><?php echo esc_html( mv_num( $i + 1 ) ); ?></span>
<span class="sv-name"><?php echo esc_html( $name ); ?></span>
<span class="sv-hint" aria-hidden="true"><?php echo esc_html__( 'Open', 'maltavisions' ); ?><?php echo mv_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
</button>
<div class="sv-detail" id="<?php echo esc_attr( $panel ); ?>" role="region" aria-label="<?php echo esc_attr( $name ); ?>">
<div style="display: flex; flex-direction: column">
<h2><?php echo esc_html( $heading ); ?></h2>
<?php if ( '' !== $summary ) : ?>
<p class="sv-sum"><?php echo esc_html( $summary ); ?></p>
<?php endif; ?>
<?php if ( '' !== $proof_l || $proof ) : ?>
<ul class="sv-proof">
<?php if ( '' !== $proof_l ) : ?>
<li><?php echo esc_html( $proof_l ); ?></li>
<?php endif; ?>
<?php foreach ( $proof as $link ) : ?>
<?php
if ( ! is_array( $link ) ) {
	continue;
}
$label = isset( $link['label'] ) ? (string) $link['label'] : '';
$url   = isset( $link['url'] ) ? (string) $link['url'] : '';
if ( '' === $label ) {
	continue;
}
$hold = ! empty( $link['placeholder'] ) || '' === $url;
?>
<?php if ( $hold ) : ?>
<li><em class="pg-ph"><?php echo esc_html( $label ); ?></em></li>
<?php else : ?>
<li><a href="<?php echo esc_url( mv_href( $url ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
<?php endif; ?>
<?php endforeach; ?>
</ul>
<?php endif; ?>
<?php if ( '' !== $cta ) : ?>
<a class="mv-btn mv-btn--ink" href="<?php echo esc_url( mv_href( '' !== $cta_url ? $cta_url : '/contact/' ) ); ?>"><?php echo esc_html( $cta ); ?><?php echo mv_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<?php endif; ?>
</div>
<ul class="sv-list">
<?php foreach ( $items as $item ) : ?>
<?php
if ( ! is_array( $item ) ) {
	continue;
}
$title = isset( $item['title'] ) ? (string) $item['title'] : '';
$text  = isset( $item['text'] ) ? (string) $item['text'] : '';
if ( '' === $title && '' === $text ) {
	continue;
}
?>
<li><?php echo mv_icon( 'tick' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><div><?php if ( '' !== $title ) : ?><b><?php echo esc_html( $title ); ?></b><?php endif; ?><?php if ( '' !== $text ) : ?><span><?php echo esc_html( $text ); ?></span><?php endif; ?></div></li>
<?php endforeach; ?>
</ul>
</div>
</li>
<?php endforeach; ?>
</ul>
</div>
</section>
