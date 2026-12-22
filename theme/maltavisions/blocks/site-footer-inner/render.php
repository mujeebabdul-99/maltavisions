<?php
/**
 * Block: Site footer (inner pages). Native Gutenberg.
 *
 * Markup from site/*.html `<footer class="sf">`. Navigate and Legal come from menus.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$d        = mv_block_defaults( 'footerInner' );
$home_url = home_url( '/' );
$email    = mv_text( $attributes, 'email', $d['email'] );
$blurb    = mv_text( $attributes, 'blurb', $d['blurb'] );
$primary  = mv_nav_items( 'primary' );
$legal    = mv_nav_items( 'legal' );
$year     = date_i18n( 'Y' );
$arrow    = mv_icon( 'up' );
?>
<footer class="sf">
<div class="sf-wrap">
<div class="sf-top">
<h2 class="sf-lead"><?php echo esc_html( mv_text( $attributes, 'lead', $d['lead'] ) ); ?></h2>
<a class="sf-mail" href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
</div>
<div class="sf-grid">
<div class="sf-brand">
<a class="sf-logo" href="<?php echo esc_url( $home_url ); ?>" aria-label="MaltaVisions home"><?php echo mv_logo( '#171513', '34px' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<p class="sf-desc"><?php echo esc_html( $blurb ); ?></p>
</div>
<nav class="sf-group" aria-labelledby="sf-nav">
<h2 id="sf-nav">Navigate</h2>
<ul>
<?php foreach ( $primary as $item ) : ?>
<li><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></li>
<?php endforeach; ?>
</ul>
</nav>
<nav class="sf-group" aria-labelledby="sf-legal">
<h2 id="sf-legal">Legal</h2>
<ul>
<?php foreach ( $legal as $item ) : ?>
<li><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></li>
<?php endforeach; ?>
</ul>
</nav>
<a class="sf-green" href="https://www.thegreenwebfoundation.org/green-web-check/?url=maltavisions.com" target="_blank" rel="noopener noreferrer"><img decoding="async" src="<?php echo esc_url( 'https://app.greenweb.org/api/v3/greencheckimage/maltavisions.com?nocache=true' ); ?>" alt="<?php echo esc_attr__( 'This website runs on green hosting - verified by thegreenwebfoundation.org', 'maltavisions' ); ?>" width="200" height="95"></a>
</div>
<div class="sf-bottom">
<p>© <?php echo esc_html( $year ); ?> MaltaVisions</p>
<a href="<?php echo esc_url( mv_href( mv_text( $attributes, 'backUrl', $d['backUrl'] ) ) ); ?>"><?php echo esc_html( mv_text( $attributes, 'backLabel', $d['backLabel'] ) ); ?><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
</div>
</div>
</footer>
