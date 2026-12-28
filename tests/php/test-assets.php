<?php
/**
 * Pages load the outline's assets only when they show an outline.
 *
 * @package TOCguide
 */

/**
 * Asset loading and settings autoload.
 */
class Test_Assets extends TOCguide_TestCase {

	/**
	 * Start each test with nothing enqueued and nothing printed.
	 */
	public function set_up() {
		parent::set_up();
		$this->reset_page();
	}

	/**
	 * Leave no assets behind for other tests.
	 */
	public function tear_down() {
		$this->reset_page();
		parent::tear_down();
	}

	/**
	 * Forget what the previous page loaded.
	 */
	private function reset_page() {
		wp_dequeue_style( TOCguide_Headings::STYLE_HANDLE );
		wp_dequeue_script( TOCguide_Headings::SCRIPT_HANDLE );
		$printed = new ReflectionProperty( 'TOCguide_Headings', 'printed' );
		if ( PHP_VERSION_ID < 80100 ) {
			$printed->setAccessible( true );
		}
		$printed->setValue( null, false );
	}

	/**
	 * Run the head enqueue step for a post.
	 *
	 * @param int  $post_id  Post ID.
	 * @param bool $load_all Act like WordPress before 6.9, which loads all block CSS.
	 */
	private function load_head( $post_id, $load_all = false ) {
		$this->go_to( get_permalink( $post_id ) );
		if ( $load_all ) {
			wp_enqueue_style( TOCguide_Headings::STYLE_HANDLE );
		}
		tocguide()->enqueue_front_assets();
	}

	/**
	 * Check whether both assets are loaded.
	 *
	 * @param bool $expected Whether they should be.
	 */
	private function assert_loaded( $expected ) {
		$this->assertSame( $expected, wp_style_is( TOCguide_Headings::STYLE_HANDLE, 'enqueued' ), 'Stylesheet' );
		$this->assertSame( $expected, wp_script_is( TOCguide_Headings::SCRIPT_HANDLE, 'enqueued' ), 'Script' );
	}

	/**
	 * Two headings, enough for an outline.
	 *
	 * @return string
	 */
	private function two_headings() {
		return $this->heading( 'One' ) . $this->heading( 'Two' );
	}

	/**
	 * A block or shortcode in the post loads the assets in the head.
	 */
	public function test_block_and_shortcode_load_assets() {
		foreach ( array( '<!-- wp:tocguide/table-of-contents /-->', '[tocguide]' ) as $outline ) {
			$this->reset_page();
			$this->load_head( $this->make_post( $outline . $this->two_headings() ) );
			$this->assert_loaded( true );
		}
	}

	/**
	 * Auto-insert loads the assets only where it prints an outline.
	 */
	public function test_auto_insert_loads_assets_only_with_an_outline() {
		$this->set_options( array( 'auto_insert' => 'before' ) );

		$this->load_head( $this->make_post( $this->two_headings() ) );
		$this->assert_loaded( true );

		$without = array(
			'no headings'  => $this->make_post( $this->paragraph( 'Text' ) ),
			'one heading'  => $this->make_post( $this->heading( 'One' ) ),
			'another type' => $this->make_post( $this->two_headings(), array( 'post_type' => 'page' ) ),
			'protected'    => $this->make_post( $this->two_headings(), array( 'post_password' => 'secret' ) ),
		);
		foreach ( $without as $post_id ) {
			$this->reset_page();
			$this->load_head( $post_id );
			$this->assert_loaded( false );
		}
	}

	/**
	 * Auto-insert skips posts with the WordPress outline, so nothing loads there.
	 */
	public function test_core_outline_does_not_load_assets() {
		$this->set_options( array( 'auto_insert' => 'before' ) );
		$stand_in = ! WP_Block_Type_Registry::get_instance()->is_registered( TOCguide_Core_Toc::BLOCK );
		if ( $stand_in ) {
			register_block_type( TOCguide_Core_Toc::BLOCK );
		}
		$this->load_head( $this->make_post( '<!-- wp:table-of-contents /-->' . $this->two_headings() ) );
		if ( $stand_in ) {
			unregister_block_type( TOCguide_Core_Toc::BLOCK );
		}
		$this->assert_loaded( false );
	}

	/**
	 * CSS that WordPress loaded for every block is removed again.
	 */
	public function test_unused_stylesheet_is_removed() {
		$this->load_head( $this->make_post( $this->two_headings() ), true );
		$this->assert_loaded( false );
	}

	/**
	 * CSS stays in the head when a widget holds an outline.
	 */
	public function test_stylesheet_stays_for_widgets() {
		update_option( 'widget_block', array( 2 => array( 'content' => '<!-- wp:tocguide/table-of-contents /-->' ) ) );
		$this->load_head( $this->make_post( $this->two_headings() ), true );
		$this->assertTrue( wp_style_is( TOCguide_Headings::STYLE_HANDLE, 'enqueued' ) );
	}

	/**
	 * CSS stays when a block theme printed the outline before the head.
	 */
	public function test_stylesheet_stays_after_an_early_outline() {
		$post_id = $this->make_post( $this->two_headings() );
		$this->go_to( get_permalink( $post_id ) );
		TOCguide_Headings::render_nav( TOCguide_Settings::block_attributes(), $post_id, false );
		tocguide()->enqueue_front_assets();
		$this->assert_loaded( true );
	}

	/**
	 * Settings stored by an older version start to autoload.
	 */
	public function test_settings_autoload() {
		delete_option( TOCguide_Settings::OPTION );
		TOCguide_Plugin::activate();
		$this->assertArrayHasKey( TOCguide_Settings::OPTION, wp_load_alloptions( true ) );

		wp_set_option_autoload( TOCguide_Settings::OPTION, false );
		$this->assertArrayNotHasKey( TOCguide_Settings::OPTION, wp_load_alloptions( true ) );

		TOCguide_Settings::autoload();
		$this->assertArrayHasKey( TOCguide_Settings::OPTION, wp_load_alloptions( true ) );
	}
}
