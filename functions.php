<?php
/**
 * Broken Umbrella theme functions and definitions.
 */

namespace Broken_Umbrella;

/**
 * Load all files from the /inc directory.
 *
 * @return void
 */
function init(): void {
	foreach ( glob( get_stylesheet_directory() . '/inc/*.php' ) as $file ) {
		require_once $file;
	}
}
init();
