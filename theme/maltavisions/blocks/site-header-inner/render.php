<?php
/**
 * Block: Site header + menu (inner pages). Native Gutenberg.
 *
 * Markup from site/*.html `.sh` wrapper. Nav from Appearance → Menus (primary).
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$d           = mv_block_defaults( 'header' );
$home_url    = home_url( '/' );
$cta_url     = mv_text( $attributes, 'ctaUrl', $d['ctaUrl'] );
$contact_url = '' === $cta_url ? mv_contact_url() : $cta_url;
$cta_label   = mv_text( $attributes, 'ctaLabel', $d['ctaLabel'] );
$menu_note   = mv_text( $attributes, 'menuNote', $d['menuNote'] );
$email       = mv_text( $attributes, 'email', $d['email'] );
$nav         = mv_nav_items( 'primary' );
$arrow       = mv_icon( 'arrow' );
?>
<div class="sh">
<a class="mv-skip" href="#main">Skip to content</a>

<header class="mv-header">
<div class="mv-wrap sh-bar">
<a class="mv-logo" href="<?php echo esc_url( $home_url ); ?>" aria-label="MaltaVisions home"><?php echo mv_logo( '#f6f2ec', 'var(--mv-logo-h)' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<div class="sh-actions">
<a class="mv-pill mv-cta-top" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
<button class="mv-menu-btn" type="button" aria-expanded="false" aria-controls="mv-menu">Menu<span class="mv-plus" aria-hidden="true"></span></button>
</div>
</div>
</header>

<div class="mv-menu" id="mv-menu" role="dialog" aria-modal="true" aria-label="Site menu" aria-hidden="true">
<div class="mv-menu-top">
<div class="mv-wrap sh-bar">
<a class="mv-logo" href="<?php echo esc_url( $home_url ); ?>" aria-label="MaltaVisions home"><?php echo mv_logo( '#f6f2ec', 'var(--mv-logo-h)' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<button class="mv-close" type="button">Close<span class="mv-plus" aria-hidden="true"></span></button>
</div>
</div>
<div class="mv-wrap mv-menu-body">
<nav aria-label="Site">
<ul class="mv-menu-links">
<?php foreach ( $nav as $i => $item ) : ?>
<?php
$current = mv_nav_item_is_current( $item );
$num     = mv_num( $i + 1 );
?>
<li><a href="<?php echo esc_url( $item['url'] ); ?>" aria-current="<?php echo $current ? 'page' : 'false'; ?>"><span class="mv-menu-num" aria-hidden="true"><?php echo esc_html( $num ); ?></span><span class="mv-menu-label"><?php echo esc_html( $item['title'] ); ?></span></a></li>
<?php endforeach; ?>
</ul>
</nav>
<div class="mv-menu-foot">
<a class="mv-btn mv-btn--primary mv-menu-cta" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $cta_label ); ?><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<a class="mv-menu-mail" href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
<p class="mv-menu-note"><?php echo esc_html( $menu_note ); ?></p>
</div>
</div>
</div>
</div>
