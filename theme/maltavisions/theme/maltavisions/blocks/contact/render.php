<?php
/**
 * Block: Contact (Contact Form 7).
 *
 * Left column and card match the reference (source/sections/10-contact.html).
 * The form itself is a CF7 form built from cf7/book-a-call-form.txt, selected in the block sidebar.
 * The thank-you state (.ct-done) is shown by view.js on CF7's `wpcf7mailsent` event.
 *
 * Fields (acf-json/group_mv_contact.json): eyebrow, title, lede, email, form (CF7 form ID).
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview True in the editor.
 */
defined( 'ABSPATH' ) || exit;

$eyebrow = mv_field( 'eyebrow' ) ?: 'Contact';
$heading = mv_field( 'title' ) ?: 'Let’s talk about your project.';
$lede    = mv_field( 'lede' ) ?: 'Tell us a little about what you need. We will reply by email and arrange a call at a time that suits you.';
$email   = mv_field( 'email' ) ?: 'hello@maltavisions.com';
$form_id = (int) ( mv_field( 'form' ) ?: apply_filters( 'mv_default_contact_form_id', 0 ) );
$anchor  = ( is_array( $block ?? null ) ? ( $block['anchor'] ?? '' ) : ( $attributes['anchor'] ?? '' ) ) ?: 'contact';
?>
<section class="ct" id="<?php echo esc_attr( $anchor ); ?>" aria-labelledby="ct-title">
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
	if ( ! empty( $is_preview ) ) {
		// CF7 scripts do not run in the editor; show a static note instead of a dead form.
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
