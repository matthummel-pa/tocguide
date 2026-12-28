<?php
/**
 * Data saved by the editor must reach the published page.
 *
 * @package TOCguide
 */

/**
 * Editor data tests.
 */
class Test_TOCguide_Editor_Data extends TOCguide_TestCase {

	/**
	 * PHP slugs match the fixtures the editor's JavaScript is tested against.
	 */
	public function test_slug_fixtures() {
		$fixtures = json_decode( file_get_contents( TOCGUIDE_DIR . 'tests/fixtures/slugs.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
		foreach ( $fixtures as $locale => $fixture ) {
			$use_locale = static function () use ( $locale ) {
				return $locale;
			};
			add_filter( 'locale', $use_locale );
			$accents = TOCguide_Plugin::accent_map();
			foreach ( $fixture['accents'] as $from => $to ) {
				$this->assertSame( $to, $accents[ $from ], $locale . ' ' . $from );
			}
			foreach ( $fixture['slugs'] as $text => $slug ) {
				$this->assertSame( $slug, sanitize_title( $text ), $locale . ' ' . $text );
			}
			remove_filter( 'locale', $use_locale );
		}
	}

	/**
	 * Author notes appear for capitals, dots, and non-Latin headings.
	 */
	public function test_author_notes() {
		$post = $this->make_post( $this->heading( 'One', 2, 'My.Section' ) . $this->heading( '日本' ) . $this->heading( 'Two' ) );
		$html = TOCguide_Headings::render_nav(
			array(
				'guideMode'    => true,
				'sectionNotes' => array(
					'My.Section'           => 'First <b>note</b>',
					sanitize_title( '日本' ) => 'Second note',
				),
			),
			$post,
			false
		);
		$this->assertStringContainsString( '>First note<', $html );
		$this->assertStringContainsString( '>Second note<', $html );
	}

	/**
	 * WordPress leaves `local` attributes out of saved posts.
	 */
	public function test_no_setting_is_marked_local() {
		$type = WP_Block_Type_Registry::get_instance()->get_registered( 'tocguide/table-of-contents' );
		foreach ( $type->attributes as $name => $attribute ) {
			$this->assertNotSame( 'local', isset( $attribute['role'] ) ? $attribute['role'] : '', $name );
		}
	}
}
