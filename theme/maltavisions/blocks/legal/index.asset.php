<?php
/**
 * Editor script dependencies for the legal block.
 *
 * @package maltavisions
 */

defined( 'ABSPATH' ) || exit;

return array(
	'dependencies' => array(
		'wp-blocks',
		'wp-element',
		'wp-block-editor',
		'wp-server-side-render',
		'wp-i18n',
	),
	'version'      => defined( 'MV_VERSION' ) ? MV_VERSION : '1.0.0',
);
