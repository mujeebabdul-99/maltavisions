<?php
/**
 * Block: How we work (native Gutenberg).
 *
 * Markup from source/sections/06-process.html.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$d     = mv_block_defaults( 'process' );
$steps = array_values( array_filter( mv_items( $attributes, 'steps', $d['steps'] ), 'is_array' ) );
$check = mv_icon( 'check-sm' );
$arrow = mv_icon( 'arrow' );
?>
<section class="pr"<?php echo mv_id_attr( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="pr-title">
<div class="pr-wrap">

<div class="pr-intro">
<div>
<p class="pr-eyebrow"><?php echo esc_html( mv_text( $attributes, 'eyebrow', $d['eyebrow'] ) ); ?></p>
<h2 class="pr-h2" id="pr-title"><?php echo esc_html( mv_text( $attributes, 'title', $d['title'] ) ); ?></h2>
</div>
<p class="pr-lede"><?php echo esc_html( mv_text( $attributes, 'lede', $d['lede'] ) ); ?></p>
</div>

<ol class="pr-steps">
<?php foreach ( $steps as $i => $step ) : ?>
<li class="pr-step">
<div class="pr-top"><span class="pr-num" aria-hidden="true"><?php echo esc_html( mv_num( $i + 1 ) ); ?></span><span class="pr-track" aria-hidden="true"></span></div>
<p class="pr-verb"><?php echo esc_html( (string) ( $step['verb'] ?? '' ) ); ?></p>
<h3 class="pr-h3"><?php echo esc_html( (string) ( $step['title'] ?? '' ) ); ?></h3>
<p class="pr-text"><?php echo esc_html( (string) ( $step['text'] ?? '' ) ); ?></p>
<div class="pr-get-wrap"><span class="pr-get"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>You get: <?php echo esc_html( (string) ( $step['result'] ?? '' ) ); ?></span></div>
</li>
<?php endforeach; ?>
</ol>

<div class="pr-close">
<p><strong><?php echo esc_html( mv_text( $attributes, 'closeLead', $d['closeLead'] ) ); ?></strong> <?php echo esc_html( mv_text( $attributes, 'closeText', $d['closeText'] ) ); ?></p>
<div class="pr-links">
<a class="pr-btn" href="<?php echo esc_url( mv_href( mv_text( $attributes, 'closeButtonUrl', $d['closeButtonUrl'] ) ) ); ?>"><?php echo esc_html( mv_text( $attributes, 'closeButtonLabel', $d['closeButtonLabel'] ) ); ?><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<a class="pr-mail" href="<?php echo esc_url( 'mailto:' . mv_text( $attributes, 'closeEmail', $d['closeEmail'] ) ); ?>"><?php echo esc_html( mv_text( $attributes, 'closeEmail', $d['closeEmail'] ) ); ?></a>
</div>
</div>

</div>
</section>
