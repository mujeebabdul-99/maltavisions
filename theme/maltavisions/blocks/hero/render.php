<?php
/**
 * Block: Hero (native Gutenberg).
 *
 * Markup from source/sections/03-hero.html. Copy comes from block attributes.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$d        = mv_block_defaults( 'hero' );
$eyebrow  = mv_text( $attributes, 'eyebrow', $d['eyebrow'] );
$line1    = mv_text( $attributes, 'titleLine1', $d['titleLine1'] );
$line2    = mv_text( $attributes, 'titleLine2', $d['titleLine2'] );
$lede     = mv_text( $attributes, 'lede', $d['lede'] );
$primary  = mv_text( $attributes, 'primaryLabel', $d['primaryLabel'] );
$primary_url = mv_text( $attributes, 'primaryUrl', $d['primaryUrl'] );
$secondary   = mv_text( $attributes, 'secondaryLabel', $d['secondaryLabel'] );
$secondary_url = mv_text( $attributes, 'secondaryUrl', $d['secondaryUrl'] );
$stage    = mv_text( $attributes, 'stageLabel', $d['stageLabel'] );
$projects = mv_items( $attributes, 'projects', $d['projects'] );
$projects = array_values( array_filter( $projects, 'is_array' ) );

$start = 0;
foreach ( $projects as $i => $project ) {
	if ( ! empty( $project['start'] ) ) {
		$start = $i;
		break;
	}
}

$active    = $projects[ $start ] ?? array();
$glass     = mv_decimal( $active['glass'] ?? 0.72, 0.72 );
$count     = count( $projects );
$js        = array();
foreach ( $projects as $project ) {
	$js[] = array(
		'title'     => (string) ( $project['title'] ?? '' ),
		'kind'      => (string) ( $project['kind'] ?? '' ),
		'role'      => (string) ( $project['role'] ?? '' ),
		'href'      => (string) ( $project['href'] ?? '' ),
		'linkLabel' => (string) ( $project['linkLabel'] ?? '' ),
		'tint'      => mv_color( $project['tint'] ?? '', '#211b12' ),
		'glass'     => (float) mv_decimal( $project['glass'] ?? 0.72, 0.72 ),
	);
}
?>
<section class="mv-hero"<?php echo mv_id_attr( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="mv-h1">
<?php foreach ( $projects as $i => $project ) : ?>
<div class="mv-glow<?php echo $i === $start ? ' is-active' : ''; ?>" style="background: radial-gradient(closest-side, <?php echo esc_attr( mv_color( $project['glow'] ?? '', '#b08a3e' ) ); ?>, transparent)" aria-hidden="true"></div>
<?php endforeach; ?>

<div class="mv-wrap">
<p class="mv-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
<h1 class="mv-h1" id="mv-h1"><span class="mv-l"><?php echo esc_html( $line1 ); ?></span> <span class="mv-l mv-l2"><?php echo esc_html( $line2 ); ?></span></h1>
<div class="mv-aside">
<p class="mv-lede"><?php echo esc_html( $lede ); ?></p>
<div class="mv-actions">
<a class="mv-btn mv-btn--primary" href="<?php echo esc_url( mv_href( $primary_url ) ); ?>"><?php echo esc_html( $primary ); ?><?php echo mv_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<a class="mv-btn mv-btn--ghost" href="<?php echo esc_url( mv_href( $secondary_url ) ); ?>"><?php echo esc_html( $secondary ); ?></a>
</div>
</div>

<div class="mv-stage" role="group" aria-label="<?php echo esc_attr( $stage ); ?>">
<div class="mv-stage-panel" aria-hidden="true"></div>
<div class="mv-stage-grid">
<div class="mv-info" style="--mv-glass-a: <?php echo esc_attr( $glass ); ?>">
<h2 class="mv-stage-label"><?php echo esc_html( $stage ); ?></h2>
<div class="mv-cap" id="mv-cap" aria-live="polite">
<p class="mv-meta"><?php echo esc_html( mv_num( $start + 1 ) . ' / ' . mv_num( max( 1, $count ) ) . ' · ' . (string) ( $active['kind'] ?? '' ) ); ?></p>
<h3 class="mv-cap-title"><?php echo esc_html( (string) ( $active['title'] ?? '' ) ); ?></h3>
<p class="mv-role"><?php echo esc_html( (string) ( $active['role'] ?? '' ) ); ?></p>
<a class="mv-cap-link" href="<?php echo esc_url( (string) ( $active['href'] ?? '' ) ); ?>"><?php echo esc_html( (string) ( $active['linkLabel'] ?? '' ) ); ?><span class="mv-sr">: <?php echo esc_html( (string) ( $active['title'] ?? '' ) ); ?></span><?php echo mv_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
</div>
<ul class="mv-sel" aria-label="Choose a project">
<?php foreach ( $projects as $i => $project ) : ?>
<li><button type="button" aria-pressed="<?php echo $i === $start ? 'true' : 'false'; ?>" aria-controls="mv-media mv-cap"><span class="mv-num" aria-hidden="true"><?php echo esc_html( mv_num( $i + 1 ) ); ?></span><span><?php echo esc_html( (string) ( $project['title'] ?? '' ) ); ?></span><span class="mv-dot" aria-hidden="true"></span></button></li>
<?php endforeach; ?>
</ul>
</div>
<div class="mv-media" id="mv-media">
<div class="mv-frame">
<div class="mv-shot">
<?php foreach ( $projects as $i => $project ) : ?>
<?php
$on   = $i === $start;
$dims = mv_media_dimensions( (int) ( $project['imageId'] ?? 0 ), (int) ( $project['width'] ?? 1800 ), (int) ( $project['height'] ?? 900 ) );
$url  = mv_media_url( (int) ( $project['imageId'] ?? 0 ), (string) ( $project['image'] ?? '' ) );
$alt  = (string) ( $project['alt'] ?? '' );
if ( '' === $alt ) {
	$alt = (string) ( $project['title'] ?? '' );
}
?>
<img class="mv-img<?php echo $on ? ' is-active' : ''; ?>" <?php echo $on ? 'fetchpriority="high"' : 'loading="lazy"'; ?> src="<?php echo esc_url( $url ); ?>" width="<?php echo (int) $dims[0]; ?>" height="<?php echo (int) $dims[1]; ?>" alt="<?php echo esc_attr( $alt ); ?>" aria-hidden="<?php echo $on ? 'false' : 'true'; ?>"<?php echo $on ? ' loading="eager"' : ''; ?> style="object-position: <?php echo esc_attr( mv_position( $project['focus'] ?? '', '50% 50%' ) ); ?>">
<?php endforeach; ?>
</div>
</div>
</div>
</div>
</div>
</div>
<script type="application/json" id="mv-hero-data"><?php echo wp_json_encode( array( 'projects' => $js, 'start' => $start ) ); ?></script>
</section>
