<?php
/**
 * Block: Site footer (landing). Native Gutenberg.
 *
 * Markup from source/sections/11-footer.html.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$d        = mv_block_defaults( 'footer' );
$email    = mv_text( $attributes, 'email', $d['email'] );
$navigate = array_values( array_filter( mv_items( $attributes, 'navigate', $d['navigate'] ), 'is_array' ) );
$legal    = array_values( array_filter( mv_items( $attributes, 'legal', $d['legal'] ), 'is_array' ) );
$year     = date_i18n( 'Y' );
$up       = mv_icon( 'up' );
?>
<footer class="mv-footer">
<div class="mv-wrap">
<div class="mv-footer-top">
<h2 class="mv-lead"><?php echo esc_html( mv_text( $attributes, 'lead', $d['lead'] ) ); ?></h2>
<a class="mv-mail" href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
</div>
<div class="mv-fgrid">
<div class="mv-fbrand">
<a class="mv-logo" href="<?php echo esc_url( mv_href( mv_text( $attributes, 'logoUrl', $d['logoUrl'] ) ) ); ?>" aria-label="MaltaVisions home"><?php echo mv_logo( '#171513', '34px' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<p class="mv-desc"><?php echo esc_html( mv_text( $attributes, 'blurb', $d['blurb'] ) ); ?></p>
</div>
<nav class="mv-fgroup" aria-labelledby="mv-fg-nav">
<h2 id="mv-fg-nav">Navigate</h2>
<ul>
<?php foreach ( $navigate as $item ) : ?>
<li><a href="<?php echo esc_url( (string) ( $item['url'] ?? '' ) ); ?>"><?php echo esc_html( (string) ( $item['title'] ?? '' ) ); ?></a></li>
<?php endforeach; ?>
</ul>
</nav>
<nav class="mv-fgroup" aria-labelledby="mv-fg-legal">
<h2 id="mv-fg-legal">Legal</h2>
<ul>
<?php foreach ( $legal as $item ) : ?>
<li><a href="<?php echo esc_url( (string) ( $item['url'] ?? '' ) ); ?>"><?php echo esc_html( (string) ( $item['title'] ?? '' ) ); ?></a></li>
<?php endforeach; ?>
</ul>
</nav>
<a class="mv-green" href="https://www.thegreenwebfoundation.org/green-web-check/?url=maltavisions.com" target="_blank" rel="noopener noreferrer"><img decoding="async" src="<?php echo esc_url( 'https://app.greenweb.org/api/v3/greencheckimage/maltavisions.com?nocache=true' ); ?>" alt="<?php echo esc_attr__( 'This website runs on green hosting - verified by thegreenwebfoundation.org', 'maltavisions' ); ?>" width="200" height="95"></a>
</div>
<div class="mv-fbottom">
<p style="margin: 0">© <?php echo esc_html( $year ); ?> MaltaVisions</p>
<a href="<?php echo esc_url( mv_href( mv_text( $attributes, 'backUrl', $d['backUrl'] ) ) ); ?>"><?php echo esc_html( mv_text( $attributes, 'backLabel', $d['backLabel'] ) ); ?><?php echo $up; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
</div>
</div>
</footer>
