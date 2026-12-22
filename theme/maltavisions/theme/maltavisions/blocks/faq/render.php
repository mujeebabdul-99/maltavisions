<?php
/**
 * Block: FAQ (worked example — STAGE 2 done).
 *
 * Output is identical to the reference (source/sections/09-faq.html); only the copy comes from ACF.
 * Fields (acf-json/group_mv_faq.json): eyebrow, title, lede, open_first, items[ question, answer ].
 * Until the editor adds questions, the reference questions are shown so the page never renders empty.
 *
 * @var array $block ACF block settings.
 */
defined( 'ABSPATH' ) || exit;

$eyebrow    = mv_field( 'eyebrow' ) ?: 'FAQ';
$heading    = mv_field( 'title' ) ?: 'Good to know before we start.';
$lede       = mv_field( 'lede' ) ?: 'Quick answers to the questions we hear most. If yours is not here, just ask.';
$open_first = mv_field( 'open_first' );
$open_first = ( null === $open_first ) ? true : (bool) $open_first;
$items      = mv_field( 'items' );

if ( empty( $items ) ) {
	$items = array(
		array(
			'question' => 'Can you build from a design we already have?',
			'answer'   => '<p>Yes. We regularly develop WordPress sites from client-supplied designs, including Figma files. Fairwave and Guardian Angel were both built this way.</p>',
		),
		array(
			'question' => 'Will our team be able to edit the site ourselves?',
			'answer'   => '<p>Yes. We build with editable Gutenberg layouts and blocks, so your team can update everyday content without touching code.</p>',
		),
		array(
			'question' => 'Can you work on our existing WordPress site?',
			'answer'   => '<p>Yes. Alongside new builds and redesigns, we add custom features and blocks to established sites, as we did for New England Conservatory.</p>',
		),
		array(
			'question' => 'Do you build custom plugins?',
			'answer'   => '<p>Yes. When an off-the-shelf plugin does not fit, we build one around your workflow. We also develop our own plugin, <a href="https://easysocialfeed.com/">Easy Social Feed</a>.</p>',
		),
		array(
			'question' => 'Do you offer support after launch?',
			'answer'   => '<p>Yes. Ongoing care and maintenance is available if you want it. We can talk through what you need when the project is ready to launch.</p>',
		),
		array(
			'question' => 'How do we get started?',
			'answer'   => '<p>Send a few lines through the <a href="https://maltavisions.com/contact/">contact form</a> or email <a href="mailto:hello@maltavisions.com">hello@maltavisions.com</a>. We will reply and arrange a call to talk through your project.</p>',
		),
	);
}

$anchor_id = is_array( $block ?? null ) ? ( $block['anchor'] ?? '' ) : ( $attributes['anchor'] ?? '' );
$anchor    = $anchor_id ? ' id="' . esc_attr( $anchor_id ) . '"' : '';
?>
<section class="fq"<?php echo $anchor; // phpcs:ignore WordPress.Security.EscapeOutput ?> aria-labelledby="fq-title">
<div class="fq-wrap">

<div class="fq-side">
<p class="fq-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
<h2 class="fq-h2" id="fq-title"><?php echo esc_html( $heading ); ?></h2>
<p class="fq-lede"><?php echo esc_html( $lede ); ?></p>
</div>

<ul class="fq-list">
<?php
foreach ( array_values( $items ) as $i => $item ) :
	$n    = $i + 1;
	$open = ( 0 === $i && $open_first );
	?>

<li class="fq-item<?php echo $open ? ' is-open' : ''; ?>">
<h3 class="fq-h3"><button class="fq-q" type="button" id="fq-q<?php echo (int) $n; ?>" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="fq-a<?php echo (int) $n; ?>"><?php echo esc_html( $item['question'] ); ?><span class="fq-icon" aria-hidden="true"></span></button></h3>
<div class="fq-a" id="fq-a<?php echo (int) $n; ?>" role="region" aria-labelledby="fq-q<?php echo (int) $n; ?>"><div class="fq-a-in"><?php echo wp_kses_post( trim( $item['answer'] ) ); ?></div></div>
</li>
<?php endforeach; ?>

</ul>
</div>
</section>
