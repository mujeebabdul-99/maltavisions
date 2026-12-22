<?php
/**
 * Block: What happens next (native Gutenberg).
 *
 * Markup from site/contact.html `#cp-next-title`.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = mv_about_str( $attributes, 'eyebrow', 'After you send it' );
$title   = mv_about_str( $attributes, 'title', 'What happens next.' );
$intro   = mv_about_str( $attributes, 'intro', 'No sales sequence and no pressure. Just three simple steps to a clear plan.' );
$steps   = mv_about_list( $attributes, 'steps', mv_next_steps_default() );
?>
<section class="pg-sec pg-sec--paper" aria-labelledby="cp-next-title">
<div class="mv-wrap">
<div class="pg-intro">
<div>
<p class="pg-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
<h2 class="pg-h2" id="cp-next-title"><?php echo esc_html( $title ); ?></h2>
</div>
<p><?php echo esc_html( $intro ); ?></p>
</div>
<ol class="cp-steps">
<?php foreach ( $steps as $i => $step ) : ?>
<?php
if ( ! is_array( $step ) ) {
	continue;
}
$when  = isset( $step['when'] ) ? (string) $step['when'] : '';
$label = isset( $step['title'] ) ? (string) $step['title'] : '';
$text  = isset( $step['text'] ) ? (string) $step['text'] : '';
if ( '' === $label && '' === $text ) {
	continue;
}
?>
<li class="cp-step"><b aria-hidden="true"><?php echo esc_html( mv_num( $i + 1 ) ); ?></b><?php if ( '' !== $when ) : ?><p class="cp-when"><?php echo esc_html( $when ); ?></p><?php endif; ?><?php if ( '' !== $label ) : ?><h3><?php echo esc_html( $label ); ?></h3><?php endif; ?><?php if ( '' !== $text ) : ?><p><?php echo esc_html( $text ); ?></p><?php endif; ?></li>
<?php endforeach; ?>
</ol>
</div>
</section>
