<?php
/**
 * Block: About statement (native Gutenberg).
 *
 * Markup from site/about.html “Why we exist”.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow   = mv_about_str( $attributes, 'eyebrow', 'Why we exist' );
$statement = mv_about_str(
	$attributes,
	'statement',
	'Too many websites look great at launch and <strong>become a burden a month later.</strong> We build sites that your team can <strong>edit, grow and keep fast,</strong> long after we hand over the keys.'
);
$allowed   = array(
	'strong' => array(),
	'em'     => array( 'class' => true ),
);
?>
<section class="pg-sec pg-sec--paper" aria-label="Our approach">
<div class="mv-wrap">
<p class="pg-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
<p class="ab-statement" style="margin-top: 28px"><?php echo wp_kses( $statement, $allowed ); ?></p>
</div>
</section>
