<?php
/**
 * Block: Contact (native Gutenberg, Contact Form 7).
 *
 * Markup from source/sections/10-contact.html.
 * The thank-you state is shown by view.js on CF7's wpcf7mailsent event.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$d      = mv_block_defaults( 'contact' );
$legacy = mv_legacy_acf( $attributes );
foreach ( array( 'eyebrow', 'title', 'lede', 'email' ) as $key ) {
	if ( ! array_key_exists( $key, $attributes ) && isset( $legacy[ $key ] ) && is_string( $legacy[ $key ] ) ) {
		$attributes[ $key ] = $legacy[ $key ];
	}
}
$eyebrow = mv_text( $attributes, 'eyebrow', $d['eyebrow'] );
$heading = mv_text( $attributes, 'title', $d['title'] );
$lede    = mv_text( $attributes, 'lede', $d['lede'] );
$email   = mv_text( $attributes, 'email', $d['email'] );
$form_id = mv_int( $attributes, 'formId', (int) $d['formId'] );
if ( ! $form_id && isset( $legacy['form'] ) && is_numeric( $legacy['form'] ) ) {
	$form_id = (int) $legacy['form'];
}
if ( ! $form_id ) {
	$form_id = (int) apply_filters( 'mv_default_contact_form_id', 0 );
}
$anchor  = mv_id_attr( $attributes, 'contact' );
$preview = defined( 'REST_REQUEST' ) && REST_REQUEST;
?>
<section class="ct"<?php echo $anchor; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="ct-title">
<div class="ct-wrap">

<div>
<p class="ct-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
<h2 class="ct-h2" id="ct-title"><?php echo esc_html( $heading ); ?></h2>
<p class="ct-lede"><?php echo esc_html( $lede ); ?></p>
<p class="ct-alt">Prefer email? <a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></p>
</div>

<div class="ct-card">
<?php
if ( $form_id && shortcode_exists( 'contact-form-7' ) ) {
	if ( $preview ) {
		echo '<p class="ct-note">Contact Form 7 form #' . (int) $form_id . ' renders here on the front end.</p>';
	} else {
		echo do_shortcode( '[contact-form-7 id="' . (int) $form_id . '" html_class="ct-form" html_name="book-a-call"]' );
	}
} elseif ( current_user_can( 'edit_posts' ) ) {
	echo '<p class="ct-note">Select a Contact Form 7 form in the block settings.</p>';
}
?>
<div class="ct-done" role="status" hidden>
<span class="ct-tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m6 12.5 4 4 8-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>
<h3>Thanks, <span data-ct-who></span>.</h3>
<p>We have your message and will reply to <span data-ct-email></span> to arrange a call.</p>
<button class="ct-reset" type="button">Send another message</button>
</div>
</div>

</div>
</section>
