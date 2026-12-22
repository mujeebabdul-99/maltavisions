<?php
/**
 * Block: About client list (native Gutenberg).
 *
 * Markup from site/about.html client section.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = mv_about_str( $attributes, 'eyebrow', 'Some of the teams we’ve built for' );
$clients = mv_about_list(
	$attributes,
	'clients',
	array(
		array( 'name' => 'Guardian Angel', 'url' => 'https://www.guardianangeldevices.com/' ),
		array( 'name' => 'New England Conservatory', 'url' => 'https://necmusic.edu/' ),
		array( 'name' => 'Fairwave', 'url' => 'https://fairwave.com/' ),
		array( 'name' => 'SpecterAI', 'url' => 'https://specterai.ai/' ),
	)
);
$button_label = mv_about_str( $attributes, 'buttonLabel', 'See all work' );
$button_url   = isset( $attributes['buttonUrl'] ) && is_string( $attributes['buttonUrl'] ) && '' !== $attributes['buttonUrl']
	? $attributes['buttonUrl']
	: home_url( '/portfolios/' );
?>
<section class="pg-sec" aria-labelledby="ab-clients-title">
<div class="mv-wrap">
<p class="pg-eyebrow" id="ab-clients-title"><?php echo esc_html( $eyebrow ); ?></p>
<ul class="ab-clients">
<?php foreach ( $clients as $client ) : ?>
<?php
if ( ! is_array( $client ) ) {
	continue;
}
$name = isset( $client['name'] ) ? (string) $client['name'] : '';
$url  = isset( $client['url'] ) ? (string) $client['url'] : '';
if ( '' === $name ) {
	continue;
}
?>
<li><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $name ); ?></a></li>
<?php endforeach; ?>
</ul>
<div class="pg-actions" style="margin-top: 48px"><a class="mv-btn mv-btn--ghost" href="<?php echo esc_url( $button_url ); ?>"><?php echo esc_html( $button_label ); ?><?php echo mv_about_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></div>
</div>
</section>
