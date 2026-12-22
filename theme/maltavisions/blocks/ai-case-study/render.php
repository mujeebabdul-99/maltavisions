<?php
/**
 * Block: AI case study (native Gutenberg).
 *
 * Markup from source/sections/07-ai.html. The three stage illustrations stay in the template.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$d     = mv_block_defaults( 'ai' );
$steps = array_values( array_filter( mv_items( $attributes, 'steps', $d['steps'] ), 'is_array' ) );
$roles = mv_lines( mv_items( $attributes, 'roles', $d['roles'] ) );
$first = $steps[0] ?? array();
$tag   = mv_text( $attributes, 'stageTag', $d['stageTag'] );
$arrow = mv_icon( 'arrow' );
?>
<section class="ai"<?php echo mv_id_attr( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="ai-title">
<div class="ai-wrap">

<div class="ai-intro">
<div>
<p class="ai-eyebrow"><?php echo esc_html( mv_text( $attributes, 'eyebrow', $d['eyebrow'] ) ); ?></p>
<h2 class="ai-h2" id="ai-title"><?php echo esc_html( mv_text( $attributes, 'title', $d['title'] ) ); ?></h2>
</div>
<p class="ai-lede"><?php echo esc_html( mv_text( $attributes, 'lede', $d['lede'] ) ); ?></p>
</div>

<div class="ai-panel">
<div class="ai-copy">
<p class="ai-kicker"><b><?php echo esc_html( mv_text( $attributes, 'kicker', $d['kicker'] ) ); ?></b> · <?php echo esc_html( mv_text( $attributes, 'kickerText', $d['kickerText'] ) ); ?></p>
<h3 class="ai-h3"><?php echo esc_html( mv_text( $attributes, 'caseTitle', $d['caseTitle'] ) ); ?></h3>
<p class="ai-desc"><?php echo esc_html( mv_text( $attributes, 'caseText', $d['caseText'] ) ); ?></p>
<ul class="ai-roles" aria-label="<?php echo esc_attr( mv_text( $attributes, 'rolesLabel', $d['rolesLabel'] ) ); ?>">
<?php foreach ( $roles as $role ) : ?>
<li><?php echo esc_html( $role ); ?></li>
<?php endforeach; ?>
</ul>

<p class="ai-label" id="ai-how"><?php echo esc_html( mv_text( $attributes, 'howLabel', $d['howLabel'] ) ); ?></p>
<ul class="ai-steps" aria-labelledby="ai-how">
<?php foreach ( $steps as $i => $step ) : ?>
<li><button class="ai-step" type="button" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-controls="ai-stage" data-title="<?php echo esc_attr( (string) ( $step['stageTitle'] ?? '' ) ); ?>" data-label="<?php echo esc_attr( (string) ( $step['stageLabel'] ?? '' ) ); ?>"><span class="ai-step-n" aria-hidden="true"><?php echo esc_html( mv_num( $i + 1 ) ); ?></span><span><span class="ai-step-t"><?php echo esc_html( (string) ( $step['title'] ?? '' ) ); ?></span><span class="ai-step-d"><?php echo esc_html( (string) ( $step['text'] ?? '' ) ); ?></span></span></button></li>
<?php endforeach; ?>
</ul>

<div class="ai-ctas">
<a class="ai-btn" href="<?php echo esc_url( mv_href( mv_text( $attributes, 'ctaUrl', $d['ctaUrl'] ) ) ); ?>"><?php echo esc_html( mv_text( $attributes, 'ctaLabel', $d['ctaLabel'] ) ); ?><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
</div>
</div>

<div class="ai-stage" id="ai-stage" role="img" aria-label="<?php echo esc_attr( (string) ( $first['stageLabel'] ?? '' ) ); ?>">
<div class="ai-stage-top"><p class="ai-stage-title"><?php echo esc_html( (string) ( $first['stageTitle'] ?? '' ) ); ?></p><span class="ai-tag"><?php echo esc_html( $tag ); ?></span></div>

<div class="ai-view is-on" aria-hidden="true">
<div class="ai-lesson"><strong>Lesson 4</strong><p>Read the lesson, then try the exercise below.</p><div class="ai-bar"></div><div class="ai-bar s"></div></div>
<div class="ai-msg user">Can you explain the second step more simply?</div>
<div class="ai-msg bot"><span class="ai-who">AI tutor</span>Sure. Here is the same idea, broken into smaller steps.</div>
</div>

<div class="ai-view" aria-hidden="true">
<div class="ai-sub">
<div class="ai-sub-h"><span>Your solution</span><span class="ai-tag">Exercise</span></div>
<div class="ai-bar"></div><div class="ai-bar"></div><div class="ai-bar s"></div><div class="ai-bar"></div><div class="ai-bar s"></div>
</div>
<span class="ai-fakebtn">Submit for evaluation</span>
</div>

<div class="ai-view" aria-hidden="true">
<div class="ai-flow">
<div class="ai-node"><b>Student solution</b><span>Submitted from the lesson</span></div>
<div class="ai-plus">+</div>
<div class="ai-node"><b>Reference solution</b><span>Hosted on AWS</span></div>
<div class="ai-down"></div>
<div class="ai-node core"><b>AI evaluation</b><span>Compares the two</span></div>
<div class="ai-down"></div>
<div class="ai-node out"><b>Feedback for the student</b><span>Shown back on the lesson page</span></div>
</div>
</div>

<p class="ai-note"><?php echo esc_html( mv_text( $attributes, 'note', $d['note'] ) ); ?></p>
</div>
</div>

</div>
</section>
