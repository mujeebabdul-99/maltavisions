<?php
/**
 * Editor script dependencies for the About blocks.
 *
 * @package maltavisions
 */

defined( 'ABSPATH' ) || exit;

return array(
	'dependencies' => array(
		'mv-about-editor',
		'wp-blocks',
		'wp-element',
		'wp-block-editor',
		'wp-components',
		'wp-server-side-render',
		'wp-i18n',
	),
	'version'      => defined( 'MV_VERSION' ) ? MV_VERSION : '1.0.0',
);
