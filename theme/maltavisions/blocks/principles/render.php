<?php
/**
 * Block: About principles (native Gutenberg).
 *
 * Markup from site/about.html “How we work”.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = mv_about_str( $attributes, 'eyebrow', 'How we work' );
$title   = mv_about_str( $attributes, 'title', 'Four things we always do.' );
$intro   = mv_about_str( $attributes, 'intro', 'They shape every project, whatever its size.' );
$rules   = mv_about_list(
	$attributes,
	'rules',
	array(
		array(
			'title' => 'Speak plainly',
			'text'  => 'No jargon and no vague estimates. You always know what we are doing, why, and what it costs before it happens.',
		),
		array(
			'title' => 'Build for editing',
			'text'  => 'Every page is made from blocks and fields your team can change safely, without breaking the design.',
		),
		array(
			'title' => 'Ship in stages',
			'text'  => 'You review on a staging site at each step, so feedback lands early and launch day has no surprises.',
		),
		array(
			'title' => 'Stay after launch',
			'text'  => 'Updates, fixes and new features when you need them. The relationship does not end at go-live.',
		),
	)
);
?>
<section class="pg-sec" aria-labelledby="ab-rules-title">
<div class="mv-wrap">
<div class="pg-intro">
<div>
<p class="pg-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
<h2 class="pg-h2" id="ab-rules-title"><?php echo esc_html( $title ); ?></h2>
</div>
<p><?php echo esc_html( $intro ); ?></p>
</div>
<ul class="ab-rules">
<?php
$n = 0;
foreach ( $rules as $rule ) :
	if ( ! is_array( $rule ) ) {
		continue;
	}
	$rule_title = isset( $rule['title'] ) ? (string) $rule['title'] : '';
	$rule_text  = isset( $rule['text'] ) ? (string) $rule['text'] : '';
	if ( '' === $rule_title && '' === $rule_text ) {
		continue;
	}
	++$n;
	$id     = 'ab-rule-' . $n;
	$open   = 1 === $n;
	$num    = str_pad( (string) $n, 2, '0', STR_PAD_LEFT );
	?>
<li class="ab-rule<?php echo $open ? ' is-open' : ''; ?>">
<h3><button class="ab-q" type="button" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $id ); ?>"><span class="ab-n" aria-hidden="true"><?php echo esc_html( $num ); ?></span><span class="ab-t"><?php echo esc_html( $rule_title ); ?></span><span class="ab-icon" aria-hidden="true"></span></button></h3>
<div class="ab-a" id="<?php echo esc_attr( $id ); ?>" role="region"><div><p><?php echo esc_html( $rule_text ); ?></p></div></div>
</li>
<?php endforeach; ?>
</ul>
</div>
</section>
