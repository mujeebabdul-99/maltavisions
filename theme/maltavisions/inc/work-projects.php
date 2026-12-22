<?php
/**
 * Work page project defaults and helpers (native Gutenberg, no ACF).
 *
 * @package maltavisions
 */

defined( 'ABSPATH' ) || exit;

/**
 * Known plugin project titles (fallback when mv_group is empty).
 *
 * @return array<int, string>
 */
function mv_work_plugin_titles() {
	return array(
		'Easy Social Feed',
		'Easy Social Photos Gallery',
		'Easy Tiktok Feed',
		'SonaWP',
		'WPOptin',
		'Floating Links',
	);
}

/**
 * Resolve a project to plugin|website for portfolio tabs.
 *
 * @param array|string $project Project array or raw group string.
 * @param string       $title   Optional title when $project is a group string.
 * @return string plugin|website
 */
function mv_work_project_type( $project, $title = '' ) {
	$group = '';
	$tags  = array();
	if ( is_array( $project ) ) {
		$group = strtolower( trim( (string) ( $project['group'] ?? '' ) ) );
		$title = (string) ( $project['title'] ?? $title );
		$tags  = is_array( $project['tags'] ?? null ) ? $project['tags'] : array();
	} else {
		$group = strtolower( trim( (string) $project ) );
	}

	if ( in_array( $group, array( 'plugin', 'product' ), true ) ) {
		return 'plugin';
	}
	if ( in_array( $group, array( 'website', 'client', 'ai' ), true ) ) {
		return 'website';
	}

	foreach ( $tags as $tag ) {
		if ( preg_match( '/\bplugin\b/i', (string) $tag ) ) {
			return 'plugin';
		}
	}

	$title_l = strtolower( $title );
	foreach ( mv_work_plugin_titles() as $plugin_title ) {
		if ( $title_l === strtolower( $plugin_title ) ) {
			return 'plugin';
		}
	}

	return 'website';
}

/**
 * Card size class matching site-pages.js cardClass().
 *
 * @param int $i Zero-based index among visible items.
 * @param int $n Visible count.
 * @return string
 */
function mv_work_card_class( $i, $n ) {
	$first = ( 0 === $i % 2 );
	if ( $i === $n - 1 && $first ) {
		return 'wk-card is-full';
	}
	$pair = (int) floor( $i / 2 );
	$wide = ( 0 === $pair % 2 ) ? $first : ! $first;
	return $wide ? 'wk-card is-wide' : 'wk-card is-narrow';
}

/**
 * Resolve a theme image filename to a URL.
 *
 * @param string $file Image filename in assets/images.
 * @return string
 */
function mv_work_image_url( $file ) {
	if ( ! $file ) {
		return '';
	}
	if ( preg_match( '#^https?://#i', $file ) ) {
		return $file;
	}
	$file = ltrim( str_replace( 'assets/images/', '', $file ), '/' );
	return get_theme_file_uri( 'assets/images/' . $file );
}

/**
 * Map reference hrefs to WordPress URLs.
 *
 * @param string $href Reference or absolute URL.
 * @return string
 */
function mv_work_resolve_url( $href ) {
	$map = array(
		'case-study-guardian-angel.html' => home_url( '/portfolio/guardian-angel/' ),
		'products.html'                  => home_url( '/products/' ),
		'contact.html'                   => home_url( '/contact/' ),
		'index.html#ai-title'            => home_url( '/#ai-title' ),
		'index.html'                     => home_url( '/' ),
	);
	if ( isset( $map[ $href ] ) ) {
		return $map[ $href ];
	}
	return $href ? $href : home_url( '/portfolios/' );
}

/**
 * Default projects from site/work.html.
 *
 * @return array<int, array<string, mixed>>
 */
function mv_work_default_projects() {
	return array(
		array(
			'title'        => 'Guardian Angel',
			'kind'         => 'Website',
			'group'        => 'website',
			'role'         => 'Custom WordPress theme with ACF flexible content and a kit builder.',
			'tags'         => array( 'WordPress theme', 'ACF flexible content', 'Kit builder' ),
			'image'        => 'guardian-angel-home.jpg',
			'alt'          => 'Guardian Angel homepage: wearable 360° safety lights beside a hand holding a GA light.',
			'focus'        => '30% 0%',
			'url'          => home_url( '/portfolio/guardian-angel/' ),
			'sr'           => 'Read the case study',
			'illustration' => false,
		),
		array(
			'title'        => 'New England Conservatory',
			'kind'         => 'Website',
			'group'        => 'website',
			'role'         => 'Custom WordPress features and blocks for an established site.',
			'tags'         => array( 'Custom features', 'Gutenberg blocks' ),
			'image'        => 'nec-home.jpg',
			'alt'          => 'New England Conservatory homepage: “Advance your artistry.” over students performing in an orchestra.',
			'focus'        => '0% 0%',
			'url'          => 'https://necmusic.edu/',
			'sr'           => 'Visit the site',
			'illustration' => false,
		),
		array(
			'title'        => 'SpecterAI',
			'kind'         => 'Website',
			'group'        => 'website',
			'role'         => 'AI-assisted learning platform: a tutor on every lesson and AI evaluation of submitted solutions.',
			'tags'         => array( 'AI integration', 'Learning platform', 'Design to build' ),
			'image'        => '',
			'alt'          => '',
			'focus'        => '',
			'url'          => home_url( '/#ai-title' ),
			'sr'           => 'See how it works',
			'illustration' => true,
		),
		array(
			'title'        => 'Fairwave',
			'kind'         => 'Website',
			'group'        => 'website',
			'role'         => 'Custom WordPress development from a client-supplied design.',
			'tags'         => array( 'WordPress', 'Custom development' ),
			'image'        => 'fairwave-home.jpg',
			'alt'          => 'Fairwave homepage: “Local specialty coffee, collected.” over a coffee farmer walking between banana plants.',
			'focus'        => '38% 0%',
			'url'          => home_url( '/portfolio/fair-wave/' ),
			'sr'           => 'View project',
			'illustration' => false,
		),
		array(
			'title'        => 'Easy Social Feed',
			'kind'         => 'Plugin',
			'group'        => 'plugin',
			'role'         => 'Our WordPress plugin for social walls from Instagram, X, YouTube and TikTok.',
			'tags'         => array( 'WordPress plugin', 'Social feeds' ),
			'image'        => 'easy-social-feed-wall-editor.jpg',
			'alt'          => 'Easy Social Feed live editor: a social wall with network filters beside layout settings.',
			'focus'        => '20% 0%',
			'url'          => home_url( '/products/' ),
			'sr'           => 'See the product',
			'illustration' => false,
		),
	);
}

/**
 * Load projects from portfolio posts when present; otherwise defaults.
 *
 * @param array $attribute_projects Optional projects from block attributes.
 * @return array<int, array<string, mixed>>
 */
function mv_work_projects( $attribute_projects = array() ) {
	if ( is_array( $attribute_projects ) && count( $attribute_projects ) > 0 ) {
		return array_values( $attribute_projects );
	}

	$query = new WP_Query(
		array(
			'post_type'      => 'portfolio',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);

	if ( empty( $query->posts ) ) {
		return mv_work_default_projects();
	}

	// Do not use the_post()/wp_reset_postdata() here. In wp-admin the global
	// $post is not restored correctly (core #18408), which makes the block
	// editor open the last portfolio (e.g. Weathers Field) for every Edit click.
	global $post;
	$previous_post = $post;

	$projects = array();
	foreach ( $query->posts as $project_post ) {
		if ( ! $project_post instanceof WP_Post ) {
			continue;
		}
		$id    = (int) $project_post->ID;
		$group = (string) get_post_meta( $id, 'mv_group', true );
		$kind  = (string) get_post_meta( $id, 'mv_kind', true );
		$role  = (string) get_post_meta( $id, 'mv_role', true );
		$tags  = (string) get_post_meta( $id, 'mv_tags', true );
		$focus = (string) get_post_meta( $id, 'mv_focus', true );
		$url   = (string) get_post_meta( $id, 'mv_link_url', true );
		$site  = esc_url_raw( (string) get_post_meta( $id, 'link', true ) );
		$sr    = (string) get_post_meta( $id, 'mv_link_label', true );
		$ill   = (bool) get_post_meta( $id, 'mv_illustration', true );
		$has   = (bool) get_post_meta( $id, 'mv_has_case_study', true );

		if ( ! $url ) {
			$url = $has ? get_permalink( $id ) : get_permalink( $id );
		}
		if ( $site && ! preg_match( '#^https?://#i', $site ) ) {
			$site = '';
		}
		$img = '';
		$alt = get_the_title( $project_post );
		if ( has_post_thumbnail( $id ) ) {
			$img = get_the_post_thumbnail_url( $id, 'full' );
			$alt = (string) get_post_meta( get_post_thumbnail_id( $id ), '_wp_attachment_image_alt', true );
		}

		$title = get_the_title( $project_post );
		$raw   = (string) $project_post->post_content;
		// do_blocks() can nest queries; keep $post scoped and always restore.
		$post     = $project_post;
		$content  = $raw ? wp_kses_post( do_blocks( $raw ) ) : '';
		$post     = $previous_post;
		$tag_list = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $tags ) ?: array() ) ) );
		$type     = mv_work_project_type(
			array(
				'group' => $group,
				'title' => $title,
				'tags'  => $tag_list,
			)
		);
		$kind_label = $kind;
		if ( ! $kind_label ) {
			$kind_label = ( 'plugin' === $type ) ? 'Plugin' : 'Website';
		}

		$projects[] = array(
			'title'        => $title,
			'kind'         => $kind_label,
			'group'        => $type,
			'role'         => $role,
			'tags'         => $tag_list,
			'image'        => $img,
			'alt'          => $alt,
			'focus'        => $focus ?: '50% 0%',
			'url'          => $url,
			'sr'           => $sr ?: 'View project',
			'illustration' => $ill || ! $img,
			'content'      => $content,
			'site'         => $site,
		);
	}

	$post = $previous_post;

	return $projects ?: mv_work_default_projects();
}

/**
 * Project rows for the work-index block sidebar.
 *
 * @return array<int, array<string, mixed>>
 */
function mv_work_projects_for_editor() {
	$editor = array();
	foreach ( mv_work_projects() as $project ) {
		if ( ! is_array( $project ) ) {
			continue;
		}
		$tags = $project['tags'] ?? '';
		if ( is_array( $tags ) ) {
			$tags = implode( "\n", $tags );
		}
		$image    = (string) ( $project['image'] ?? '' );
		$image_id = $image ? (int) attachment_url_to_postid( $image ) : 0;
		$editor[] = array(
			'title'   => (string) ( $project['title'] ?? '' ),
			'group'   => (string) ( $project['group'] ?? 'website' ),
			'kind'    => (string) ( $project['kind'] ?? '' ),
			'imageId' => $image_id,
			'image'   => $image,
			'alt'     => (string) ( $project['alt'] ?? '' ),
			'role'    => (string) ( $project['role'] ?? '' ),
			'content' => (string) ( $project['content'] ?? '' ),
			'site'    => (string) ( $project['site'] ?? '' ),
			'tags'    => (string) $tags,
			'focus'   => (string) ( $project['focus'] ?? '50% 0%' ),
		);
	}
	return $editor;
}

/**
 * SpecterAI-style illustration markup (fallback when no image).
 *
 * @return string
 */
function mv_work_illustration_markup() {
	return '<div class="wk-ill" role="img" aria-label="Illustration: a lesson page where a student asks the AI tutor a question and gets an answer.">'
		. '<div class="wk-win" aria-hidden="true">'
		. '<div class="wk-win-top"><i></i><i></i><i></i></div>'
		. '<div class="wk-line" style="width: 62%"></div>'
		. '<div class="wk-line" style="width: 88%"></div>'
		. '<div class="wk-line" style="width: 74%"></div>'
		. '<p class="wk-bub">Can you explain recursion more simply?</p>'
		. '<p class="wk-bub is-ai">Think of a set of nesting dolls…</p>'
		. '</div></div>';
}
