<?php
/**
 * TOCguide next to the WordPress Table of Contents block.
 *
 * The real block is only in the Gutenberg plugin, so a stand-in reads heading
 * ids the same way: it renders each heading again and looks for an id.
 *
 * @package TOCguide
 */

/**
 * Core outline tests.
 */
class Test_TOCguide_Core_Toc extends TOCguide_TestCase {

	const CORE = "<!-- wp:table-of-contents /-->\n";
	const OURS = "<!-- wp:tocguide/table-of-contents /-->\n";

	/**
	 * Whether this test registered the stand-in.
	 *
	 * @var bool
	 */
	private $registered = false;

	/**
	 * Register the stand-in block.
	 */
	public function set_up() {
		parent::set_up();
		if ( ! WP_Block_Type_Registry::get_instance()->is_registered( 'core/table-of-contents' ) ) {
			register_block_type( 'core/table-of-contents', array( 'render_callback' => array( $this, 'render_core' ) ) );
			$this->registered = true;
		}
	}

	/**
	 * Remove the stand-in block.
	 */
	public function tear_down() {
		if ( $this->registered ) {
			unregister_block_type( 'core/table-of-contents' );
			$this->registered = false;
		}
		parent::tear_down();
	}

	/**
	 * Stand-in for the core render callback.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public function render_core( $attributes ) {
		$content = get_post()->post_content;
		if ( ! empty( $attributes['onlyIncludeCurrentPage'] ) ) {
			// Drop the page break wrappers, which are cut in half by the split.
			$content = preg_replace( '/<!-- \/?wp:nextpage -->/', '', $content );
			$pages   = explode( '<!--nextpage-->', $content );
			$content = $pages[ max( 1, (int) get_query_var( 'page' ) ) - 1 ];
		}

		$items = '';
		foreach ( parse_blocks( $content ) as $block ) {
			$max = isset( $attributes['maxLevel'] ) ? $attributes['maxLevel'] : 6;
			if ( 'core/heading' !== $block['blockName'] || $block['attrs']['level'] > $max ) {
				continue;
			}
			$tags = new WP_HTML_Tag_Processor( render_block( $block ) );
			$tags->next_tag();
			$items .= '<li data-core="' . esc_attr( (string) $tags->get_attribute( 'id' ) ) . '"></li>';
		}
		return '<ol>' . $items . '</ol>';
	}

	/**
	 * Ids the core outline found, in order. Empty string means no link.
	 *
	 * @param string $html Rendered page.
	 * @return string[]
	 */
	private function core_ids( $html ) {
		preg_match_all( '/data-core="([^"]*)"/', $html, $found );
		return $found[1];
	}

	/**
	 * Ids on the headings themselves, in order.
	 *
	 * @param string $html Rendered page.
	 * @return string[]
	 */
	private function heading_ids( $html ) {
		preg_match_all( '/<h[1-6][^>]*\sid="([^"]*)"/', $html, $found );
		return $found[1];
	}

	/**
	 * Both outlines and the headings agree, whichever block comes first.
	 */
	public function test_both_blocks_share_ids() {
		$body     = $this->heading( 'Intro' ) . $this->heading( 'Setup', 3 ) . $this->heading( 'Intro' ) . $this->heading( 'Custom', 2, 'mine' );
		$expected = array( 'intro', 'setup', 'intro-2', 'mine' );

		foreach ( array( self::CORE . self::OURS, self::OURS . self::CORE ) as $blocks ) {
			$html = $this->view( $this->make_post( $blocks . $body ) );
			$this->assertSame( $expected, $this->core_ids( $html ) );
			$this->assertSame( $expected, $this->heading_ids( $html ) );
			foreach ( $expected as $id ) {
				$this->assertStringContainsString( 'class="tocguide__link" href="#' . $id . '"', $html );
			}
		}
	}

	/**
	 * Headings the core block leaves out do not shift the ids after them.
	 */
	public function test_left_out_headings() {
		$body = $this->heading( 'One' ) . $this->heading( 'Deep', 3 )
			. str_replace( 'wp-block-heading', 'wp-block-heading no-toc', $this->heading( 'Skipped' ) ) . $this->heading( 'Two' );
		$html = $this->view( $this->make_post( '<!-- wp:table-of-contents {"maxLevel":2} /-->' . self::OURS . $body ) );
		$this->assertSame( array( 'one', '', 'two' ), $this->core_ids( $html ) );
	}

	/**
	 * A core outline limited to page 2 does not pick up a page 1 heading with the same text.
	 */
	public function test_current_page_only() {
		$break = "<!-- wp:nextpage -->\n<!--nextpage-->\n<!-- /wp:nextpage -->\n";
		$core  = '<!-- wp:table-of-contents {"onlyIncludeCurrentPage":true} /-->';
		$post  = $this->make_post( self::OURS . $this->heading( 'Same' ) . $break . $core . $this->heading( 'Same' ) );

		$this->go_to( add_query_arg( 'page', 2, get_permalink( $post ) ) );
		the_post();
		$html = apply_filters( 'the_content', get_the_content() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core hook.
		$this->assertSame( array( 'same-2' ), $this->core_ids( $html ) );
		$this->assertSame( array( 'same-2' ), $this->heading_ids( $html ) );
	}

	/**
	 * Posts without a TOCguide outline are left alone.
	 */
	public function test_core_block_alone_is_untouched() {
		$html = $this->view( $this->make_post( self::CORE . $this->heading( 'One' ) . $this->heading( 'Two' ) ) );
		$this->assertSame( array( '', '' ), $this->core_ids( $html ) );
		$this->assertSame( array(), $this->heading_ids( $html ) );
	}

	/**
	 * Auto-insert steps aside for the core block, whose links still work.
	 */
	public function test_auto_insert_skips_core_block() {
		$this->set_options( array( 'auto_insert' => 'before' ) );
		$body = $this->heading( 'One' ) . $this->heading( 'Two' );

		$html = $this->view( $this->make_post( self::CORE . $body ) );
		$this->assertStringNotContainsString( 'tocguide__link', $html );
		$this->assertSame( array( 'one', 'two' ), $this->core_ids( $html ) );
		$this->assertSame( array( 'one', 'two' ), $this->heading_ids( $html ) );

		$this->assertStringContainsString( 'tocguide__link', $this->view( $this->make_post( $body ) ) );
	}

	/**
	 * If the core block is not available it prints nothing, so auto-insert still runs.
	 */
	public function test_auto_insert_runs_without_core_block() {
		$this->set_options( array( 'auto_insert' => 'before' ) );
		unregister_block_type( 'core/table-of-contents' );
		$this->registered = false;
		$html             = $this->view( $this->make_post( self::CORE . $this->heading( 'One' ) . $this->heading( 'Two' ) ) );
		$this->assertStringContainsString( 'tocguide__link', $html );
	}
}
