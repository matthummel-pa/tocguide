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

	/**
	 * Reading time per section works without the full guide, and is off by default.
	 */
	public function test_section_time_without_the_guide() {
		$content = $this->heading( 'Long' ) . $this->paragraph( str_repeat( 'word ', 450 ) ) . $this->heading( 'Short' ) . $this->paragraph( 'A few words.' );

		$this->assertStringNotContainsString( 'tocguide__time', $this->view( $this->make_post( '[tocguide]' . $content ) ) );

		$html = $this->view( $this->make_post( '[tocguide sectiontime="1"]' . $content ) );
		preg_match_all( '/<span class="tocguide__time">~(\d+)/', $html, $found );
		$this->assertSame( array( '3', '1' ), $found[1] );
		$this->assertStringNotContainsString( 'has-guide-mode', $html );
		$this->assertStringNotContainsString( 'tocguide__total-time', $html );

		$this->set_options(
			array(
				'auto_insert'       => 'before',
				'auto_insert_types' => array( 'post' ),
				'auto_section_time' => 1,
			)
		);
		$this->assertStringContainsString( '~3&thinsp;min', $this->view( $this->make_post( $content ) ) );
	}

	/**
	 * Classic editor posts have no heading blocks and no <p> tags.
	 */
	public function test_section_time_in_a_classic_post() {
		$content = "<h2>Long</h2>\n" . str_repeat( 'word ', 450 ) . "\n\n<h2 class=\"b\">Short</h2>\n<ul><li>One</li><li>Two</li></ul>";
		$html    = $this->view( $this->make_post( '[tocguide sectiontime="1"]' . "\n\n" . $content ) );
		preg_match_all( '/<span class="tocguide__time">~(\d+)/', $html, $found );
		$this->assertSame( array( '3', '1' ), $found[1] );
	}

	/**
	 * A skipped heading must not shift the times, and bold text inside a word is one word.
	 */
	public function test_classic_section_time_skips_and_counts_words() {
		$content = '<h2 class="no-toc">Hidden</h2>' . str_repeat( 'word ', 450 )
			. '<h2>First</h2>' . str_repeat( 'Word<strong>Press</strong> ', 200 )
			. '<h2>Second</h2><ul>' . str_repeat( '<li>One</li>', 201 ) . '</ul>';
		$html    = $this->view( $this->make_post( '[tocguide sectiontime="1"]' . "\n\n" . $content ) );
		preg_match_all( '/<span class="tocguide__time">~(\d+)/', $html, $found );
		$this->assertSame( array( '1', '2' ), $found[1] );
	}

	/**
	 * Words on separate lines are separate words.
	 */
	public function test_section_time_counts_words_across_line_breaks() {
		$content = $this->heading( 'Poem' ) . $this->paragraph( str_repeat( 'word<br>', 201 ) ) . $this->heading( 'End' );
		$html    = $this->view( $this->make_post( '[tocguide sectiontime="1"]' . $content ) );
		preg_match_all( '/<span class="tocguide__time">~(\d+)/', $html, $found );
		$this->assertSame( array( '2', '1' ), $found[1] );
	}

	/**
	 * Data left behind by Elementor is not read once the post stops using it.
	 */
	public function test_section_time_ignores_old_elementor_data() {
		$post = $this->make_post( '[tocguide sectiontime="1"]' . "\n\n<h2>First</h2>\nShort.\n\n<h2>Second</h2>\nShort." );
		$data = array(
			array(
				'elType'     => 'widget',
				'widgetType' => 'text-editor',
				'settings'   => array( 'editor' => '<h2>Old</h2><p>' . str_repeat( 'word ', 450 ) . '</p>' ),
			),
		);
		update_post_meta( $post, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		preg_match_all( '/<span class="tocguide__time">~(\d+)/', $this->view( $post ), $found );
		$this->assertSame( array( '1', '1' ), $found[1] );
	}

	/**
	 * Text under a subheading the outline hides counts toward the heading above.
	 */
	public function test_section_time_includes_hidden_subheadings() {
		$content = '<h2>One</h2>Intro.<h3>Detail</h3>' . str_repeat( 'word ', 450 ) . '<h2>Two</h2>Short.';
		$times   = function ( $h3 ) use ( $content ) {
			$html = $this->view( $this->make_post( '[tocguide sectiontime="1" h3="' . $h3 . '"]' . "\n\n" . $content ) );
			preg_match_all( '/<span class="tocguide__time">~(\d+)/', $html, $found );
			return $found[1];
		};
		$this->assertSame( array( '3', '1' ), $times( '0' ) );
		$this->assertSame( array( '1', '3', '1' ), $times( '1' ) );
	}
}
