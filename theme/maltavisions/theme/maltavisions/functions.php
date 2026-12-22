<?php
/**
 * MaltaVisions theme bootstrap.
 *
 * @package maltavisions
 */

defined( 'ABSPATH' ) || exit;

define( 'MV_VERSION', wp_get_theme()->get( 'Version' ) );

/* ---------- Theme setup ---------- */
add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'editor-styles' );
		// Same CSS in the editor so ACF block previews match the front end.
		add_editor_style( array( 'assets/css/tokens.css', 'assets/css/shell.css' ) );
		register_nav_menus(
			array(
				'primary' => __( 'Primary menu', 'maltavisions' ),
				'legal'   => __( 'Legal menu', 'maltavisions' ),
			)
		);
	}
);

/* ---------- Front-end assets ---------- */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'mv-tokens', get_theme_file_uri( 'assets/css/tokens.css' ), array(), MV_VERSION );
		wp_enqueue_style( 'mv-shell', get_theme_file_uri( 'assets/css/shell.css' ), array( 'mv-tokens' ), MV_VERSION );
		wp_enqueue_script(
			'mv-site',
			get_theme_file_uri( 'assets/js/site.js' ),
			array(),
			MV_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

// The design ships its own skip link (.mv-skip) in the header block.
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
remove_action( 'wp_footer', 'the_block_template_skip_link' );

// The reference wraps the whole page in .mv-page; on WordPress that class sits on <body>.
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'mv-page';
		return $classes;
	}
);

/* ---------- Blocks ----------
 * Each block.json has an "acf" key (ACF PRO renders it with fields) and a core "render" key
 * (same render.php), so the page still renders if ACF is deactivated. */
add_action(
	'init',
	function () {
		foreach ( glob( get_theme_file_path( 'blocks/*/block.json' ) ) as $file ) {
			register_block_type( dirname( $file ) );
		}
	}
);

add_filter(
	'block_categories_all',
	function ( $categories ) {
		array_unshift(
			$categories,
			array(
				'slug'  => 'maltavisions',
				'title' => 'MaltaVisions',
			)
		);
		return $categories;
	}
);

// ACF local JSON lives in the theme so field groups are versioned with the code.
add_filter(
	'acf/settings/save_json',
	function () {
		return get_theme_file_path( 'acf-json' );
	}
);
add_filter(
	'acf/settings/load_json',
	function ( $paths ) {
		$paths[] = get_theme_file_path( 'acf-json' );
		return $paths;
	}
);

/* ---------- Contact Form 7 ---------- */
add_filter( 'wpcf7_autop_or_not', '__return_false' ); // No <p>/<br> injected into the form template.
add_filter( 'wpcf7_load_css', '__return_false' );     // Styling comes from blocks/contact/style.css.

/* ---------- Helpers ---------- */

/**
 * Inline MaltaVisions logo (coral M + wordmark).
 *
 * @param string $word   Wordmark colour, e.g. '#f6f2ec' on dark, '#171513' on light.
 * @param string $height CSS height, e.g. 'var(--mv-logo-h)' or '34px'.
 * @return string SVG markup.
 */
function mv_logo( $word = '#f6f2ec', $height = 'var(--mv-logo-h)' ) {
	static $svg = null;
	if ( null === $svg ) {
		$svg = (string) file_get_contents( get_theme_file_path( 'assets/logo/logo-inline.svg' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return strtr(
		$svg,
		array(
			'{{word}}' => esc_attr( $word ),
			'{{h}}'    => esc_attr( $height ),
		)
	);
}

/**
 * ACF get_field() that degrades to null when ACF is inactive, so blocks fall back to their default copy.
 *
 * @param string $name Field name.
 * @return mixed
 */
function mv_field( $name ) {
	return function_exists( 'get_field' ) ? get_field( $name ) : null;
}
