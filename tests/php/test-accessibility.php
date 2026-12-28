<?php
/**
 * Accessibility of the outline's markup.
 *
 * @package TOCguide
 */

/**
 * Accessibility tests.
 */
class Test_TOCguide_Accessibility extends TOCguide_TestCase {

	/**
	 * Render an outline with the interactive features on.
	 *
	 * @param WP_Post|int $post Post.
	 * @return string
	 */
	private function render( $post ) {
		return TOCguide_Headings::render_nav(
			array(
				'guideMode'       => true,
				'ordered'         => true,
				'focusMode'       => true,
				'showCitations'   => true,
				'showReactions'   => true,
				'showReadTime'    => true,
				'showReaderNotes' => true,
				'showExport'      => true,
				'previewOnHover'  => true,
				'sectionNotes'    => array(
					sanitize_title( '日本' ) => 'One',
					sanitize_title( '東京' ) => 'Two',
				),
			),
			$post,
			false
		);
	}

	/**
	 * Ids stay unique for non-Latin headings and for a second outline, and
	 * every reference points at one of them.
	 */
	public function test_ids_are_unique_and_references_resolve() {
		$post = $this->make_post( $this->heading( '日本' ) . '<p>Text.</p>' . $this->heading( '東京' ) );
		$html = $this->render( $post ) . $this->render( $post );

		preg_match_all( '/\sid="([^"]+)"/', $html, $ids );
		$this->assertCount( 10, $ids[1] );
		$this->assertSame( $ids[1], array_unique( $ids[1] ) );

		preg_match_all( '/\saria-(?:controls|describedby)="([^"]*)"/', $html, $references );
		$this->assertNotEmpty( $references[1] );
		$this->assertSame( array(), array_diff( $references[1], $ids[1] ) );
	}

	/**
	 * Buttons repeated for each section say which section they belong to.
	 */
	public function test_repeated_buttons_name_their_section() {
		$html = $this->render( $this->make_post( $this->heading( '日本' ) . $this->heading( '東京' ) ) );
		foreach ( array( 'My note for', "Author's note for", 'Copy citation for', 'React to' ) as $label ) {
			$this->assertStringContainsString( 'aria-label="' . esc_attr( $label . ': 東京' ) . '"', $html );
		}
	}

	/**
	 * Numbers and read times are text, so screen readers get them too.
	 */
	public function test_numbers_and_read_times_are_not_hidden() {
		$html = $this->render( $this->make_post( $this->heading( 'One' ) . $this->heading( 'Two' ) ) );
		$this->assertStringContainsString( '<span class="tocguide__marker">1</span>', $html );
		$this->assertStringContainsString( '<span class="tocguide__time">', $html );
	}

	/**
	 * Script messages are printed only for features that use them.
	 */
	public function test_script_messages() {
		$post = $this->make_post( $this->heading( 'One' ) . $this->heading( 'Two' ) );
		$this->assertStringContainsString( 'data-tocguide-text="', $this->render( $post ) );
		$this->assertStringNotContainsString( 'data-tocguide-text', TOCguide_Headings::render_nav( array(), $post, false ) );
	}
}
