<?php
/**
 * Block: Services picker (native Gutenberg).
 *
 * Markup from source/sections/04-services.html.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$d     = mv_block_defaults( 'services' );
$tabs  = array_values( array_filter( mv_items( $attributes, 'tabs', $d['tabs'] ), 'is_array' ) );
$total = count( $tabs );
$check = mv_icon( 'check' );
$arrow = mv_icon( 'arrow' );
$ext   = mv_icon( 'ext' );
?>
<section class="cx"<?php echo mv_id_attr( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="cx-title">
<div class="cx-wrap">

<div class="cx-intro">
<div>
<p class="cx-eyebrow"><?php echo esc_html( mv_text( $attributes, 'eyebrow', $d['eyebrow'] ) ); ?></p>
<h2 class="cx-h2" id="cx-title"><?php echo esc_html( mv_text( $attributes, 'title', $d['title'] ) ); ?></h2>
</div>
<p class="cx-lede"><?php echo esc_html( mv_text( $attributes, 'lede', $d['lede'] ) ); ?></p>
</div>

<div class="cx-picker">
<p class="cx-say" id="cx-say"><?php echo esc_html( mv_text( $attributes, 'prompt', $d['prompt'] ) ); ?></p>
<div class="cx-tabs" role="tablist" aria-labelledby="cx-say">
<?php foreach ( $tabs as $i => $tab ) : ?>
<?php $on = 0 === $i; ?>
<button class="cx-chip" type="button" role="tab" id="cx-tab-<?php echo (int) ( $i + 1 ); ?>" aria-controls="cx-panel-<?php echo (int) ( $i + 1 ); ?>" aria-selected="<?php echo $on ? 'true' : 'false'; ?>" tabindex="<?php echo $on ? '0' : '-1'; ?>"><span class="cx-dot" aria-hidden="true"></span><?php echo esc_html( (string) ( $tab['chip'] ?? '' ) ); ?></button>
<?php endforeach; ?>
</div>
</div>

<div class="cx-panels">
<?php foreach ( $tabs as $i => $tab ) : ?>
<?php
$n       = $i + 1;
$related = trim( (string) ( $tab['relatedTitle'] ?? '' ) );
$tall    = '' === $related ? ' cx-tall' : '';
$scope   = mv_lines( $tab['scope'] ?? array() );
?>
<div class="cx-panel<?php echo 0 === $i ? ' is-on' : ''; ?>" id="cx-panel-<?php echo (int) $n; ?>" role="tabpanel" aria-labelledby="cx-tab-<?php echo (int) $n; ?>">
<div class="cx-card cx-dark">
<p class="cx-kicker"><b><?php echo esc_html( mv_num( $n ) ); ?></b> / <?php echo esc_html( mv_num( max( 1, $total ) ) ); ?> · <?php echo esc_html( (string) ( $tab['kicker'] ?? 'Service' ) ); ?></p>
<h3 class="cx-h3"><?php echo esc_html( (string) ( $tab['title'] ?? '' ) ); ?></h3>
<p class="cx-sum"><?php echo esc_html( (string) ( $tab['summary'] ?? '' ) ); ?></p>
<p class="cx-desc"><?php echo esc_html( (string) ( $tab['description'] ?? '' ) ); ?></p>
<a class="cx-cta" href="<?php echo esc_url( mv_href( (string) ( $tab['ctaUrl'] ?? '' ) ) ); ?>"><?php echo esc_html( (string) ( $tab['ctaLabel'] ?? '' ) ); ?><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
</div>
<div class="cx-card cx-light<?php echo esc_attr( $tall ); ?>">
<p class="cx-label"><?php echo esc_html( (string) ( $tab['scopeLabel'] ?? '' ) ); ?></p>
<ul class="cx-scope">
<?php foreach ( $scope as $line ) : ?>
<li><span class="cx-check" aria-hidden="true"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php echo esc_html( $line ); ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php if ( '' !== $related ) : ?>
<div class="cx-card cx-light cx-ref">
<p class="cx-label"><?php echo esc_html( (string) ( $tab['relatedLabel'] ?? '' ) ); ?></p>
<a href="<?php echo esc_url( mv_href( (string) ( $tab['relatedUrl'] ?? '' ) ) ); ?>"><?php echo esc_html( $related ); ?><?php echo $ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<p><?php echo esc_html( (string) ( $tab['relatedText'] ?? '' ) ); ?></p>
</div>
<?php endif; ?>
</div>
<?php endforeach; ?>
</div>
</div>
</section>
