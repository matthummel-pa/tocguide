<?php
/**
 * Schema, read time, and page-builder data.
 *
 * @package TOCguide
 */

/**
 * Output tests.
 */
class Test_TOCguide_Output extends TOCguide_TestCase {

	/**
	 * Two outlines print one schema, with script tags neutralised.
	 */
	public function test_schema_prints_once_and_is_escaped() {
		$this->set_options( array( 'schema_markup' => 1 ) );
		$toc  = '<!-- wp:tocguide/table-of-contents /-->';
		$post = $this->make_post( $toc . $this->heading( '&lt;/script&gt;&lt;script&gt;alert(1)&lt;/script&gt;' ) . $this->heading( 'Two' ) . $toc );

		$this->assertStringNotContainsString( 'ld+json', $this->view( $post ) );

		$footer = get_echo( array( 'TOCguide_Headings', 'print_schema' ) );
		$this->assertSame( 1, substr_count( $footer, '<script' ) );
		$this->assertSame( 1, substr_count( $footer, '</script>' ) );
		$this->assertSame( '', get_echo( array( 'TOCguide_Headings', 'print_schema' ) ) );
	}

	/**
	 * Read time works for any script.
	 *
	 * @dataProvider texts
	 * @param string $text    Section text.
	 * @param int    $minutes Expected minutes.
	 */
	public function test_read_time( $text, $minutes ) {
		$post     = $this->make_post( $this->heading( 'Alpha' ) . $this->paragraph( $text ) );
		$sections = TOCguide_Headings::get_sections( $post );
		$this->assertSame( $minutes, $sections[0]['read_minutes'] );
	}

	/**
	 * Sample texts.
	 *
	 * @return array
	 */
	public function texts() {
		return array(
			'English'  => array( str_repeat( "don't stop ", 300 ), 3 ),
			'Russian'  => array( str_repeat( 'привет мир ', 300 ), 3 ),
			'Japanese' => array( str_repeat( '日本語の文章です。', 500 ), 8 ),
		);
	}

	/**
	 * Bricks headings are read from the array WordPress returns.
	 */
	public function test_bricks_array() {
		$post = $this->make_post( '' );
		update_post_meta(
			$post,
			'_bricks_page_content_2',
			array(
				array(
					'name'     => 'heading',
					'settings' => array(
						'text' => 'Bricks heading',
						'tag'  => 'h3',
					),
				),
			)
		);
		$this->assertSame( array( 'Bricks heading' ), wp_list_pluck( TOCguide_Headings::get_all( $post ), 'text' ) );
	}

	/**
	 * A serialized string in Bricks data is ignored, not turned into objects.
	 */
	public function test_bricks_string_is_not_unserialized() {
		$post = $this->make_post( '' );
		update_post_meta( $post, '_bricks_page_content_2', serialize( array( array( 'name' => 'heading', 'settings' => array( 'text' => 'Injected' ) ) ) ) ); // phpcs:ignore
		$this->assertSame( array(), TOCguide_Headings::get_all( $post ) );
	}
}
