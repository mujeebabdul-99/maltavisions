<?php
/**
 * Block: 404 content (native Gutenberg).
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$d     = mv_block_defaults( 'notFound' );
$links = array_values( array_filter( mv_items( $attributes, 'links', $d['links'] ), 'is_array' ) );
$arrow = mv_icon( 'arrow' );
?>
<svg class="nf-m" viewBox="-8 -8 80 80" aria-hidden="true" focusable="false">
<path d="M2 2 62 62"></path>
<path d="M2 62V19l20 20"></path>
<path class="nf-off" d="M42 22 62 2v40"></path>
</svg>
<div class="mv-wrap" style="width: 100%">
<p class="nf-code"><b><?php echo esc_html( mv_text( $attributes, 'code', $d['code'] ) ); ?></b> · <?php echo esc_html( mv_text( $attributes, 'codeLabel', $d['codeLabel'] ) ); ?></p>
<h1 class="nf-h1"><?php echo esc_html( mv_text( $attributes, 'title', $d['title'] ) ); ?></h1>
<p class="nf-p"><?php echo esc_html( mv_text( $attributes, 'text', $d['text'] ) ); ?></p>
<ul class="nf-links">
<li><?php echo esc_html( mv_text( $attributes, 'hint', $d['hint'] ) ); ?></li>
<?php foreach ( $links as $i => $link ) : ?>
<?php
$style = ( isset( $link['style'] ) && 'primary' === $link['style'] ) || ( ! isset( $link['style'] ) && 0 === $i ) ? 'primary' : 'ghost';
$url   = mv_href( (string) ( $link['url'] ?? '' ) );
?>
<li><a class="mv-btn mv-btn--<?php echo esc_attr( $style ); ?>" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( (string) ( $link['label'] ?? '' ) ); ?><?php echo 'primary' === $style ? $arrow : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
<?php endforeach; ?>
</ul>
</div>
