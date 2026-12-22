<?php
/**
 * Block: About team (native Gutenberg).
 *
 * Portraits from the current maltavisions.com/about/ team, without Fasih.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = mv_about_str( $attributes, 'eyebrow', 'Our team' );
$members = mv_about_list( $attributes, 'members', mv_about_default_team() );
?>
<section class="pg-sec" aria-labelledby="ab-team-title">
<div class="mv-wrap">
<p class="pg-eyebrow" id="ab-team-title"><?php echo esc_html( $eyebrow ); ?></p>
<ul class="ab-team">
<?php foreach ( $members as $member ) : ?>
<?php
if ( ! is_array( $member ) ) {
	continue;
}
$name     = isset( $member['name'] ) ? trim( (string) $member['name'] ) : '';
$role     = isset( $member['role'] ) ? trim( (string) $member['role'] ) : '';
$initials = isset( $member['initials'] ) ? trim( (string) $member['initials'] ) : '';
$image_id = isset( $member['imageId'] ) ? (int) $member['imageId'] : 0;
$file     = isset( $member['image'] ) ? (string) $member['image'] : '';
if ( '' === $name ) {
	continue;
}
$photo = $image_id ? wp_get_attachment_image( $image_id, 'medium_large', false, array( 'alt' => $name ) ) : '';
if ( ! $photo && $file ) {
	$src = mv_about_portrait_url( $file );
	if ( $src ) {
		$photo = '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $name ) . '">';
	}
}
?>
<li>
<div class="ab-team-photo">
<?php if ( $photo ) : ?>
<?php echo $photo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
<?php else : ?>
<span class="ab-team-initials" aria-hidden="true"><?php echo esc_html( $initials ); ?></span>
<?php endif; ?>
</div>
<b><?php echo esc_html( $name ); ?></b>
<?php if ( '' !== $role ) : ?>
<span><?php echo esc_html( $role ); ?></span>
<?php endif; ?>
</li>
<?php endforeach; ?>
</ul>
</div>
</section>
