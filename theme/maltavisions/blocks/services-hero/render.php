<?php
/**
 * Block: Services hero (native Gutenberg).
 *
 * Markup from site/services.html `<section class="pg-hero">`.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = mv_about_str( $attributes, 'eyebrow', 'Services' );
$before  = mv_about_str( $attributes, 'titleBefore', 'Three things, done' );
$em      = mv_about_str( $attributes, 'titleEm', 'properly.' );
$lede    = mv_about_str( $attributes, 'lede', 'WordPress, custom websites and AI. We keep the list short so each one gets our full attention, from the first call to launch and beyond.' );
$jumps   = mv_about_list(
	$attributes,
	'jumps',
	array(
		array( 'num' => '01', 'label' => 'WordPress', 'href' => '#sv-pillars' ),
		array( 'num' => '02', 'label' => 'Custom websites', 'href' => '#sv-pillars' ),
		array( 'num' => '03', 'label' => 'AI', 'href' => '#sv-pillars' ),
	)
);
?>
<section class="pg-hero" aria-labelledby="sv-title">
<div class="mv-wrap">
<p class="pg-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
<h1 class="pg-h1" id="sv-title"><?php echo esc_html( $before ); ?> <em><?php echo esc_html( $em ); ?></em></h1>
<p class="pg-lede"><?php echo esc_html( $lede ); ?></p>
<ul class="sv-jump" aria-label="<?php echo esc_attr__( 'Jump to a service', 'maltavisions' ); ?>">
<?php foreach ( $jumps as $i => $jump ) : ?>
<?php
if ( ! is_array( $jump ) ) {
	continue;
}
$label = isset( $jump['label'] ) ? (string) $jump['label'] : '';
if ( '' === $label ) {
	continue;
}
$num  = isset( $jump['num'] ) && '' !== (string) $jump['num'] ? (string) $jump['num'] : mv_num( $i + 1 );
$href = isset( $jump['href'] ) && '' !== (string) $jump['href'] ? (string) $jump['href'] : '#sv-pillars';
?>
<li><a href="<?php echo esc_url( mv_href( $href ) ); ?>"><span><?php echo esc_html( $num ); ?></span><?php echo esc_html( $label ); ?></a></li>
<?php endforeach; ?>
</ul>
</div>
</section>
