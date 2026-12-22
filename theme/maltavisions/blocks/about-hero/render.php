<?php
/**
 * Block: About hero (native Gutenberg).
 *
 * Markup from site/about.html `<section class="pg-hero">`.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow      = mv_about_str( $attributes, 'eyebrow', 'About MaltaVisions' );
$title_before = mv_about_str( $attributes, 'titleBefore', 'We build websites people can' );
$title_em     = mv_about_str( $attributes, 'titleEm', 'actually run.' );
$lede         = mv_about_str( $attributes, 'lede', 'MaltaVisions is a web development studio for WordPress, custom websites and AI. We work with businesses and agencies, and we build our own products too.' );
$glance       = mv_about_list(
	$attributes,
	'glance',
	array(
		array( 'value' => '13+', 'label' => 'Years of experience', 'placeholder' => false ),
		array( 'value' => '120+', 'label' => 'Successful projects', 'placeholder' => false ),
		array( 'value' => '30,000+', 'label' => 'Easy Social Feed downloads', 'placeholder' => false ),
		array( 'value' => '5/5', 'label' => 'Star ratings', 'placeholder' => false ),
	)
);
?>
<section class="pg-hero" aria-labelledby="ab-title">
<div class="mv-wrap">
<p class="pg-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
<h1 class="pg-h1" id="ab-title"><?php echo esc_html( $title_before ); ?> <em><?php echo esc_html( $title_em ); ?></em></h1>
<p class="pg-lede"><?php echo esc_html( $lede ); ?></p>
<ul class="ab-glance" aria-label="At a glance">
<?php foreach ( $glance as $item ) : ?>
<?php
if ( ! is_array( $item ) ) {
	continue;
}
$value = isset( $item['value'] ) ? (string) $item['value'] : '';
$label = isset( $item['label'] ) ? (string) $item['label'] : '';
if ( '' === $value && '' === $label ) {
	continue;
}
$ph = ! empty( $item['placeholder'] ) ? ' class="pg-ph"' : '';
?>
<li><b<?php echo $ph; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $value ); ?></b><span><?php echo esc_html( $label ); ?></span></li>
<?php endforeach; ?>
</ul>
</div>
</section>
