<?php
/**
 * Shared helpers for TOCguide tests.
 *
 * @package TOCguide
 */

/**
 * Base test case.
 */
abstract class TOCguide_TestCase extends WP_UnitTestCase {

	/**
	 * Heading block markup.
	 *
	 * @param string $text  Heading HTML.
	 * @param int    $level Heading level.
	 * @param string $id    Optional HTML anchor.
	 * @return string
	 */
	protected function heading( $text, $level = 2, $id = '' ) {
		$attr = '' !== $id ? ' id="' . $id . '"' : '';
		return '<!-- wp:heading {"level":' . $level . '} --><h' . $level . ' class="wp-block-heading"' . $attr . '>'
			. $text . '</h' . $level . '><!-- /wp:heading -->' . "\n";
	}

	/**
	 * Paragraph block markup.
	 *
	 * @param string $text Paragraph text.
	 * @return string
	 */
	protected function paragraph( $text ) {
		return '<!-- wp:paragraph --><p>' . $text . '</p><!-- /wp:paragraph -->' . "\n";
	}

	/**
	 * Save plugin settings on top of the defaults.
	 *
	 * @param array $settings Settings to change.
	 */
	protected function set_options( $settings ) {
		update_option( TOCguide_Settings::OPTION, array_merge( TOCguide_Settings::defaults(), $settings ) );
	}

	/**
	 * Create a post.
	 *
	 * @param string $content Post content.
	 * @param array  $args    Extra post fields.
	 * @return int
	 */
	protected function make_post( $content, $args = array() ) {
		return self::factory()->post->create(
			array_merge(
				array(
					'post_content' => $content,
					'post_excerpt' => '',
				),
				$args
			)
		);
	}

	/**
	 * Visit a post and return the content as a theme would print it.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	protected function view( $post_id ) {
		$this->go_to( get_permalink( $post_id ) );
		ob_start();
		while ( have_posts() ) {
			the_post();
			the_content();
		}
		return ob_get_clean();
	}
}
