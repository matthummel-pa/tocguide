<?php
/**
 * Style editor section: controls beside a live preview.
 *
 * Fields named tocguide_settings[...] are saved. Fields with data-tocguide-mirror
 * repeat a setting that belongs to another tab, and are not posted themselves.
 *
 * @package TOCguide
 *
 * @var array  $settings         Current settings.
 * @var string $tocguide_opt     Option name.
 * @var string $tocguide_section Open section.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Print a color field: hex text, swatch, and clear button.
 *
 * @param string $key   Setting key.
 * @param string $label Visible label.
 * @param string $base  Swatch color while the setting is empty.
 */
$tocguide_color = static function ( $key, $label, $base ) use ( $tocguide_opt, $settings ) {
	?>
	<div class="tocguide-control">
		<label for="tocguide-color-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<span class="tocguide-color-field">
			<input type="color" value="<?php echo esc_attr( 7 === strlen( $settings[ $key ] ) ? $settings[ $key ] : $base ); ?>" data-base="<?php echo esc_attr( $base ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: color setting name. */ __( 'Pick %s', 'tocguide' ), $label ) ); ?>">
			<input type="text" id="tocguide-color-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $tocguide_opt . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $settings[ $key ] ); ?>" placeholder="<?php esc_attr_e( 'Built-in', 'tocguide' ); ?>" maxlength="7" spellcheck="false" autocomplete="off">
			<button type="button" class="tocguide-color-clear" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: color setting name. */ __( 'Clear %s', 'tocguide' ), $label ) ); ?>"><?php esc_html_e( 'Clear', 'tocguide' ); ?></button>
		</span>
	</div>
	<?php
};

/**
 * Print a size field: slider plus the exact value.
 *
 * @param string $key   Setting key.
 * @param string $label Visible label.
 * @param string $kind  Length kind for admin.js: size, box, signed, or number.
 * @param array  $range Slider min, max, step, unit, and position while empty.
 */
$tocguide_size = static function ( $key, $label, $kind, $range ) use ( $tocguide_opt, $settings ) {
	$id = 'tocguide-' . str_replace( '_', '-', $key );
	?>
	<div class="tocguide-control">
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
		<span class="tocguide-size-field">
			<input type="range" min="<?php echo esc_attr( $range[0] ); ?>" max="<?php echo esc_attr( $range[1] ); ?>" step="<?php echo esc_attr( $range[2] ); ?>" value="<?php echo esc_attr( $range[4] ); ?>" data-base="<?php echo esc_attr( $range[4] ); ?>" data-unit="<?php echo esc_attr( $range[3] ); ?>" data-tocguide-range="<?php echo esc_attr( $id ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: size setting name. */ __( '%s slider', 'tocguide' ), $label ) ); ?>">
			<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $tocguide_opt . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $settings[ $key ] ); ?>" placeholder="<?php esc_attr_e( 'Built-in', 'tocguide' ); ?>" data-tocguide-length="<?php echo esc_attr( $kind ); ?>">
		</span>
	</div>
	<?php
};

/**
 * Print a select.
 *
 * @param string $key     Setting key.
 * @param string $label   Visible label.
 * @param array  $choices Value => label.
 */
$tocguide_select = static function ( $key, $label, $choices ) use ( $tocguide_opt, $settings ) {
	$id = 'tocguide-' . str_replace( '_', '-', $key );
	?>
	<div class="tocguide-control">
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
		<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $tocguide_opt . '[' . $key . ']' ); ?>">
			<?php foreach ( $choices as $tocguide_value => $tocguide_label ) : ?>
				<option value="<?php echo esc_attr( $tocguide_value ); ?>" <?php selected( (string) $settings[ $key ], (string) $tocguide_value ); ?>><?php echo esc_html( $tocguide_label ); ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<?php
};

$tocguide_looks = array(
	'built-in' => __( 'Built-in green', 'tocguide' ),
	'blue'     => __( 'Blue', 'tocguide' ),
	'card'     => __( 'Blue card', 'tocguide' ),
	'quiet'    => __( 'Quiet lines', 'tocguide' ),
);

$tocguide_presets = array(
	'default'   => __( 'Default', 'tocguide' ),
	'minimal'   => __( 'Minimal', 'tocguide' ),
	'boxed'     => __( 'Boxed', 'tocguide' ),
	'underline' => __( 'Underline', 'tocguide' ),
	'card'      => __( 'Card', 'tocguide' ),
);

$tocguide_weights = array( '' => __( 'Built-in', 'tocguide' ) ) + array_combine( range( 100, 900, 100 ), range( 100, 900, 100 ) );
foreach ( array( 'normal', 'bold' ) as $tocguide_word ) {
	// Older versions could save these words. Keep them selectable where they are in use.
	if ( in_array( $tocguide_word, array( $settings['design_font_weight'], $settings['design_title_weight'] ), true ) ) {
		$tocguide_weights[ $tocguide_word ] = $tocguide_word;
	}
}

$tocguide_features = array(
	'auto_section_time'     => __( 'Reading time per section', 'tocguide' ),
	'auto_guide_mode'       => __( 'Reading Guide', 'tocguide' ),
	'auto_reading_progress' => __( 'Reading progress bar', 'tocguide' ),
	'auto_export'           => __( 'Copy, download, and print bar', 'tocguide' ),
	'auto_collapsible'      => __( 'Collapse button', 'tocguide' ),
	'auto_show_close'       => __( 'Close button', 'tocguide' ),
	'auto_focus_mode'       => __( 'Focus button', 'tocguide' ),
	'auto_sticky'           => __( 'Sticky while scrolling', 'tocguide' ),
	'auto_two_columns'      => __( 'Two columns', 'tocguide' ),
	'auto_compact'          => __( 'Compact spacing', 'tocguide' ),
	'auto_underline'        => __( 'Underline links', 'tocguide' ),
);
?>
<section class="tocguide-card tocguide-editor" id="tocguide-section-design" role="tabpanel" aria-labelledby="tocguide-tab-design"<?php echo 'design' === $tocguide_section ? '' : ' hidden'; ?>>
	<div class="tocguide-editor__controls">
		<h2><?php esc_html_e( 'Style editor', 'tocguide' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Change anything here and the preview follows. Your site keeps its current look until you save.', 'tocguide' ); ?></p>

		<div class="tocguide-editor__js">
			<div class="tocguide-editor__buttons" role="group" aria-label="<?php esc_attr_e( 'Start from', 'tocguide' ); ?>">
				<?php foreach ( $tocguide_looks as $tocguide_slug => $tocguide_label ) : ?>
					<button type="button" class="button" data-tocguide-look="<?php echo esc_attr( $tocguide_slug ); ?>"><?php echo esc_html( $tocguide_label ); ?></button>
				<?php endforeach; ?>
			</div>
			<div class="tocguide-editor__buttons">
				<button type="button" class="button" id="tocguide-editor-undo" disabled><?php esc_html_e( 'Undo', 'tocguide' ); ?></button>
				<button type="button" class="button" id="tocguide-editor-redo" disabled><?php esc_html_e( 'Redo', 'tocguide' ); ?></button>
				<button type="button" class="button" id="tocguide-editor-revert" disabled><?php esc_html_e( 'Back to saved', 'tocguide' ); ?></button>
			</div>
			<p class="description" id="tocguide-editor-state"></p>
		</div>

		<details open>
			<summary><?php esc_html_e( 'Preset', 'tocguide' ); ?></summary>
			<fieldset class="tocguide-style-picker">
				<legend class="screen-reader-text"><?php esc_html_e( 'Outline style', 'tocguide' ); ?></legend>
				<?php foreach ( $tocguide_presets as $tocguide_slug => $tocguide_label ) : ?>
					<label class="tocguide-style-picker__option">
						<input type="radio" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_style]" value="<?php echo esc_attr( $tocguide_slug ); ?>" <?php checked( $settings['auto_style'], $tocguide_slug ); ?>>
						<span><?php echo esc_html( $tocguide_label ); ?></span>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<p class="description"><?php esc_html_e( 'Applies to auto-inserted outlines. A block you add by hand keeps the style chosen in the editor.', 'tocguide' ); ?></p>
			<label class="tocguide-check">
				<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[exclude_theme_styles]" value="1" <?php checked( $settings['exclude_theme_styles'], 1 ); ?>>
				<?php esc_html_e( 'Exclude theme styles, so the theme cannot restyle the list', 'tocguide' ); ?>
			</label>
		</details>

		<details open>
			<summary><?php esc_html_e( 'Colors', 'tocguide' ); ?></summary>
			<?php
			$tocguide_color( 'design_accent_color', __( 'Accent', 'tocguide' ), '#2f6f4e' );
			$tocguide_color( 'design_bg_color', __( 'Background', 'tocguide' ), '#ffffff' );
			$tocguide_color( 'design_text_color', __( 'Text', 'tocguide' ), '#1b1f26' );
			$tocguide_color( 'design_title_color', __( 'Title', 'tocguide' ), '#1b1f26' );
			$tocguide_color( 'design_link_color', __( 'Links', 'tocguide' ), '#1b1f26' );
			$tocguide_color( 'design_link_hover', __( 'Link hover', 'tocguide' ), '#1b1f26' );
			$tocguide_color( 'design_icon_color', __( 'Icons', 'tocguide' ), '#2f6f4e' );
			?>
		</details>

		<details>
			<summary><?php esc_html_e( 'Type', 'tocguide' ); ?></summary>
			<?php
			$tocguide_select(
				'design_font_family',
				__( 'Font', 'tocguide' ),
				array(
					''          => __( 'Built-in', 'tocguide' ),
					'system'    => __( 'System UI', 'tocguide' ),
					'geometric' => __( 'Geometric sans', 'tocguide' ),
					'neutral'   => __( 'Neutral sans (Arial)', 'tocguide' ),
					'mono'      => __( 'Monospace', 'tocguide' ),
				)
			);
			$tocguide_size( 'design_font_size', __( 'Text size', 'tocguide' ), 'size', array( 12, 24, 1, 'px', 17 ) );
			$tocguide_size( 'design_title_size', __( 'Title size', 'tocguide' ), 'size', array( 14, 36, 1, 'px', 18 ) );
			$tocguide_select( 'design_font_weight', __( 'Link weight', 'tocguide' ), $tocguide_weights );
			$tocguide_select( 'design_title_weight', __( 'Title weight', 'tocguide' ), $tocguide_weights );
			$tocguide_size( 'design_line_height', __( 'Line height', 'tocguide' ), 'number', array( 1, 2.4, 0.1, '', 1.6 ) );
			$tocguide_size( 'design_letter_spacing', __( 'Letter spacing', 'tocguide' ), 'signed', array( -0.05, 0.1, 0.01, 'em', 0 ) );
			$tocguide_select(
				'design_text_transform',
				__( 'Link case', 'tocguide' ),
				array(
					''           => __( 'As written', 'tocguide' ),
					'capitalize' => __( 'Capitalize words', 'tocguide' ),
					'uppercase'  => __( 'Uppercase', 'tocguide' ),
				)
			);
			?>
		</details>

		<details>
			<summary><?php esc_html_e( 'Spacing', 'tocguide' ); ?></summary>
			<?php
			$tocguide_size( 'design_item_gap', __( 'Item spacing', 'tocguide' ), 'size', array( 0, 24, 1, 'px', 6 ) );
			$tocguide_size( 'design_padding', __( 'Padding', 'tocguide' ), 'box', array( 0, 56, 2, 'px', 26 ) );
			?>
		</details>

		<details>
			<summary><?php esc_html_e( 'Border and corners', 'tocguide' ); ?></summary>
			<?php
			$tocguide_size( 'design_border_radius', __( 'Box corners', 'tocguide' ), 'size', array( 0, 32, 1, 'px', 8 ) );
			$tocguide_select(
				'design_border_fill',
				__( 'Border', 'tocguide' ),
				array(
					''         => __( 'Preset border', 'tocguide' ),
					'solid'    => __( 'Solid color', 'tocguide' ),
					'gradient' => __( 'Gradient', 'tocguide' ),
				)
			);
			$tocguide_color( 'design_border_color', __( 'Border color', 'tocguide' ), '#dcdcde' );
			$tocguide_color( 'design_border_end', __( 'Gradient end', 'tocguide' ), '#b6cdc1' );
			$tocguide_size( 'design_border_width', __( 'Border width', 'tocguide' ), 'size', array( 0, 8, 1, 'px', 1 ) );
			$tocguide_select(
				'design_border_style',
				__( 'Border style', 'tocguide' ),
				array(
					''       => __( 'Built-in', 'tocguide' ),
					'solid'  => __( 'Solid', 'tocguide' ),
					'dashed' => __( 'Dashed', 'tocguide' ),
					'dotted' => __( 'Dotted', 'tocguide' ),
					'double' => __( 'Double', 'tocguide' ),
					'none'   => __( 'None', 'tocguide' ),
				)
			);
			$tocguide_select(
				'design_shadow',
				__( 'Shadow', 'tocguide' ),
				array(
					''       => __( 'Built-in', 'tocguide' ),
					'soft'   => __( 'Soft', 'tocguide' ),
					'medium' => __( 'Medium', 'tocguide' ),
				)
			);
			?>
			<p class="description" id="tocguide-editor-border-note"></p>
		</details>

		<details>
			<summary><?php esc_html_e( 'List markers', 'tocguide' ); ?></summary>
			<div class="tocguide-control tocguide-editor__js">
				<label for="tocguide-editor-markers"><?php esc_html_e( 'Markers', 'tocguide' ); ?></label>
				<select id="tocguide-editor-markers">
					<option value="bullets"><?php esc_html_e( 'Bullets', 'tocguide' ); ?></option>
					<option value="numbers"><?php esc_html_e( 'Numbers (1, 2, 3)', 'tocguide' ); ?></option>
					<option value="nested"><?php esc_html_e( 'Nested (1, 1.1, 1.1.1)', 'tocguide' ); ?></option>
					<option value="upper-alpha"><?php esc_html_e( 'Letters (A, B, C)', 'tocguide' ); ?></option>
					<option value="lower-alpha"><?php esc_html_e( 'Small letters (a, b, c)', 'tocguide' ); ?></option>
					<option value="upper-roman"><?php esc_html_e( 'Roman numerals (I, II, III)', 'tocguide' ); ?></option>
					<option value="lower-roman"><?php esc_html_e( 'Small Roman numerals (i, ii, iii)', 'tocguide' ); ?></option>
					<option value="none"><?php esc_html_e( 'None', 'tocguide' ); ?></option>
				</select>
			</div>
			<?php
			$tocguide_select(
				'design_marker_style',
				__( 'Number shape', 'tocguide' ),
				array(
					''       => __( 'Circle', 'tocguide' ),
					'square' => __( 'Rounded square', 'tocguide' ),
					'plain'  => __( 'Plain number', 'tocguide' ),
				)
			);
			$tocguide_size( 'design_marker_radius', __( 'Marker corners', 'tocguide' ), 'size', array( 0, 20, 1, 'px', 20 ) );
			$tocguide_size( 'design_marker_size', __( 'Marker size', 'tocguide' ), 'size', array( 14, 40, 1, 'px', 20 ) );
			$tocguide_color( 'design_marker_color', __( 'Marker', 'tocguide' ), '#2f6f4e' );
			$tocguide_color( 'design_marker_text', __( 'Marker number', 'tocguide' ), '#ffffff' );
			?>
		</details>

		<details class="tocguide-editor__js">
			<summary><?php esc_html_e( 'Position and features', 'tocguide' ); ?></summary>
			<p class="description"><?php esc_html_e( 'For auto-inserted outlines. A block you add by hand has its own options. The other tabs hold more settings for these.', 'tocguide' ); ?></p>
			<div class="tocguide-control">
				<label for="tocguide-editor-position"><?php esc_html_e( 'Auto-insert', 'tocguide' ); ?></label>
				<select id="tocguide-editor-position" data-tocguide-mirror="auto_insert">
					<option value="none"><?php esc_html_e( 'Off', 'tocguide' ); ?></option>
					<option value="before"><?php esc_html_e( 'Top of content', 'tocguide' ); ?></option>
					<option value="after_first_heading"><?php esc_html_e( 'After the first heading', 'tocguide' ); ?></option>
					<option value="fixed-left"><?php esc_html_e( 'Fixed left', 'tocguide' ); ?></option>
				</select>
			</div>
			<?php foreach ( $tocguide_features as $tocguide_key => $tocguide_label ) : ?>
				<label class="tocguide-check">
					<input type="checkbox" data-tocguide-mirror="<?php echo esc_attr( $tocguide_key ); ?>">
					<?php echo esc_html( $tocguide_label ); ?>
				</label>
			<?php endforeach; ?>
		</details>
	</div>

	<div class="tocguide-editor__stage tocguide-editor__js" role="group" aria-label="<?php esc_attr_e( 'Live preview', 'tocguide' ); ?>">
		<div class="tocguide-editor__bar">
			<label for="tocguide-editor-page" class="screen-reader-text"><?php esc_html_e( 'Page to preview', 'tocguide' ); ?></label>
			<select id="tocguide-editor-page">
				<option value="<?php echo esc_url( admin_url( 'admin-ajax.php?action=tocguide_preview' ) ); ?>" data-sample="1"><?php esc_html_e( 'Sample article', 'tocguide' ); ?></option>
				<?php foreach ( TOCguide_Preview::posts() as $tocguide_link => $tocguide_label ) : ?>
					<option value="<?php echo esc_url( $tocguide_link ); ?>"><?php echo esc_html( $tocguide_label ); ?></option>
				<?php endforeach; ?>
			</select>
			<span class="tocguide-editor__buttons" role="group" aria-label="<?php esc_attr_e( 'Screen size', 'tocguide' ); ?>">
				<button type="button" class="button" data-tocguide-width="1280" aria-pressed="true"><?php esc_html_e( 'Desktop', 'tocguide' ); ?></button>
				<button type="button" class="button" data-tocguide-width="820" aria-pressed="false"><?php esc_html_e( 'Tablet', 'tocguide' ); ?></button>
				<button type="button" class="button" data-tocguide-width="390" aria-pressed="false"><?php esc_html_e( 'Phone', 'tocguide' ); ?></button>
			</span>
			<button type="button" class="button" id="tocguide-editor-dark" aria-pressed="false"><?php esc_html_e( 'Dark page', 'tocguide' ); ?></button>
			<button type="button" class="button" id="tocguide-editor-compare" aria-pressed="false"><?php esc_html_e( 'Show saved look', 'tocguide' ); ?></button>
		</div>
		<div class="tocguide-editor__hold" id="tocguide-editor-hold">
			<iframe name="tocguide-editor-frame" id="tocguide-editor-frame" title="<?php esc_attr_e( 'Outline preview', 'tocguide' ); ?>"></iframe>
		</div>
		<p class="tocguide-editor__note" id="tocguide-editor-note" role="status"></p>
		<p class="tocguide-editor__contrast" id="tocguide-editor-contrast"></p>
	</div>
</section>
