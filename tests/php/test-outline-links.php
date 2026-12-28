<?php
/**
 * Outline links must reach the heading they name.
 *
 * @package TOCguide
 */

/**
 * Anchor tests.
 */
class Test_TOCguide_Outline_Links extends TOCguide_TestCase {

	const BLOCK = "<!-- wp:tocguide/table-of-contents /-->\n";

	/**
	 * Follow each outline link and list the text of the heading it reaches.
	 *
	 * @param string $html Rendered page.
	 * @return array<string, string|null> Link text => heading text.
	 */
	private function follow( $html ) {
		$document = new DOMDocument();
		libxml_use_internal_errors( true );
		$document->loadHTML( '<?xml encoding="utf-8"?><body>' . $html . '</body>' );
		libxml_clear_errors();
		$xpath = new DOMXPath( $document );

		$reached = array();
		foreach ( $xpath->query( '//a[contains(@class,"tocguide__link")]' ) as $link ) {
			$id     = substr( $link->getAttribute( 'href' ), 1 );
			$target = null;
			foreach ( $xpath->query( '//*[@id]' ) as $element ) {
				if ( $element->getAttribute( 'id' ) === $id ) {
					$target = $element->textContent; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
					break;
				}
			}
			$reached[ $link->textContent ] = $target; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
		}
		return $reached;
	}

	/**
	 * Assert that every listed heading is reached by its own link.
	 *
	 * @param string[] $expected Heading texts, in order.
	 * @param string   $html     Rendered page.
	 */
	private function assertLinksReach( $expected, $html ) {
		$this->assertSame( array_combine( $expected, $expected ), $this->follow( $html ) );
	}

	/**
	 * Headings in a synced pattern are listed and do not shift later links.
	 */
	public function test_synced_pattern() {
		$pattern = $this->make_post( $this->heading( 'From pattern' ), array( 'post_type' => 'wp_block' ) );
		$post    = $this->make_post(
			self::BLOCK . $this->heading( 'Alpha' ) . '<!-- wp:block {"ref":' . $pattern . '} /-->' . $this->heading( 'Beta' )
		);
		$this->assertLinksReach( array( 'Alpha', 'From pattern', 'Beta' ), $this->view( $post ) );
	}

	/**
	 * Text overridden for one use of a synced pattern is the text listed.
	 */
	public function test_synced_pattern_override() {
		$pattern = $this->make_post(
			'<!-- wp:heading {"metadata":{"name":"Title","bindings":{"__default":{"source":"core/pattern-overrides"}}}} --><h2 class="wp-block-heading">Original</h2><!-- /wp:heading -->',
			array( 'post_type' => 'wp_block' )
		);
		$post    = $this->make_post(
			self::BLOCK . $this->heading( 'Alpha' ) . '<!-- wp:block {"ref":' . $pattern . ',"content":{"Title":{"content":"Changed"}}} /-->'
		);
		$this->assertLinksReach( array( 'Alpha', 'Changed' ), $this->view( $post ) );
	}

	/**
	 * Unpublished and self-referencing patterns print nothing, so list nothing.
	 */
	public function test_patterns_that_do_not_render() {
		$draft = $this->make_post(
			$this->heading( 'Draft only' ),
			array(
				'post_type'   => 'wp_block',
				'post_status' => 'draft',
			)
		);
		$loop  = $this->make_post( '', array( 'post_type' => 'wp_block' ) );
		wp_update_post(
			array(
				'ID'           => $loop,
				'post_content' => $this->heading( 'Once' ) . '<!-- wp:block {"ref":' . $loop . '} /-->',
			)
		);
		$post = $this->make_post(
			self::BLOCK . $this->heading( 'Alpha' ) . '<!-- wp:block {"ref":' . $draft . '} /--><!-- wp:block {"ref":' . $loop . '} /-->'
		);
		$this->assertLinksReach( array( 'Alpha', 'Once' ), $this->view( $post ) );
	}

	/**
	 * An outline title printed as a heading does not take the first anchor.
	 */
	public function test_heading_title_in_classic_content() {
		$post = $this->make_post( "[tocguide titletag=\"h2\"]\n<h2>One</h2>\ntext\n<h2>Two</h2>\ntext" );
		$this->assertLinksReach( array( 'One', 'Two' ), $this->view( $post ) );
	}

	/**
	 * Quotes and dashes changed by WordPress still match, and so does a shortcode.
	 */
	public function test_text_changed_while_rendering() {
		add_shortcode( 'tocguide_test_year', static fn() => '2026' );
		$post = $this->make_post( "[tocguide]\n<h2>It's \"here\" -- now</h2>\ntext\n<h2>Best of [tocguide_test_year]</h2>\ntext\n<h2>End</h2>" );
		$html = $this->view( $post );
		remove_shortcode( 'tocguide_test_year' );
		$this->assertNotContains( null, $this->follow( $html ) );
		$this->assertCount( 3, $this->follow( $html ) );
	}

	/**
	 * Building an excerpt first leaves the anchors in place.
	 */
	public function test_excerpt_before_content() {
		$post = $this->make_post( self::BLOCK . $this->heading( 'Alpha' ) . $this->paragraph( 'x' ) . $this->heading( 'Beta' ) );
		$this->go_to( get_permalink( $post ) );
		get_the_excerpt( $post );
		$this->assertLinksReach( array( 'Alpha', 'Beta' ), $this->view( $post ) );
	}

	/**
	 * Headings outside the post content are never given an id.
	 */
	public function test_template_headings_are_left_alone() {
		$post = $this->make_post( self::BLOCK . $this->heading( 'Alpha' ) . $this->heading( 'Beta' ) );
		$this->view( $post );
		$this->assertStringNotContainsString( ' id=', do_blocks( $this->heading( 'Alpha' ) ) );
	}

	/**
	 * Repeated heading text gets separate anchors, in order.
	 */
	public function test_repeated_text() {
		$post = $this->make_post( self::BLOCK . $this->heading( 'Same' ) . $this->heading( 'Same', 3 ) . $this->heading( 'Same' ) );
		preg_match_all( '/<h[23] id="([^"]+)"/', $this->view( $post ), $ids );
		$this->assertSame( array( 'same', 'same-2', 'same-3' ), $ids[1] );
	}

	/**
	 * A custom anchor later in the post is not taken by a generated one.
	 */
	public function test_custom_anchor_is_reserved() {
		$post = $this->make_post( self::BLOCK . $this->heading( 'Intro' ) . $this->heading( 'Custom', 2, 'intro' ) );
		$this->assertLinksReach( array( 'Intro', 'Custom' ), $this->view( $post ) );
	}

	/**
	 * On an archive, links go to the post itself.
	 */
	public function test_archive_links_open_the_post() {
		$post = $this->make_post( self::BLOCK . $this->heading( 'Alpha' ) . $this->heading( 'Beta' ) );
		$this->go_to( home_url( '/' ) );
		ob_start();
		while ( have_posts() ) {
			the_post();
			the_content();
		}
		$this->assertStringContainsString( 'href="' . esc_url( get_permalink( $post ) . '#alpha' ) . '"', ob_get_clean() );
	}

	/**
	 * Dollar signs and backslashes survive insertion after the first heading.
	 */
	public function test_dollar_amounts() {
		$this->set_options( array( 'auto_insert' => 'after_first_heading' ) );
		$post = $this->make_post( $this->heading( 'Intro' ) . $this->heading( 'Save $10 on $1 plans' ) );
		$this->assertLinksReach( array( 'Intro', 'Save $10 on $1 plans' ), $this->view( $post ) );
	}
}
