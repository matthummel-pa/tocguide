<?php
/**
 * PHPUnit bootstrap: loads the WordPress test suite with the plugin active.
 *
 * @package TOCguide
 */

$tocguide_root = dirname( __DIR__, 2 );

require_once $tocguide_root . '/vendor/autoload.php';

if ( ! file_exists( $tocguide_root . '/build/block.json' ) ) {
	echo "Run `npm run build` before the PHP tests.\n";
	exit( 1 );
}

define( 'WP_TESTS_CONFIG_FILE_PATH', __DIR__ . '/wp-tests-config.php' );

$tocguide_wp_tests = $tocguide_root . '/vendor/wp-phpunit/wp-phpunit';

require_once $tocguide_wp_tests . '/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	static function () use ( $tocguide_root ) {
		require $tocguide_root . '/tocguide.php';
	}
);

require $tocguide_wp_tests . '/includes/bootstrap.php';
require_once __DIR__ . '/class-tocguide-testcase.php';
