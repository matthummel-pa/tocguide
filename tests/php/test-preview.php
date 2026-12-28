<?php
/**
 * The style editor's preview must stay private and must not save anything.
 *
 * @package TOCguide
 */

/**
 * Style editor preview tests.
 */
class Test_TOCguide_Preview extends TOCguide_TestCase {

	/**
	 * Load the class, which normally loads only for a preview or in wp-admin.
	 */
	public function set_up() {
		parent::set_up();
		require_once TOCGUIDE_DIR . 'includes/class-tocguide-preview.php';
	}

	/**
	 * Drop the posted form and the hooks a preview adds.
	 */
	public function tear_down() {
		unset( $_POST[ TOCguide_Preview::FIELD ], $_POST[ TOCguide_Settings::OPTION ] );
		remove_all_filters( 'pre_option_' . TOCguide_Settings::OPTION );
		parent::tear_down();
	}

	/**
	 * Post the settings form to the preview.
	 *
	 * @param string $role     Role of the current user.
	 * @param array  $settings Posted settings.
	 * @param string $nonce    Nonce, or empty for a valid one.
	 */
	private function post_preview( $role, $settings = array(), $nonce = '' ) {
		wp_set_current_user( self::factory()->user->create( array( 'role' => $role ) ) );
		$_POST[ TOCguide_Preview::FIELD ]    = '' !== $nonce ? $nonce : wp_create_nonce( TOCguide_Preview::FIELD );
		$_POST[ TOCguide_Settings::OPTION ] = wp_slash( $settings );
		TOCguide_Preview::start();
	}

	/**
	 * An editor cannot preview settings, even with a valid nonce.
	 */
	public function test_refuses_users_who_cannot_manage_options() {
		$this->expectException( WPDieException::class );
		$this->post_preview( 'editor' );
	}

	/**
	 * An administrator needs a valid nonce.
	 */
	public function test_refuses_a_bad_nonce() {
		$this->expectException( WPDieException::class );
		$this->post_preview( 'administrator', array(), 'wrong' );
	}

	/**
	 * Posted settings style the page, and the saved ones stay as they were.
	 */
	public function test_uses_posted_settings_without_saving_them() {
		$this->set_options( array( 'design_accent_color' => '#111111' ) );
		$post_id = $this->make_post( $this->heading( 'One' ) . $this->heading( 'Two' ) );

		$this->post_preview(
			'administrator',
			array(
				'auto_insert'         => 'none',
				'auto_style'          => 'card',
				'design_accent_color' => '#1d5fd6',
			)
		);
		$html = $this->view( $post_id );

		$this->assertStringContainsString( 'is-style-card', $html );
		$this->assertStringContainsString( '#1d5fd6', $html );
		$this->assertContains( 'tocguide-previewing', get_body_class() );
		$this->assertNotContains( 'tocguide-preview-own', get_body_class() );

		remove_all_filters( 'pre_option_' . TOCguide_Settings::OPTION );
		$this->assertSame( '#111111', get_option( TOCguide_Settings::OPTION )['design_accent_color'] );
	}

	/**
	 * Posted values are cleaned the same way as saved ones.
	 */
	public function test_cleans_posted_settings() {
		$this->post_preview( 'administrator', array( 'design_accent_color' => 'red;}</style><script>' ) );
		$this->assertSame( '', get_option( TOCguide_Settings::OPTION )['design_accent_color'] );
	}

	/**
	 * The page list skips posts with nothing to show and posts that are locked.
	 */
	public function test_lists_only_posts_with_an_outline() {
		$headings = $this->heading( 'One' ) . $this->heading( 'Two' );
		$this->make_post( $headings, array( 'post_title' => 'Good' ) );
		$this->make_post( $this->paragraph( 'No headings' ), array( 'post_title' => 'Empty' ) );
		$this->make_post(
			$headings,
			array(
				'post_title'    => 'Locked',
				'post_password' => 'pw',
			)
		);
		$this->make_post(
			$headings,
			array(
				'post_title'  => 'Draft',
				'post_status' => 'draft',
			)
		);

		$this->assertSame( array( 'Good' ), array_values( TOCguide_Preview::posts() ) );
	}
}
