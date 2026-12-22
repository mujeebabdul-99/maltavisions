<?php
/**
 * Block: Plugin pricing (native Gutenberg).
 *
 * Floating Links plans, kept as editable prices and feature lists.
 *
 * @package maltavisions
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow  = mv_about_str( $attributes, 'eyebrow', 'Plugin' );
$before   = mv_about_str( $attributes, 'titleBefore', 'Floating' );
$em       = mv_about_str( $attributes, 'titleEm', 'Links.' );
$lede     = mv_about_str( $attributes, 'lede', 'Floating back to top, go to bottom, next, previous and random post links on post pages. It works with custom post types too.' );
$plan_eye = mv_about_str( $attributes, 'planEyebrow', 'Pricing' );
$plan_h   = mv_about_str( $attributes, 'planTitle', 'Pick a plan.' );
$plan_in  = mv_about_str( $attributes, 'planIntro', 'Pay monthly, pay annually, or once.' );
$save     = mv_about_str( $attributes, 'saveLabel', 'Save up to 74%' );
$billing  = mv_about_str( $attributes, 'defaultBilling', 'monthly' );
$sites    = mv_about_str( $attributes, 'defaultSites', '10' );
$free_n   = mv_about_str( $attributes, 'freeName', 'Free' );
$free_cta = mv_about_str( $attributes, 'freeCta', 'Download' );
$free_url = isset( $attributes['freeUrl'] ) && is_string( $attributes['freeUrl'] ) ? $attributes['freeUrl'] : '';
$pro_n    = mv_about_str( $attributes, 'proName', 'Professional' );
$pro_b    = mv_about_str( $attributes, 'proBadge', 'Featured' );
$pro_cta  = mv_about_str( $attributes, 'proCta', 'Get Started' );
$pro_url  = isset( $attributes['proUrl'] ) && is_string( $attributes['proUrl'] ) ? $attributes['proUrl'] : '';
$free     = mv_about_list( $attributes, 'freeFeatures', mv_plugin_free_features() );
$pro      = mv_about_list( $attributes, 'proFeatures', mv_plugin_pro_features() );
$prices   = mv_about_list( $attributes, 'prices', mv_plugin_prices_default() );

$bill_labels = array(
	'monthly'  => __( 'Pay monthly', 'maltavisions' ),
	'annually' => __( 'Pay annually', 'maltavisions' ),
	'lifetime' => __( 'Lifetime', 'maltavisions' ),
);
$bills      = array();
$counts     = array();
foreach ( $prices as $price ) {
	if ( ! is_array( $price ) ) {
		continue;
	}
	$bill = isset( $price['billing'] ) ? (string) $price['billing'] : '';
	$site = isset( $price['sites'] ) ? (string) $price['sites'] : '';
	if ( '' !== $bill && ! isset( $bills[ $bill ] ) ) {
		$bills[ $bill ] = isset( $bill_labels[ $bill ] ) ? $bill_labels[ $bill ] : ucfirst( $bill );
	}
	if ( '' !== $site && ! in_array( $site, $counts, true ) ) {
		$counts[] = $site;
	}
}
if ( ! $bills ) {
	$bills = $bill_labels;
}
if ( ! $counts ) {
	$counts = array( '1', '5', '10' );
}

/**
 * Feature list.
 *
 * @param array  $features Feature labels.
 * @param string $class    List class.
 */
$feature_list = static function ( $features ) {
	echo '<ul class="fl-feats">';
	foreach ( $features as $feature ) {
		if ( ! is_string( $feature ) || '' === $feature ) {
			continue;
		}
		echo '<li>' . mv_icon( 'tick' ) . '<span>' . esc_html( $feature ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</ul>';
};

/**
 * Call to action. A blank URL stays a button, so we do not invent a checkout link.
 *
 * @param string $label Button label.
 * @param string $url   Optional URL.
 */
$cta = static function ( $label, $url ) {
	if ( '' === $label ) {
		return;
	}
	if ( '' === trim( $url ) ) {
		echo '<button class="mv-btn mv-btn--line" type="button">' . esc_html( $label ) . '</button>';
		return;
	}
	echo '<a class="mv-btn mv-btn--line" href="' . esc_url( mv_href( $url ) ) . '">' . esc_html( $label ) . '</a>';
};
?>
<section class="pg-hero" aria-labelledby="fl-title">
<div class="mv-wrap">
<p class="pg-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
<h1 class="pg-h1" id="fl-title"><?php echo esc_html( $before ); ?> <em><?php echo esc_html( $em ); ?></em></h1>
<p class="pg-lede"><?php echo esc_html( $lede ); ?></p>
</div>
</section>
<section class="pg-sec pg-sec--paper" aria-labelledby="fl-plans-title">
<div class="mv-wrap fl" data-fl data-billing="<?php echo esc_attr( $billing ); ?>" data-sites="<?php echo esc_attr( $sites ); ?>">
<div class="pg-intro">
<div>
<p class="pg-eyebrow"><?php echo esc_html( $plan_eye ); ?></p>
<h2 class="pg-h2" id="fl-plans-title"><?php echo esc_html( $plan_h ); ?></h2>
</div>
<p><?php echo esc_html( $plan_in ); ?></p>
</div>
<div class="fl-controls">
<div class="fl-bill" role="group" aria-label="<?php echo esc_attr__( 'Billing', 'maltavisions' ); ?>">
<?php foreach ( $bills as $key => $label ) : ?>
<button type="button" data-bill="<?php echo esc_attr( $key ); ?>" aria-pressed="<?php echo $key === $billing ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?><?php if ( 'annually' === $key && '' !== $save ) : ?> <span class="fl-save"><?php echo esc_html( $save ); ?></span><?php endif; ?></button>
<?php endforeach; ?>
</div>
<div class="fl-sites" role="group" aria-label="<?php echo esc_attr__( 'Sites', 'maltavisions' ); ?>">
<?php foreach ( $counts as $count ) : ?>
<button type="button" data-site="<?php echo esc_attr( $count ); ?>" aria-pressed="<?php echo (string) $count === (string) $sites ? 'true' : 'false'; ?>"><?php echo esc_html( sprintf( 1 === (int) $count ? __( '%s site', 'maltavisions' ) : __( '%s sites', 'maltavisions' ), $count ) ); ?></button>
<?php endforeach; ?>
</div>
</div>
<ul class="fl-plans">
<li class="fl-plan">
<p class="fl-name"><?php echo esc_html( $free_n ); ?></p>
<p class="fl-price"><b><?php echo esc_html( $free_n ); ?></b></p>
<?php $feature_list( $free ); ?>
<?php $cta( $free_cta, $free_url ); ?>
</li>
<?php foreach ( $prices as $price ) : ?>
<?php
if ( ! is_array( $price ) ) {
	continue;
}
$bill = isset( $price['billing'] ) ? (string) $price['billing'] : '';
$site = isset( $price['sites'] ) ? (string) $price['sites'] : '';
$was  = isset( $price['was'] ) ? (string) $price['was'] : '';
$now  = isset( $price['now'] ) ? (string) $price['now'] : '';
$per  = isset( $price['period'] ) ? (string) $price['period'] : '';
if ( '' === $now ) {
	continue;
}
$on = $bill === $billing && $site === (string) $sites;
?>
<li class="fl-plan fl-pro" data-billing="<?php echo esc_attr( $bill ); ?>" data-sites="<?php echo esc_attr( $site ); ?>"<?php echo $on ? '' : ' hidden'; ?>>
<?php if ( '' !== $pro_b ) : ?>
<p class="fl-badge"><?php echo esc_html( $pro_b ); ?></p>
<?php endif; ?>
<p class="fl-name"><?php echo esc_html( $pro_n ); ?></p>
<p class="fl-price"><?php if ( '' !== $was ) : ?><s><?php echo esc_html( $was ); ?></s><?php endif; ?><b><?php echo esc_html( $now ); ?></b><?php if ( '' !== $per ) : ?><span><?php echo esc_html( $per ); ?></span><?php endif; ?></p>
<?php $feature_list( $pro ); ?>
<?php $cta( $pro_cta, $pro_url ); ?>
</li>
<?php endforeach; ?>
</ul>
</div>
</section>
