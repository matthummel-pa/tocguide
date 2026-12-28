<?php
/**
 * Works alongside the WordPress Table of Contents block.
 *
 * @package TOCguide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Gives core/table-of-contents the same heading ids that TOCguide prints.
 *
 * The core block renders each heading a second time to read its id, and shows
 * plain text when there is none. TOCguide adds ids later, to the finished
 * content, so without this the core outline would lose its links. As of
 * WordPress 7.2 the core block ships only in the Gutenberg plugin.
 */
class TOCguide_Core_Toc {

	const BLOCK = 'core/table-of-contents';

	/**
	 * Next outline position to look at, or null when no core outline is rendering.
	 *
	 * @var int|null
	 */
	private static $next = null;

	/**
	 * Hook the filters.
	 */
	public static function boot() {
		add_filter( 'pre_render_block', array( __CLASS__, 'start' ), PHP_INT_MAX, 2 );
		add_filter( 'render_block_core/heading', array( __CLASS__, 'add_id' ), 10, 2 );
		add_filter( 'render_block_' . self::BLOCK, array( __CLASS__, 'stop' ), 1 );
	}

	/**
	 * Whether a post has a core outline that WordPress can render.
	 *
	 * @param WP_Post $post Post object.
	 * @return bool
	 */
	public static function in_post( $post ) {
		return has_block( self::BLOCK, $post ) && WP_Block_Type_Registry::get_instance()->is_registered( self::BLOCK );
	}

	/**
	 * Notice when a core outline starts rendering on a post that gets TOCguide ids.
	 *
	 * @param string|null $pre_render Output that replaces the block, if any.
	 * @param array       $block      Parsed block.
	 * @return string|null Unchanged.
	 */
	public static function start( $pre_render, $block ) {
		if ( null !== $pre_render || self::BLOCK !== $block['blockName'] ) {
			return $pre_render;
		}

		$post_id    = (int) get_the_ID();
		self::$next = null;
		if ( ! is_admin() && $post_id && TOCguide_Headings::is_current_post( $post_id )
			&& ! post_password_required( $post_id ) && TOCguide_Headings::should_inject_ids() ) {
			$page       = empty( $block['attrs']['onlyIncludeCurrentPage'] ) ? 1 : max( 1, (int) get_query_var( 'page' ) );
			self::$next = TOCguide_Headings::count_before_page( $post_id, $page );
		}
		return $pre_render;
	}

	/**
	 * Add the outline's id to a heading that the core block is reading.
	 *
	 * Headings arrive in document order. Some may be left out, by level for
	 * example, so look forward from the last match.
	 *
	 * @param string $html  Rendered heading.
	 * @param array  $block Parsed heading block.
	 * @return string
	 */
	public static function add_id( $html, $block ) {
		if ( null === self::$next ) {
			return $html;
		}

		$found = array();
		TOCguide_Headings::collect( array( $block ), $found );
		if ( empty( $found ) ) {
			return $html;
		}

		$heading  = $found[0];
		$headings = array_values( TOCguide_Headings::get_all( get_the_ID() ) );
		$total    = count( $headings );
		for ( $i = self::$next; $i < $total; $i++ ) {
			$same = '' !== $heading['slug']
				? $heading['slug'] === $headings[ $i ]['slug']
				: $heading['text'] === $headings[ $i ]['text'] && $heading['level'] === (int) $headings[ $i ]['level'];
			if ( ! $same ) {
				continue;
			}

			self::$next = $i + 1;
			$tags       = new WP_HTML_Tag_Processor( $html );
			while ( $tags->next_tag() ) {
				if ( preg_match( '/^H[1-6]$/', $tags->get_tag() ) ) {
					if ( null === $tags->get_attribute( 'id' ) ) {
						$tags->set_attribute( 'id', $headings[ $i ]['slug'] );
					}
					break;
				}
			}
			return $tags->get_updated_html();
		}
		return $html;
	}

	/**
	 * The core outline is done.
	 *
	 * @param string $html Rendered block.
	 * @return string Unchanged.
	 */
	public static function stop( $html ) {
		self::$next = null;
		return $html;
	}
}
