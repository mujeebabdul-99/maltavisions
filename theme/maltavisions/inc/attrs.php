<?php
/**
 * Block attribute helpers (native Gutenberg).
 *
 * A missing attribute uses the reference copy. A saved empty string or empty list is kept.
 *
 * @package maltavisions
 */

defined( 'ABSPATH' ) || exit;

/**
 * String attribute.
 *
 * @param array  $attributes Block attributes.
 * @param string $key        Attribute name.
 * @param string $default    Reference copy.
 * @return string
 */
function mv_text( $attributes, $key, $default ) {
	if ( ! is_array( $attributes ) || ! array_key_exists( $key, $attributes ) || ! is_string( $attributes[ $key ] ) ) {
		return $default;
	}
	return $attributes[ $key ];
}

/**
 * List attribute.
 *
 * @param array  $attributes Block attributes.
 * @param string $key        Attribute name.
 * @param array  $default    Reference items.
 * @return array
 */
function mv_items( $attributes, $key, $default ) {
	if ( ! is_array( $attributes ) || ! array_key_exists( $key, $attributes ) || ! is_array( $attributes[ $key ] ) ) {
		return $default;
	}
	return $attributes[ $key ];
}

/**
 * Boolean attribute.
 *
 * @param array  $attributes Block attributes.
 * @param string $key        Attribute name.
 * @param bool   $default    Reference value.
 * @return bool
 */
function mv_flag( $attributes, $key, $default ) {
	if ( ! is_array( $attributes ) || ! array_key_exists( $key, $attributes ) ) {
		return (bool) $default;
	}
	return (bool) $attributes[ $key ];
}

/**
 * Integer attribute.
 *
 * @param array  $attributes Block attributes.
 * @param string $key        Attribute name.
 * @param int    $default    Reference value.
 * @return int
 */
function mv_int( $attributes, $key, $default ) {
	if ( ! is_array( $attributes ) || ! array_key_exists( $key, $attributes ) || ! is_numeric( $attributes[ $key ] ) ) {
		return (int) $default;
	}
	return (int) $attributes[ $key ];
}

/**
 * Lines stored as an array or as a newline-separated string.
 *
 * @param mixed $value Raw value.
 * @return string[]
 */
function mv_lines( $value ) {
	if ( is_string( $value ) ) {
		$value = preg_split( "/\r\n|\n|\r/", $value );
	}
	if ( ! is_array( $value ) ) {
		return array();
	}
	$lines = array();
	foreach ( $value as $line ) {
		if ( ! is_string( $line ) && ! is_numeric( $line ) ) {
			continue;
		}
		$line = trim( (string) $line );
		if ( '' !== $line ) {
			$lines[] = $line;
		}
	}
	return $lines;
}

/**
 * Field values ACF stored on the block before it was a native Gutenberg block.
 *
 * @param array $attributes Block attributes.
 * @return array
 */
function mv_legacy_acf( $attributes ) {
	if ( ! is_array( $attributes ) || empty( $attributes['data'] ) || ! is_array( $attributes['data'] ) ) {
		return array();
	}
	return $attributes['data'];
}

/**
 * Repeater rows ACF saved either as a list or as items / items_0_question keys.
 *
 * @param array  $data    Legacy data array.
 * @param string $name    Repeater field name.
 * @param array  $columns Sub-field names.
 * @return array
 */
function mv_legacy_rows( $data, $name, $columns ) {
	if ( isset( $data[ $name ] ) && is_array( $data[ $name ] ) ) {
		return $data[ $name ];
	}
	$count = isset( $data[ $name ] ) ? (int) $data[ $name ] : 0;
	$rows  = array();
	for ( $i = 0; $i < $count; $i++ ) {
		$row = array();
		foreach ( $columns as $column ) {
			$key             = $name . '_' . $i . '_' . $column;
			$row[ $column ] = isset( $data[ $key ] ) ? $data[ $key ] : '';
		}
		$rows[] = $row;
	}
	return $rows;
}

/**
 * id="…" when an anchor or fallback is present.
 *
 * @param array  $attributes Block attributes.
 * @param string $fallback   Used when the anchor is empty.
 * @return string
 */
function mv_id_attr( $attributes, $fallback = '' ) {
	$id = '';
	if ( is_array( $attributes ) && isset( $attributes['anchor'] ) && is_string( $attributes['anchor'] ) ) {
		$id = $attributes['anchor'];
	}
	if ( '' === $id ) {
		$id = $fallback;
	}
	if ( '' === $id ) {
		return '';
	}
	return ' id="' . esc_attr( $id ) . '"';
}
