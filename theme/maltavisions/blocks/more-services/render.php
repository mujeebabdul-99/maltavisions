<?php
/**
 * Block: More ways we can help (native Gutenberg).
 *
 * Markup from source/sections/05-more-services.html.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$d     = mv_block_defaults( 'moreServices' );
$items = array_values( array_filter( mv_items( $attributes, 'items', $d['items'] ), 'is_array' ) );
$arrow = mv_icon( 'arrow' );
?>
<section class="al"<?php echo mv_id_attr( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="al-title">
<div class="al-wrap">
<div class="al-inner">

<div>
<p class="al-eyebrow"><?php echo esc_html( mv_text( $attributes, 'eyebrow', $d['eyebrow'] ) ); ?></p>
<h2 class="al-h2" id="al-title"><?php echo esc_html( mv_text( $attributes, 'title', $d['title'] ) ); ?></h2>
<p class="al-lede"><?php echo esc_html( mv_text( $attributes, 'lede', $d['lede'] ) ); ?></p>
</div>

<ul class="al-list">
<?php foreach ( $items as $item ) : ?>
<?php $icon = mv_icon( (string) ( $item['icon'] ?? '' ) ); ?>
<li>
<a class="al-card" href="<?php echo esc_url( mv_href( (string) ( $item['url'] ?? '' ) ) ); ?>">
<?php if ( '' !== $icon ) : ?>
<span class="al-ico" aria-hidden="true"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
<?php endif; ?>
<h3 class="al-h3"><?php echo esc_html( (string) ( $item['title'] ?? '' ) ); ?></h3>
<p class="al-text"><?php echo esc_html( (string) ( $item['text'] ?? '' ) ); ?></p>
<span class="al-more"><?php echo esc_html( (string) ( $item['more'] ?? '' ) ); ?><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
</a>
</li>
<?php endforeach; ?>
</ul>

</div>
</div>
</section>
