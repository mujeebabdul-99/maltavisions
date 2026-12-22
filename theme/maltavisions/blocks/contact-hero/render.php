<?php
/**
 * Block: Contact hero (native Gutenberg).
 *
 * Markup from site/contact.html `<section class="pg-hero">`.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = mv_about_str( $attributes, 'eyebrow', 'Contact' );
$before  = mv_about_str( $attributes, 'titleBefore', 'Let’s' );
$em      = mv_about_str( $attributes, 'titleEm', 'talk.' );
$lede    = mv_about_str( $attributes, 'lede', 'Tell us what you are planning, or what is not working. Pick the way that suits you and a real person will reply.' );
$ways  = mv_about_list( $attributes, 'ways', mv_contact_ways_default() );
$icons = array( 'calendar', 'mail', 'tool' );
?>
<section class="pg-hero cp" aria-labelledby="cp-title">
<div class="mv-wrap">
<p class="pg-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
<h1 class="pg-h1 cp-h1" id="cp-title"><?php echo esc_html( $before ); ?> <em><?php echo esc_html( $em ); ?></em></h1>
<p class="pg-lede"><?php echo esc_html( $lede ); ?></p>
<ul class="cp-ways">
<?php foreach ( $ways as $way ) : ?>
<?php
if ( ! is_array( $way ) ) {
	continue;
}
$title = isset( $way['title'] ) ? (string) $way['title'] : '';
$text  = isset( $way['text'] ) ? (string) $way['text'] : '';
$href  = isset( $way['href'] ) ? (string) $way['href'] : '';
$icon  = isset( $way['icon'] ) ? (string) $way['icon'] : 'calendar';
$phone = isset( $way['phone'] ) ? trim( (string) $way['phone'] ) : '';
$tel   = preg_replace( '/[^\d+]/', '', $phone );
if ( '' !== $phone && '' !== $tel ) {
	$href = 'tel:' . $tel;
}
if ( ! in_array( $icon, $icons, true ) ) {
	$icon = 'calendar';
}
if ( '' === $title ) {
	continue;
}
?>
<li class="cp-way"><a href="<?php echo esc_url( mv_href( $href ) ); ?>">
<span class="cp-ico" aria-hidden="true"><?php echo mv_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
<span class="cp-go" aria-hidden="true"><?php echo mv_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
<h2><?php echo esc_html( $title ); ?></h2>
<?php if ( '' !== $text ) : ?>
<p><?php echo esc_html( $text ); ?></p>
<?php endif; ?>
</a></li>
<?php endforeach; ?>
</ul>
</div>
</section>
