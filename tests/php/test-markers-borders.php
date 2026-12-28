<?php
/**
 * Marker formats, marker shape, and borders from the style editor.
 *
 * @package TOCguide
 */

/**
 * Marker and border tests.
 */
class Test_TOCguide_Markers_Borders extends TOCguide_TestCase {

	/**
	 * Marker labels printed for a number of headings.
	 *
	 * @param string $numbering Number format.
	 * @param int    $total     Number of headings.
	 * @return string[]
	 */
	private function labels( $numbering, $total ) {
		$headings = '';
		for ( $i = 1; $i <= $total; $i++ ) {
			$headings .= $this->heading( 'Part ' . $i );
		}
		$html = $this->view( $this->make_post( '[tocguide numbering="' . $numbering . '"]' . $headings ) );
		preg_match_all( '/<span class="tocguide__marker">([^<]*)</', $html, $found );
		return $found[1];
	}

	/**
	 * Letters go on past Z, and Roman numerals subtract.
	 */
	public function test_number_formats() {
		$upper = $this->labels( 'upper-alpha', 53 );
		$this->assertSame( array( 'A', 'Z', 'AA', 'AZ', 'BA' ), array( $upper[0], $upper[25], $upper[26], $upper[51], $upper[52] ) );

		$roman = $this->labels( 'lower-roman', 49 );
		$this->assertSame( array( 'i', 'iv', 'ix', 'xlix' ), array( $roman[0], $roman[3], $roman[8], $roman[48] ) );

		$this->assertSame( array( '1', '2' ), $this->labels( 'default" ordered="1', 2 ) );
		$this->assertSame( array(), $this->labels( 'bogus', 2 ) );
	}

	/**
	 * A site that never touched the new settings prints none of them.
	 */
	public function test_defaults_add_nothing() {
		$html = $this->view( $this->make_post( '[tocguide]' . $this->heading( 'One' ) . $this->heading( 'Two' ) ) );
		$this->assertStringContainsString( '<nav', $html );
		$this->assertStringNotContainsString( 'has-border-', $html );
		$this->assertStringNotContainsString( '--tocguide-marker-', $html );
		$this->assertStringNotContainsString( '--tocguide-border-end', $html );
	}

	/**
	 * Saved values reach the outline, and bad ones do not.
	 */
	public function test_saved_values_reach_the_outline() {
		$clean = TOCguide_Settings::sanitize(
			array(
				'design_border_fill'   => 'gradient',
				'design_border_end'    => '#22D3EE',
				'design_marker_radius' => '4',
				'design_marker_size'   => '28px',
				'auto_numbering'       => 'upper-roman',
			)
		);
		$this->assertSame( 'upper-roman', $clean['auto_numbering'] );
		$this->set_options( $clean );

		$html = $this->view( $this->make_post( '[tocguide]' . $this->heading( 'One' ) . $this->heading( 'Two' ) ) );
		foreach ( array( 'has-border-gradient', '--tocguide-border-end:#22d3ee', '--tocguide-marker-radius:4px', '--tocguide-marker-size:28px' ) as $part ) {
			$this->assertStringContainsString( $part, $html );
		}

		$bad = TOCguide_Settings::sanitize(
			array(
				'design_border_fill' => 'url(x)',
				'design_border_end'  => 'red;}',
				'design_marker_size' => '9px;color:red',
				'auto_numbering'     => 'greek',
			)
		);
		$this->assertSame( array( '', '', '', 'default' ), array( $bad['design_border_fill'], $bad['design_border_end'], $bad['design_marker_size'], $bad['auto_numbering'] ) );
	}

	/**
	 * A block's own border wins over the site-wide one. Its own corners do not count.
	 */
	public function test_block_border_wins() {
		$this->set_options( array( 'design_border_fill' => 'solid' ) );
		$this->assertContains( 'has-border-solid', TOCguide_Settings::appearance_classes( array( 'style' => array( 'border' => array( 'radius' => '4px' ) ) ) ) );
		$this->assertNotContains( 'has-border-solid', TOCguide_Settings::appearance_classes( array( 'style' => array( 'border' => array( 'width' => '4px' ) ) ) ) );
		$this->assertNotContains( 'has-border-solid', TOCguide_Settings::appearance_classes( array( 'borderColor' => 'contrast' ) ) );
	}
}
