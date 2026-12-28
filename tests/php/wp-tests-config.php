<?php
/**
 * WordPress test-suite configuration. Values come from the environment.
 *
 * @package TOCguide
 */

// phpcs:disable WordPress.WP.GlobalVariablesOverride.Prohibited -- the test suite requires these names.

$tocguide_test_env = static function ( $name, $fallback ) {
	$value = getenv( $name );
	return false === $value ? $fallback : $value;
};

define( 'ABSPATH', rtrim( $tocguide_test_env( 'WP_CORE_DIR', '/tmp/wordpress' ), '/' ) . '/' );
define( 'DB_NAME', $tocguide_test_env( 'WP_TESTS_DB_NAME', 'wordpress_test' ) );
define( 'DB_USER', $tocguide_test_env( 'WP_TESTS_DB_USER', 'root' ) );
define( 'DB_PASSWORD', $tocguide_test_env( 'WP_TESTS_DB_PASSWORD', '' ) );
define( 'DB_HOST', $tocguide_test_env( 'WP_TESTS_DB_HOST', '127.0.0.1' ) );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

$table_prefix = 'wptests_';

define( 'WP_TESTS_DOMAIN', 'example.org' );
define( 'WP_TESTS_EMAIL', 'admin@example.org' );
define( 'WP_TESTS_TITLE', 'TOCguide tests' );
define( 'WP_PHP_BINARY', PHP_BINARY );
define( 'WP_DEBUG', true );
