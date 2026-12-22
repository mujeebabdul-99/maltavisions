<?php
/**
 * Shared markup helpers for native blocks.
 *
 * @package maltavisions
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline icon SVGs copied from the reference sections.
 *
 * @param string $name Icon key.
 * @return string
 */
function mv_icon( $name ) {
	static $icons = null;
	if ( null === $icons ) {
		$icons = array(
			'arrow'    => '<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg>',
			'ext'      => '<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4.5 11.5 11.5 4.5M5.5 4.5h6v6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg>',
			'up'       => '<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M8 14V3M3.5 7 8 2.5 12.5 7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg>',
			'check'    => '<svg viewBox="0 0 24 24" fill="none"><path d="m7.5 12.2 3 3 6-6.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg>',
			'check-sm' => '<svg viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="m5 9.3 2.6 2.6L13 6.3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"></path></svg>',
			'lms'      => '<svg viewBox="0 0 24 24" fill="none"><path d="M3 8.5 12 4l9 4.5-9 4.5L3 8.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"></path><path d="M7 10.5V15c0 1.4 2.2 3 5 3s5-1.6 5-3v-4.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"></path></svg>',
			'design'   => '<svg viewBox="0 0 24 24" fill="none"><rect x="3.5" y="4.5" width="17" height="15" rx="2.5" stroke="currentColor" stroke-width="1.6"></rect><path d="M3.5 9h17M8 13h5M8 16h8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"></path></svg>',
			'care'     => '<svg viewBox="0 0 24 24" fill="none"><path d="M12 3.5 19 6.5v5c0 4.2-2.9 7.6-7 9-4.1-1.4-7-4.8-7-9v-5l7-3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"></path><path d="m9 12 2.2 2.2L15.5 10" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg>',
			'tick'     => '<svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 10.3 3 3L15 6.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg>',
			'calendar' => '<svg viewBox="0 0 22 22" fill="none" aria-hidden="true"><rect x="3" y="4.5" width="16" height="14" rx="3" stroke="currentColor" stroke-width="1.7"></rect><path d="M3 9h16M7.5 2.5v4M14.5 2.5v4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"></path></svg>',
			'mail'     => '<svg viewBox="0 0 22 22" fill="none" aria-hidden="true"><rect x="2.5" y="4.5" width="17" height="13" rx="3" stroke="currentColor" stroke-width="1.7"></rect><path d="m3.5 6.5 7.5 6 7.5-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"></path></svg>',
			'tool'     => '<svg viewBox="0 0 22 22" fill="none" aria-hidden="true"><path d="M13.5 4.5a4 4 0 0 0-5 5L3.5 14.5a2 2 0 0 0 2.8 2.8l5-5a4 4 0 0 0 5-5l-2.4 2.4-2.1-.7-.7-2.1z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"></path></svg>',
		);
	}
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Two-digit index, matching the reference (01, 02…).
 *
 * @param int $n 1-based number.
 * @return string
 */
function mv_num( $n ) {
	return str_pad( (string) (int) $n, 2, '0', STR_PAD_LEFT );
}

/**
 * Hex colour, or the reference colour when the value is not a hex.
 *
 * @param mixed  $value   Candidate.
 * @param string $default Fallback hex.
 * @return string
 */
function mv_color( $value, $default ) {
	$value = is_string( $value ) ? trim( $value ) : '';
	if ( preg_match( '/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $value ) ) {
		return $value;
	}
	return $default;
}

/**
 * object-position / transform-origin value.
 *
 * @param mixed  $value   Candidate.
 * @param string $default Fallback.
 * @return string
 */
function mv_position( $value, $default ) {
	$value = is_string( $value ) ? trim( $value ) : '';
	if ( '' !== $value && strlen( $value ) <= 40 && preg_match( '/^[0-9.%a-zA-Z ]+$/', $value ) ) {
		return $value;
	}
	return $default;
}

/**
 * Float printed without a trailing zero (1.30 → 1.3).
 *
 * @param mixed $value   Candidate.
 * @param float $default Fallback.
 * @return string
 */
function mv_decimal( $value, $default ) {
	$number = is_numeric( $value ) ? (float) $value : (float) $default;
	$text   = number_format( $number, 4, '.', '' );
	$text   = rtrim( rtrim( $text, '0' ), '.' );
	return '' === $text ? '0' : $text;
}

/**
 * Theme image, or a Media Library image when an ID is set.
 *
 * @param int    $id   Attachment ID.
 * @param string $file Filename inside assets/images.
 * @return string
 */
function mv_media_url( $id, $file ) {
	$id = (int) $id;
	if ( $id ) {
		$url = wp_get_attachment_image_url( $id, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	$file = str_replace( array( '..', '\\' ), '', (string) $file );
	$file = ltrim( $file, '/' );
	if ( '' === $file ) {
		return '';
	}
	$path = get_theme_file_path( 'assets/images/' . $file );
	if ( ! is_readable( $path ) ) {
		return '';
	}
	return get_theme_file_uri( 'assets/images/' . $file );
}

/**
 * Width and height for a media image, else the reference size.
 *
 * @param int $id         Attachment ID.
 * @param int $fallback_w Reference width.
 * @param int $fallback_h Reference height.
 * @return array{0:int,1:int}
 */
function mv_media_dimensions( $id, $fallback_w, $fallback_h ) {
	$id = (int) $id;
	if ( $id ) {
		$src = wp_get_attachment_image_src( $id, 'full' );
		if ( $src ) {
			return array( (int) $src[1], (int) $src[2] );
		}
	}
	return array( (int) $fallback_w, (int) $fallback_h );
}

/**
 * Absolute URL. Root-relative paths are resolved against the site.
 *
 * @param string $url Stored URL or path.
 * @return string
 */
function mv_href( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( '#' === $url ) {
		return '#';
	}
	if ( '/' === $url[0] && ( ! isset( $url[1] ) || '/' !== $url[1] ) ) {
		return home_url( $url );
	}
	return $url;
}
