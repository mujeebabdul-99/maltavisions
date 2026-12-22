<?php
/**
 * Block: About founder (native Gutenberg).
 *
 * Markup from site/about.html founder section.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow   = mv_about_str( $attributes, 'eyebrow', 'About CEO' );
$note      = mv_about_str( $attributes, 'note', "I am a FullStack WordPress developer, customer support, and relationships ninja.\n\nI am a community enthusiast, founder of WordPress Islamabad and Rawalpindi meetup, and Lead organizer of WordCamp Isb 2018. Passionate about coding, customer support, WordPress, and the community.\n\nI have worked with EleganThemes, WPMUDEV, and Automattic as a WordPress developer and Happiness Engineer (customer support)." );
$is_ph     = ! empty( $attributes['notePlaceholder'] );
$name      = mv_about_str( $attributes, 'name', 'Sajid Javed' );
$role      = mv_about_str( $attributes, 'role', 'CEO of MaltaVisions' );
$initials  = mv_about_str( $attributes, 'initials', 'SJ' );
$caption   = mv_about_str( $attributes, 'portraitCaption', '[Portrait of Sajid]' );
$image_id  = isset( $attributes['imageId'] ) ? (int) $attributes['imageId'] : 0;
$image_alt = mv_about_str( $attributes, 'imageAlt', 'Sajid Javed' );
$li_label  = mv_about_str( $attributes, 'linkedinLabel', 'Connect on LinkedIn' );
$li_url    = mv_about_str( $attributes, 'linkedinUrl', 'https://pk.linkedin.com/in/sajid-javed' );
$image     = $image_id ? wp_get_attachment_image(
	$image_id,
	'large',
	false,
	array(
		'alt' => $image_alt,
	)
) : '';
if ( ! $image ) {
	$src = mv_about_portrait_url( 'sajid.png' );
	if ( $src ) {
		$image = '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $image_alt ) . '">';
	}
}
?>
<section class="pg-sec pg-sec--paper" aria-labelledby="ab-founder-title">
<div class="mv-wrap ab-founder">
<div class="ab-photo">
<?php if ( $image ) : ?>
<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
<?php else : ?>
<div class="ab-photo-in"><div><span class="ab-initials" aria-hidden="true"><?php echo esc_html( $initials ); ?></span><small><?php echo esc_html( $caption ); ?></small></div></div>
<?php endif; ?>
</div>
<div>
<p class="pg-eyebrow" id="ab-founder-title"><?php echo esc_html( $eyebrow ); ?></p>
<div class="ab-note">
<?php if ( $is_ph ) : ?>
<p><em class="pg-ph"><?php echo esc_html( $note ); ?></em></p>
<?php else : ?>
<?php foreach ( preg_split( "/\n\s*\n/", trim( $note ) ) as $paragraph ) : ?>
<?php $paragraph = trim( $paragraph ); if ( '' === $paragraph ) { continue; } ?>
<p><?php echo esc_html( $paragraph ); ?></p>
<?php endforeach; ?>
<?php endif; ?>
</div>
<div class="ab-who">
<div><b><?php echo esc_html( $name ); ?></b><span><?php echo esc_html( $role ); ?></span></div>
<a class="mv-btn mv-btn--line" href="<?php echo esc_url( $li_url ); ?>"><?php echo esc_html( $li_label ); ?></a>
</div>
</div>
</div>
</section>
