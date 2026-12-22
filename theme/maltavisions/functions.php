<?php
/**
 * MaltaVisions theme bootstrap.
 *
 * @package maltavisions
 */

defined( 'ABSPATH' ) || exit;

define( 'MV_VERSION', wp_get_theme()->get( 'Version' ) );

require get_theme_file_path( 'inc/attrs.php' );
require get_theme_file_path( 'inc/markup.php' );
require get_theme_file_path( 'inc/landing-defaults.php' );
require get_theme_file_path( 'inc/nav.php' );
require get_theme_file_path( 'inc/work-projects.php' );
require get_theme_file_path( 'inc/about.php' );
require get_theme_file_path( 'inc/pages.php' );
require get_theme_file_path( 'inc/astro-revalidate.php' );

/* ---------- Theme setup ---------- */
add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'editor-styles' );
		// Same CSS in the editor so block previews match the front end.
		add_editor_style( array( 'assets/css/tokens.css', 'assets/css/shell.css', 'assets/css/site.css', 'assets/css/editor.css' ) );
		register_nav_menus(
			array(
				'primary' => __( 'Primary menu', 'maltavisions' ),
				'legal'   => __( 'Legal menu', 'maltavisions' ),
			)
		);
	}
);

/**
 * Enqueue style handles registered on a block type (and nested blocks).
 *
 * @param array $blocks Parsed blocks.
 */
function mv_enqueue_block_styles_recursive( $blocks ) {
	$registry = WP_Block_Type_Registry::get_instance();
	foreach ( $blocks as $block ) {
		if ( ! empty( $block['blockName'] ) ) {
			$type = $registry->get_registered( $block['blockName'] );
			if ( $type ) {
				foreach ( array( 'style_handles', 'view_style_handles' ) as $prop ) {
					if ( empty( $type->$prop ) || ! is_array( $type->$prop ) ) {
						continue;
					}
					foreach ( $type->$prop as $handle ) {
						wp_enqueue_style( $handle );
					}
				}
			}
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			mv_enqueue_block_styles_recursive( $block['innerBlocks'] );
		}
	}
}

/* ---------- Front-end assets ---------- */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'mv-tokens', get_theme_file_uri( 'assets/css/tokens.css' ), array(), MV_VERSION );

		if ( is_front_page() ) {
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
		} else {
			wp_enqueue_style( 'mv-site', get_theme_file_uri( 'assets/css/site.css' ), array( 'mv-tokens' ), MV_VERSION );
			wp_enqueue_script(
				'mv-site-pages',
				get_theme_file_uri( 'assets/js/site-pages.js' ),
				array(),
				MV_VERSION,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}

		// Block.json styles are registered but not always printed for dynamic blocks; enqueue when used.
		$post = get_post();
		if ( ! ( $post instanceof WP_Post ) ) {
			$qid = (int) get_queried_object_id();
			$post = $qid ? get_post( $qid ) : null;
		}
		if ( $post instanceof WP_Post && ! empty( $post->post_content ) ) {
			mv_enqueue_block_styles_recursive( parse_blocks( $post->post_content ) );
		}

		// Guarantee page CSS for Work (and its contact band) on /portfolios/.
		if ( is_page( 'portfolios' ) ) {
			wp_enqueue_style(
				'mv-work-index-page',
				get_theme_file_uri( 'blocks/work-index/style.css' ),
				array( 'mv-site' ),
				MV_VERSION
			);
			wp_enqueue_style(
				'mv-contact-page',
				get_theme_file_uri( 'blocks/contact/style.css' ),
				array( 'mv-site' ),
				MV_VERSION
			);
		}

		if ( is_page( 'about' ) ) {
			wp_enqueue_style(
				'mv-about-page',
				get_theme_file_uri( 'blocks/about-hero/style.css' ),
				array( 'mv-site' ),
				MV_VERSION
			);
			wp_enqueue_style(
				'mv-contact-page',
				get_theme_file_uri( 'blocks/contact/style.css' ),
				array( 'mv-site' ),
				MV_VERSION
			);
		}

		if ( is_page( 'our-services' ) ) {
			foreach ( array( 'services-hero', 'services-pillars', 'ways-to-work', 'more-services', 'process', 'faq', 'contact' ) as $block ) {
				wp_enqueue_style(
					'mv-' . $block . '-page',
					get_theme_file_uri( 'blocks/' . $block . '/style.css' ),
					array( 'mv-site' ),
					MV_VERSION
				);
			}
		}

		if ( is_page( 'contact' ) ) {
			foreach ( array( 'contact-hero', 'contact', 'next-steps', 'faq' ) as $block ) {
				wp_enqueue_style(
					'mv-' . $block . '-page',
					get_theme_file_uri( 'blocks/' . $block . '/style.css' ),
					array( 'mv-site' ),
					MV_VERSION
				);
			}
		}

		if ( is_page( 'privacy-policy' ) ) {
			wp_enqueue_style(
				'mv-legal-page',
				get_theme_file_uri( 'blocks/legal/style.css' ),
				array( 'mv-site' ),
				MV_VERSION
			);
		}

		if ( is_page( 'floating-links' ) ) {
			wp_enqueue_style(
				'mv-plugin-pricing-page',
				get_theme_file_uri( 'blocks/plugin-pricing/style.css' ),
				array( 'mv-site' ),
				MV_VERSION
			);
		}
	},
	20
);

// The design ships its own skip link (.mv-skip) in the header block.
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
remove_action( 'wp_footer', 'the_block_template_skip_link' );

// The reference wraps the whole page in .mv-page; on WordPress that class sits on <body>.
// Work page also needs `.wk` (site/work.html uses class="mv-page wk") for filter JS.
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'mv-page';
		if ( is_page( 'portfolios' ) ) {
			$classes[] = 'wk';
		}
		if ( is_page( 'about' ) ) {
			$classes[] = 'ab';
		}
		return $classes;
	}
);

/* ---------- Portfolio CPT (case studies at /portfolio/<slug>/) ---------- */
add_action(
	'init',
	function () {
		register_post_type(
			'portfolio',
			array(
				'labels'       => array(
					'name'          => __( 'Projects', 'maltavisions' ),
					'singular_name' => __( 'Project', 'maltavisions' ),
					'add_new_item'  => __( 'Add project', 'maltavisions' ),
					'edit_item'     => __( 'Edit project', 'maltavisions' ),
				),
				'public'       => true,
				'has_archive'  => false,
				'show_in_rest' => true,
				'menu_icon'    => 'dashicons-portfolio',
				'rewrite'      => array(
					'slug'       => 'portfolio',
					'with_front' => false,
				),
				'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes', 'excerpt' ),
			)
		);
	}
);

/* ---------- Blocks ----------
 * Dynamic blocks render from their own render.php on the front end and in the editor. */
add_filter(
	'register_block_type_args',
	function ( $args, $block_name ) {
		if ( ! is_string( $block_name ) || 0 !== strpos( $block_name, 'mv/' ) ) {
			return $args;
		}
		$render = get_theme_file_path( 'blocks/' . substr( $block_name, 3 ) . '/render.php' );
		if ( ! is_readable( $render ) ) {
			return $args;
		}
		$args['render_callback'] = static function ( $attributes = array(), $content = '', $block = null ) use ( $render ) {
			ob_start();
			include $render;
			return (string) ob_get_clean();
		};
		return $args;
	},
	100,
	2
);
add_action(
	'init',
	function () {
		$editor_deps = array(
			'wp-blocks',
			'wp-element',
			'wp-block-editor',
			'wp-components',
			'wp-server-side-render',
			'wp-i18n',
		);
		wp_register_script(
			'mv-about-editor',
			get_theme_file_uri( 'assets/js/about-editor.js' ),
			$editor_deps,
			MV_VERSION,
			true
		);
		wp_register_script(
			'mv-landing-editor',
			get_theme_file_uri( 'assets/js/landing-editor.js' ),
			$editor_deps,
			MV_VERSION,
			true
		);
		wp_register_script(
			'mv-pages-editor',
			get_theme_file_uri( 'assets/js/pages-editor.js' ),
			$editor_deps,
			MV_VERSION,
			true
		);
		wp_add_inline_script(
			'mv-landing-editor',
			'window.mvLandingDefaults = ' . wp_json_encode( mv_block_defaults() ) . ';',
			'before'
		);

		foreach ( glob( get_theme_file_path( 'blocks/*/block.json' ) ) as $file ) {
			register_block_type( dirname( $file ) );
		}
	}
);

add_action(
	'enqueue_block_editor_assets',
	function () {
		if ( ! wp_script_is( 'mv-work-index-editor-script', 'registered' ) ) {
			return;
		}
		wp_add_inline_script(
			'mv-work-index-editor-script',
			'window.mvWorkProjects = ' . wp_json_encode( mv_work_projects_for_editor() ) . ';',
			'before'
		);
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

add_action(
	'enqueue_block_editor_assets',
	function () {
		$forms = array(
			array(
				'label' => __( 'Select a form', 'maltavisions' ),
				'value' => '0',
			),
		);
		if ( post_type_exists( 'wpcf7_contact_form' ) ) {
			$posts = get_posts(
				array(
					'post_type'      => 'wpcf7_contact_form',
					'post_status'    => 'publish',
					'posts_per_page' => 100,
					'orderby'        => 'title',
					'order'          => 'ASC',
				)
			);
			foreach ( $posts as $form ) {
				$forms[] = array(
					'label' => $form->post_title . ' (#' . $form->ID . ')',
					'value' => (string) $form->ID,
				);
			}
		}
		wp_add_inline_script(
			'mv-landing-editor',
			'window.mvContactForms = ' . wp_json_encode( $forms ) . ';',
			'before'
		);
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

