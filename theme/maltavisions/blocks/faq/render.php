<?php
/**
 * Block: FAQ (native Gutenberg).
 *
 * Markup from source/sections/09-faq.html.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$d    = mv_block_defaults( 'faq' );
$legacy = mv_legacy_acf( $attributes );
if ( ! array_key_exists( 'eyebrow', $attributes ) && isset( $legacy['eyebrow'] ) && is_string( $legacy['eyebrow'] ) ) {
	$attributes['eyebrow'] = $legacy['eyebrow'];
}
if ( ! array_key_exists( 'title', $attributes ) && isset( $legacy['title'] ) && is_string( $legacy['title'] ) ) {
	$attributes['title'] = $legacy['title'];
}
if ( ! array_key_exists( 'lede', $attributes ) && isset( $legacy['lede'] ) && is_string( $legacy['lede'] ) ) {
	$attributes['lede'] = $legacy['lede'];
}
if ( ! array_key_exists( 'openFirst', $attributes ) && array_key_exists( 'open_first', $legacy ) ) {
	$attributes['openFirst'] = (bool) $legacy['open_first'];
}
if ( ! array_key_exists( 'items', $attributes ) ) {
	$rows = mv_legacy_rows( $legacy, 'items', array( 'question', 'answer' ) );
	if ( $rows ) {
		$attributes['items'] = $rows;
	}
}
$eyebrow    = mv_text( $attributes, 'eyebrow', $d['eyebrow'] );
$heading    = mv_text( $attributes, 'title', $d['title'] );
$lede       = mv_text( $attributes, 'lede', $d['lede'] );
$open_first = mv_flag( $attributes, 'openFirst', $d['openFirst'] );
$items      = array_values( array_filter( mv_items( $attributes, 'items', $d['items'] ), 'is_array' ) );
?>
<section class="fq"<?php echo mv_id_attr( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="fq-title">
<div class="fq-wrap">

<div class="fq-side">
<p class="fq-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
<h2 class="fq-h2" id="fq-title"><?php echo esc_html( $heading ); ?></h2>
<p class="fq-lede"><?php echo esc_html( $lede ); ?></p>
</div>

<ul class="fq-list">
<?php foreach ( $items as $i => $item ) : ?>
<?php
$n    = $i + 1;
$open = ( 0 === $i && $open_first );
?>
<li class="fq-item<?php echo $open ? ' is-open' : ''; ?>">
<h3 class="fq-h3"><button class="fq-q" type="button" id="fq-q<?php echo (int) $n; ?>" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="fq-a<?php echo (int) $n; ?>"><?php echo esc_html( (string) ( $item['question'] ?? '' ) ); ?><span class="fq-icon" aria-hidden="true"></span></button></h3>
<div class="fq-a" id="fq-a<?php echo (int) $n; ?>" role="region" aria-labelledby="fq-q<?php echo (int) $n; ?>"><div class="fq-a-in"><?php echo wp_kses_post( trim( (string) ( $item['answer'] ?? '' ) ) ); ?></div></div>
</li>
<?php endforeach; ?>
</ul>
</div>
</section>
