<?php
/**
 * Loads the theme's PHP. Each file in inc/ does one job.
 *
 * @package alicorn
 */

foreach ( array( 'setup', 'assets', 'color-modes', 'admin-colors', 'motion', 'fonts', 'visitor-settings', 'navigation', 'block-bindings', 'block-patterns', 'block-styles', 'plugins' ) as $alicorn_file ) {
	require_once __DIR__ . "/inc/$alicorn_file.php";
}
