<?php
/**
 * Asset enqueuing for the Broken Umbrella theme.
 */

namespace Broken_Umbrella;

/**
 * Enqueue frontend scripts and styles.
 *
 * @return void
 */
function enqueue_assets(): void {
	$asset_path = get_stylesheet_directory() . '/build/index.asset.php';

	if ( ! file_exists( $asset_path ) ) {
		return;
	}

	$asset = include $asset_path;

	wp_enqueue_style(
		'broken-umbrella-style',
		get_stylesheet_directory_uri() . '/build/index.css',
		array(),
		$asset['version']
	);

	wp_enqueue_script(
		'broken-umbrella-script',
		get_stylesheet_directory_uri() . '/build/index.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_assets' );

/**
 * Enqueue block editor scripts and styles.
 *
 * @return void
 */
function enqueue_editor_assets(): void {
	$asset_path = get_stylesheet_directory() . '/build/editor.asset.php';

	if ( ! file_exists( $asset_path ) ) {
		return;
	}

	$asset = include $asset_path;

	wp_enqueue_style(
		'broken-umbrella-editor-style',
		get_stylesheet_directory_uri() . '/build/editor.css',
		array(),
		$asset['version']
	);

	wp_enqueue_script(
		'broken-umbrella-editor-script',
		get_stylesheet_directory_uri() . '/build/editor.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);
}
add_action( 'enqueue_block_editor_assets', __NAMESPACE__ . '\enqueue_editor_assets' );

/**
 * Enqueue script modules for the frontend.
 *
 * Only enqueued on listing pages where the lightbox is rendered.
 *
 * @return void
 */
function enqueue_script_modules(): void {
	if ( ! is_home() && ! is_archive() && ! is_search() ) {
		return;
	}

	wp_register_script_module(
		'broken-umbrella/lightbox',
		get_stylesheet_directory_uri() . '/build/js/lightbox.js',
		array( '@wordpress/interactivity' )
	);

	wp_enqueue_script_module( 'broken-umbrella/lightbox' );
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_script_modules' );
