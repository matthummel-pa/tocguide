<?php
/**
 * Password-protected posts must not leak their outline.
 *
 * @package TOCguide
 */

/**
 * Password protection tests.
 */
class Test_TOCguide_Password_Protected extends TOCguide_TestCase {

	/**
	 * A post with two secret headings.
	 *
	 * @param string $password Post password.
	 * @return int
	 */
	private function secret_post( $password ) {
		return $this->make_post(
			$this->heading( 'Secret plan' ) . $this->paragraph( 'Hidden body' ) . $this->heading( 'Secret price' ),
			array( 'post_password' => $password )
		);
	}

	/**
	 * Every auto-insert position keeps headings, previews, and schema private.
	 *
	 * @dataProvider positions
	 * @param string $position Auto-insert position.
	 */
	public function test_auto_insert_prints_nothing( $position ) {
		$this->set_options(
			array(
				'auto_insert'     => $position,
				'auto_guide_mode' => 1,
				'schema_markup'   => 1,
			)
		);
		wp_dequeue_script( TOCguide_Headings::SCRIPT_HANDLE );
		$html = $this->view( $this->secret_post( 'pw' ) );

		$this->assertStringContainsString( 'post-password-form', $html );
		$this->assertStringNotContainsString( 'Secret', $html );
		$this->assertStringNotContainsString( 'Hidden body', $html );
		$this->assertFalse( wp_script_is( TOCguide_Headings::SCRIPT_HANDLE, 'enqueued' ) );
	}

	/**
	 * Auto-insert positions.
	 *
	 * @return array
	 */
	public function positions() {
		return array(
			array( 'before' ),
			array( 'after_first_heading' ),
			array( 'fixed-left' ),
		);
	}

	/**
	 * A block placed outside the content, such as in a template, is private too.
	 */
	public function test_direct_render_prints_nothing() {
		$post_id = $this->secret_post( 'pw' );
		$this->assertSame( '', TOCguide_Headings::render_nav( array( 'showH2' => true ), $post_id, false ) );
	}

	/**
	 * A public post still gets its outline.
	 */
	public function test_public_post_keeps_outline() {
		$this->set_options( array( 'auto_insert' => 'before' ) );
		$this->assertStringContainsString( 'href="#secret-plan"', $this->view( $this->secret_post( '' ) ) );
	}
}
