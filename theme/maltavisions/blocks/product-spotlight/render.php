<?php
/**
 * Block: Product spotlight (native Gutenberg).
 *
 * Markup from source/sections/08-product.html.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$d        = mv_block_defaults( 'product' );
$features = array_values( array_filter( mv_items( $attributes, 'features', $d['features'] ), 'is_array' ) );
$networks = mv_lines( mv_items( $attributes, 'networks', $d['networks'] ) );
$first    = $features[0] ?? array(
	'captionTitle' => '',
	'captionText'  => '',
	'origin'       => '50% 50%',
	'zoom'         => 1,
);
$image_id = mv_int( $attributes, 'imageId', (int) $d['imageId'] );
$dims     = mv_media_dimensions( $image_id, (int) $d['width'], (int) $d['height'] );
$src      = mv_media_url( $image_id, mv_text( $attributes, 'image', $d['image'] ) );
$alt      = mv_text( $attributes, 'imageAlt', $d['imageAlt'] );
$zoom     = mv_decimal( $first['zoom'] ?? 1.3, 1.3 );
$origin   = mv_position( $first['origin'] ?? '', '24% 18%' );
$arrow    = mv_icon( 'arrow' );
$ext      = mv_icon( 'ext' );
?>
<section class="pd"<?php echo mv_id_attr( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="pd-title">
<div class="pd-wrap">
<div class="pd-panel">

<div class="pd-copy">
<p class="pd-eyebrow"><?php echo esc_html( mv_text( $attributes, 'eyebrow', $d['eyebrow'] ) ); ?></p>
<h2 class="pd-h2" id="pd-title"><?php echo esc_html( mv_text( $attributes, 'title', $d['title'] ) ); ?></h2>
<p class="pd-lede"><?php echo esc_html( mv_text( $attributes, 'lede', $d['lede'] ) ); ?></p>
<ul class="pd-nets" aria-label="Supported networks">
<li class="pd-nets-label" aria-hidden="true"><?php echo esc_html( mv_text( $attributes, 'networksLabel', $d['networksLabel'] ) ); ?></li>
<?php foreach ( $networks as $network ) : ?>
<li><?php echo esc_html( $network ); ?></li>
<?php endforeach; ?>
</ul>

<p class="pd-tour-label" id="pd-tour"><?php echo esc_html( mv_text( $attributes, 'tourLabel', $d['tourLabel'] ) ); ?></p>
<ul class="pd-feats" aria-labelledby="pd-tour">
<?php foreach ( $features as $i => $feature ) : ?>
<li><button class="pd-feat" type="button" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-controls="pd-shot" data-title="<?php echo esc_attr( (string) ( $feature['captionTitle'] ?? '' ) ); ?>" data-text="<?php echo esc_attr( (string) ( $feature['captionText'] ?? '' ) ); ?>" data-origin="<?php echo esc_attr( mv_position( $feature['origin'] ?? '', '50% 50%' ) ); ?>" data-zoom="<?php echo esc_attr( mv_decimal( $feature['zoom'] ?? 1, 1 ) ); ?>"><span class="pd-feat-n" aria-hidden="true"><?php echo esc_html( mv_num( $i + 1 ) ); ?></span><span><?php echo esc_html( (string) ( $feature['label'] ?? '' ) ); ?></span><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></li>
<?php endforeach; ?>
</ul>

<div class="pd-ctas">
<a class="pd-btn" href="<?php echo esc_url( mv_text( $attributes, 'primaryUrl', $d['primaryUrl'] ) ); ?>"><?php echo esc_html( mv_text( $attributes, 'primaryLabel', $d['primaryLabel'] ) ); ?><?php echo $ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<a class="pd-ghost" href="<?php echo esc_url( mv_text( $attributes, 'secondaryUrl', $d['secondaryUrl'] ) ); ?>"><?php echo esc_html( mv_text( $attributes, 'secondaryLabel', $d['secondaryLabel'] ) ); ?></a>
</div>
</div>

<div class="pd-visual">
<div class="pd-frame">
<div class="pd-shot" id="pd-shot">
<img loading="lazy" src="<?php echo esc_url( $src ); ?>" width="<?php echo (int) $dims[0]; ?>" height="<?php echo (int) $dims[1]; ?>" alt="<?php echo esc_attr( $alt ); ?>" style="transform: scale(<?php echo esc_attr( $zoom ); ?>); transform-origin: <?php echo esc_attr( $origin ); ?>">
</div>
<p class="pd-caption" aria-live="polite"><span><b><?php echo esc_html( (string) ( $first['captionTitle'] ?? '' ) ); ?></b> <?php echo esc_html( (string) ( $first['captionText'] ?? '' ) ); ?></span></p>
</div>
</div>

</div>
</div>
</section>
