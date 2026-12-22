<?php
/**
 * About page helpers (native Gutenberg, no ACF).
 *
 * @package maltavisions
 */

defined( 'ABSPATH' ) || exit;

/**
 * String attribute, falling back to the reference copy when empty.
 *
 * @param array  $attributes Block attributes.
 * @param string $key        Attribute name.
 * @param string $default    Reference copy.
 * @return string
 */
function mv_about_str( $attributes, $key, $default ) {
	if ( ! is_array( $attributes ) || ! isset( $attributes[ $key ] ) || ! is_string( $attributes[ $key ] ) ) {
		return $default;
	}
	return '' === $attributes[ $key ] ? $default : $attributes[ $key ];
}

/**
 * List attribute. A missing list uses the reference items. An empty list stays empty.
 *
 * @param array  $attributes Block attributes.
 * @param string $key        Attribute name.
 * @param array  $default    Reference items.
 * @return array
 */
function mv_about_list( $attributes, $key, $default ) {
	if ( ! is_array( $attributes ) || ! isset( $attributes[ $key ] ) || ! is_array( $attributes[ $key ] ) ) {
		return $default;
	}
	return $attributes[ $key ];
}

/**
 * URL for a portrait stored in the theme.
 *
 * @param string $file Filename in assets/images/about.
 * @return string
 */
function mv_about_portrait_url( $file ) {
	$file = basename( (string) $file );
	if ( '' === $file ) {
		return '';
	}
	$path = get_theme_file_path( 'assets/images/about/' . $file );
	if ( ! is_readable( $path ) ) {
		return '';
	}
	return get_theme_file_uri( 'assets/images/about/' . $file );
}

/**
 * Default About team. Fasih is not included.
 *
 * @return array
 */
function mv_about_default_team() {
	return array(
		array(
			'name'     => 'Usama Tasawar',
			'role'     => 'Snr WordPress Developer',
			'image'    => 'usama.png',
			'initials' => 'UT',
		),
		array(
			'name'     => 'Hamid Ali Malik',
			'role'     => 'SEO Specialist',
			'image'    => 'hamid.jpeg',
			'initials' => 'HM',
		),
		array(
			'name'     => 'Abdul Mujeeb',
			'role'     => 'Designer / Developer, Brand Designer, Product Designer',
			'image'    => 'mujeeb.png',
			'initials' => 'AM',
		),
		array(
			'name'     => 'Muhammad Anees',
			'role'     => 'Custom WordPress Developer',
			'image'    => 'anees.jpeg',
			'initials' => 'MA',
		),
		array(
			'name'     => 'Hamza Tasawar',
			'role'     => 'Full-Stack Developer for Web Solutions',
			'image'    => 'hamza.png',
			'initials' => 'HT',
		),
		array(
			'name'     => 'Nafees Tahir',
			'role'     => 'WordPress Theme & Plugin Developer',
			'image'    => 'nafees.jpeg',
			'initials' => 'NT',
		),
		array(
			'name'     => 'Muhammad Ammad',
			'role'     => 'SEO & Digital Marketing Expert',
			'image'    => 'ammad.jpg',
			'initials' => 'MA',
		),
		array(
			'name'     => 'Muzzamil Islam',
			'role'     => 'WordPress Developer | Quality Assurance',
			'image'    => 'muzzamil.jpg',
			'initials' => 'MI',
		),
	);
}

/**
 * Arrow used on the "See all work" button.
 *
 * @return string
 */
function mv_about_arrow() {
	return '<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg>';
}
