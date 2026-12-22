<?php
/**
 * Menu helpers for inner header/footer (reference markup, not wp_nav_menu()).
 *
 * @package maltavisions
 */

defined( 'ABSPATH' ) || exit;

/**
 * Page ID by path, or 0.
 *
 * @param string $path Page slug/path.
 * @return int
 */
function mv_page_id( $path ) {
	$page = get_page_by_path( $path );
	return $page ? (int) $page->ID : 0;
}

/**
 * Default primary nav (matches site/*.html), used when the Primary menu is empty.
 *
 * @return array<int, array{title:string,url:string,object_id:int}>
 */
function mv_default_primary_nav() {
	return array(
		array(
			'title'     => 'Work',
			'url'       => home_url( '/portfolios/' ),
			'object_id' => mv_page_id( 'portfolios' ),
		),
		array(
			'title'     => 'Services',
			'url'       => home_url( '/our-services/' ),
			'object_id' => mv_page_id( 'our-services' ),
		),
		array(
			'title'     => 'Products',
			'url'       => 'https://easysocialfeed.com/',
			'object_id' => 0,
		),
		array(
			'title'     => 'About',
			'url'       => home_url( '/about/' ),
			'object_id' => mv_page_id( 'about' ),
		),
		array(
			'title'     => 'Contact',
			'url'       => home_url( '/contact/' ),
			'object_id' => mv_page_id( 'contact' ),
		),
	);
}

/**
 * Default legal nav.
 *
 * @return array<int, array{title:string,url:string,object_id:int}>
 */
function mv_default_legal_nav() {
	return array(
		array(
			'title'     => 'Privacy policy',
			'url'       => home_url( '/privacy-policy/' ),
			'object_id' => mv_page_id( 'privacy-policy' ),
		),
		array(
			'title'     => 'Terms of service',
			'url'       => home_url( '/privacy-policy/#terms' ),
			'object_id' => mv_page_id( 'privacy-policy' ),
		),
	);
}

/**
 * Nav items for a theme location, with reference fallbacks.
 *
 * @param string $location Menu location slug.
 * @return array<int, array{title:string,url:string,object_id:int}>
 */
function mv_nav_items( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return 'legal' === $location ? mv_default_legal_nav() : mv_default_primary_nav();
	}

	$raw = wp_get_nav_menu_items( (int) $locations[ $location ] );
	if ( empty( $raw ) ) {
		return 'legal' === $location ? mv_default_legal_nav() : mv_default_primary_nav();
	}

	$items = array();
	foreach ( $raw as $item ) {
		if ( (int) $item->menu_item_parent !== 0 ) {
			continue;
		}
		$items[] = array(
			'title'     => $item->title,
			'url'       => $item->url,
			'object_id' => (int) $item->object_id,
		);
	}

	return $items ? $items : ( 'legal' === $location ? mv_default_legal_nav() : mv_default_primary_nav() );
}

/**
 * Whether a nav item is the current page (or Work on a portfolio single).
 *
 * @param array{title:string,url:string,object_id:int} $item Nav item.
 * @return bool
 */
function mv_nav_item_is_current( $item ) {
	$qid = (int) get_queried_object_id();
	if ( ! empty( $item['object_id'] ) && $qid && (int) $item['object_id'] === $qid ) {
		return true;
	}

	// Work stays current on case-study singles.
	if ( is_singular( 'portfolio' ) ) {
		$path = wp_parse_url( $item['url'], PHP_URL_PATH );
		if ( is_string( $path ) && preg_match( '#/portfolios/?$#', $path ) ) {
			return true;
		}
	}

	if ( empty( $item['url'] ) || '#' === $item['url'] ) {
		return false;
	}

	$item_path = untrailingslashit( (string) wp_parse_url( $item['url'], PHP_URL_PATH ) );
	$req_path  = '';
	if ( isset( $_SERVER['REQUEST_URI'] ) ) {
		$req_path = untrailingslashit( (string) wp_parse_url( home_url( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	}

	return $item_path && $req_path && $item_path === $req_path;
}

/**
 * Contact URL used by header CTAs.
 *
 * @return string
 */
function mv_contact_url() {
	$page = get_page_by_path( 'contact' );
	return $page ? get_permalink( $page ) : home_url( '/contact/' );
}
