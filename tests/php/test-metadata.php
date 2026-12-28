<?php
/**
 * Version numbers must agree across release files.
 *
 * @package TOCguide
 */

/**
 * Release metadata tests.
 */
class Test_TOCguide_Metadata extends TOCguide_TestCase {

	/**
	 * Plugin header and readme declare the same versions.
	 */
	public function test_versions_agree() {
		$header = get_file_data(
			TOCGUIDE_FILE,
			array(
				'version' => 'Version',
				'wp'      => 'Requires at least',
				'php'     => 'Requires PHP',
			)
		);
		$readme = get_file_data(
			TOCGUIDE_DIR . 'readme.txt',
			array(
				'version' => 'Stable tag',
				'wp'      => 'Requires at least',
				'php'     => 'Requires PHP',
			)
		);
		$this->assertSame( $header, $readme );
		$this->assertSame( TOCGUIDE_VERSION, $header['version'] );
	}

	/**
	 * WordPress must know every script the editor bundle depends on.
	 */
	public function test_editor_dependencies_are_registered() {
		$asset = require TOCGUIDE_DIR . 'build/index.asset.php';
		foreach ( $asset['dependencies'] as $handle ) {
			$this->assertTrue( wp_script_is( $handle, 'registered' ), $handle . ' is not registered in this WordPress version.' );
		}
	}
}
