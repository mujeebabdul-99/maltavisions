<?php
/**
 * Block: Work index (native Gutenberg).
 *
 * Markup from site/work.html `<section class="pg-hero">`.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow      = $attributes['eyebrow'] ?? 'Selected work';
$title_before = $attributes['titleBefore'] ?? 'Work we’re proud to';
$title_em     = $attributes['titleEm'] ?? 'sign.';
$lede         = $attributes['lede'] ?? 'Client websites, our own products and AI work, all built in WordPress. Some started from a finished design, others from a blank page.';
$note         = $attributes['note'] ?? 'Not every project can be shown publicly. Ask us about work like yours.';
$note_label   = $attributes['noteLinkLabel'] ?? 'Get in touch';
$note_url     = ! empty( $attributes['noteLinkUrl'] ) ? $attributes['noteLinkUrl'] : home_url( '/contact/' );
$projects     = mv_work_projects( $attributes['projects'] ?? array() );
$n            = count( $projects );
$pad          = static function ( $i ) {
	return str_pad( (string) $i, 2, '0', STR_PAD_LEFT );
};

$counts = array(
	'all'     => $n,
	'plugin'  => 0,
	'website' => 0,
);
foreach ( $projects as $i => $p ) {
	$type = mv_work_project_type( $p );
	$projects[ $i ]['group'] = $type;
	$counts[ $type ]++;
}

$go_svg = '<svg viewBox="0 0 18 18" fill="none"><path d="M3 9h11M10 4.5 14.5 9 10 13.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"></path></svg>';

$tabs = array(
	array(
		'key'   => 'all',
		'label' => __( 'All', 'maltavisions' ),
		'count' => (int) $counts['all'],
	),
	array(
		'key'   => 'plugin',
		'label' => __( 'Plugin', 'maltavisions' ),
		'count' => (int) $counts['plugin'],
	),
	array(
		'key'   => 'website',
		'label' => __( 'Website', 'maltavisions' ),
		'count' => (int) $counts['website'],
	),
);
?>
<section class="pg-hero" aria-labelledby="wk-title">
<div class="mv-wrap">
<div class="wk-head">
<div>
<p class="pg-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
<h1 class="pg-h1" id="wk-title"><?php echo esc_html( $title_before ); ?> <em><?php echo esc_html( $title_em ); ?></em></h1>
<p class="pg-lede"><?php echo esc_html( $lede ); ?></p>
</div>
<p class="wk-count"><b><?php echo esc_html( $pad( $n ) ); ?></b><span><?php echo esc_html( 1 === $n ? 'project' : 'projects' ); ?></span></p>
</div>

<div class="wk-bar">
<div class="wk-tabs" role="tablist" aria-label="<?php echo esc_attr__( 'Project type', 'maltavisions' ); ?>">
<?php foreach ( $tabs as $i => $tab ) : ?>
<?php
$selected = 0 === $i;
$tab_id   = 'wk-tab-' . $tab['key'];
$panel_id = 'wk-panel';
?>
<button
	class="wk-tab"
	type="button"
	role="tab"
	id="<?php echo esc_attr( $tab_id ); ?>"
	data-filter="<?php echo esc_attr( $tab['key'] ); ?>"
	aria-selected="<?php echo $selected ? 'true' : 'false'; ?>"
	aria-controls="<?php echo esc_attr( $panel_id ); ?>"
	tabindex="<?php echo $selected ? '0' : '-1'; ?>"
><?php echo esc_html( $tab['label'] ); ?><small><?php echo esc_html( (string) $tab['count'] ); ?></small></button>
<?php endforeach; ?>
</div>
</div>

<p class="mv-sr" role="status"><?php echo esc_html( $n . ( 1 === $n ? ' project' : ' projects' ) . ' shown' ); ?></p>

<ul class="wk-grid" id="wk-panel" role="tabpanel" aria-labelledby="wk-tab-all">
<?php $pop = array(); ?>
<?php foreach ( $projects as $i => $project ) : ?>
<?php
$group = $project['group'] ?? mv_work_project_type( $project );
$url   = mv_work_resolve_url( $project['url'] ?? '' );
$sr    = $project['sr'] ?? 'View project';
$class = mv_work_card_class( $i, $n );
$img   = mv_work_image_url( $project['image'] ?? '' );
$focus = $project['focus'] ?? '50% 0%';
$ill   = ! empty( $project['illustration'] ) || ! $img;
$tags  = is_array( $project['tags'] ?? null ) ? $project['tags'] : array();
$pop[] = array(
	'title'   => (string) ( $project['title'] ?? '' ),
	'kind'    => (string) ( $project['kind'] ?? '' ),
	'role'    => (string) ( $project['role'] ?? '' ),
	'image'   => $ill ? '' : $img,
	'alt'     => (string) ( $project['alt'] ?? '' ),
	'content' => (string) ( $project['content'] ?? '' ),
	'href'    => (string) ( $project['site'] ?? '' ),
);
?>
<li class="<?php echo esc_attr( $class ); ?>" data-group="<?php echo esc_attr( $group ); ?>">
<a href="<?php echo esc_url( $url ); ?>" data-wk-pop="<?php echo (int) $i; ?>">
<div class="wk-media">
<div class="wk-shot">
<?php if ( $ill ) : ?>
<?php echo mv_work_illustration_markup(); // phpcs:ignore ?>
<?php else : ?>
<img src="<?php echo esc_url( $img ); ?>" width="1800" height="1000" alt="<?php echo esc_attr( $project['alt'] ?? '' ); ?>" loading="lazy" decoding="async" style="object-position: <?php echo esc_attr( $focus ); ?>">
<?php endif; ?>
</div>
<span class="wk-go" aria-hidden="true"><?php echo $go_svg; // phpcs:ignore ?></span>
</div>
<div class="wk-info">
<span class="wk-num" aria-hidden="true"><?php echo esc_html( $pad( $i + 1 ) ); ?></span>
<p class="wk-kind"><?php echo esc_html( $project['kind'] ?? '' ); ?></p>
<h2 class="wk-title"><?php echo esc_html( $project['title'] ?? '' ); ?><span class="mv-sr">: <?php echo esc_html( $sr ); ?></span></h2>
<p class="wk-role"><?php echo esc_html( $project['role'] ?? '' ); ?></p>
<?php if ( $tags ) : ?>
<ul class="wk-tags">
<?php foreach ( $tags as $tag ) : ?>
<li class="pg-tag"><?php echo esc_html( $tag ); ?></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
</div>
</a>
</li>
<?php endforeach; ?>
</ul>

<p class="wk-note"><?php echo esc_html( $note ); ?> <a href="<?php echo esc_url( $note_url ); ?>"><?php echo esc_html( $note_label ); ?></a></p>
</div>
</section>
<dialog class="wk-pop" id="wk-pop" aria-labelledby="wk-pop-title">
<button class="wk-pop-nav wk-pop-prev" type="button" aria-label="<?php echo esc_attr__( 'Previous project', 'maltavisions' ); ?>"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M14 8H3M7 3.5 2.5 8 7 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
<button class="wk-pop-nav wk-pop-next" type="button" aria-label="<?php echo esc_attr__( 'Next project', 'maltavisions' ); ?>"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
<div class="wk-pop-scroll">
<div class="wk-pop-bar">
<button class="wk-pop-x" type="button" data-wk-close aria-label="<?php echo esc_attr__( 'Close', 'maltavisions' ); ?>"><span class="mv-plus" aria-hidden="true"></span></button>
</div>
<div class="wk-pop-stage">
<div class="wk-pop-media" hidden></div>
<div class="wk-pop-copy">
<p class="wk-pop-kind"></p>
<h2 class="wk-pop-title" id="wk-pop-title" aria-live="polite"></h2>
<div class="wk-pop-content"></div>
<a class="wk-pop-link" hidden target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Visit the site', 'maltavisions' ); ?><?php echo mv_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
</div>
</div>
</div>
</dialog>
<script type="application/json" id="wk-pop-data"><?php echo wp_json_encode( $pop ); ?></script>
