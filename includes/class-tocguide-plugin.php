<?php
/**
 * Plugin bootstrap, hooks, shortcode, and auto-insert.
 *
 * @package TOCguide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main plugin controller.
 */
class TOCguide_Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var TOCguide_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get the singleton.
	 *
	 * @return TOCguide_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hook everything. Safe to call once.
	 */
	public function boot() {
		add_action( 'init', array( $this, 'register_block' ) );
		add_action( 'init', array( $this, 'register_shortcode' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'editor_settings' ), 20 );
		add_action( 'update_option_' . TOCguide_Settings::OPTION, array( $this, 'purge_page_cache' ) );
		add_action( 'add_option_' . TOCguide_Settings::OPTION, array( $this, 'purge_page_cache' ) );
		add_action( 'admin_init', array( 'TOCguide_Settings', 'register' ) );
		add_action( 'admin_init', array( 'TOCguide_Settings', 'autoload' ) );

		// Late, so blocks, shortcodes, and page builders have all printed their headings.
		add_filter( 'the_content', array( $this, 'inject_heading_ids' ), 999 );
		add_action( 'wp_footer', array( 'TOCguide_Headings', 'print_schema' ), 20 );
		TOCguide_Core_Toc::boot();

		add_filter( 'the_content', array( $this, 'auto_insert' ), 12 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_front_assets' ), 20 );
		add_filter( 'plugin_action_links_' . TOCGUIDE_BASENAME, array( $this, 'action_links' ) );
		add_filter( 'plugin_row_meta', array( $this, 'row_meta' ), 10, 2 );

		if ( is_admin() ) {
			require_once TOCGUIDE_DIR . 'includes/class-tocguide-admin.php';
			TOCguide_Admin::instance()->boot();
		} elseif ( isset( $_POST['tocguide_preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- TOCguide_Preview::start() verifies it.
			require_once TOCGUIDE_DIR . 'includes/class-tocguide-preview.php';
			TOCguide_Preview::boot();
		}
	}

	/**
	 * Register the dynamic block from compiled metadata.
	 */
	public function register_block() {
		$build = TOCGUIDE_DIR . 'build';
		if ( ! file_exists( $build . '/block.json' ) ) {
			return;
		}
		register_block_type( $build );
	}

	/**
	 * Pass design settings into the block editor so the canvas matches the front end.
	 */
	public function editor_settings() {
		$handle = 'tocguide-table-of-contents-editor-script';
		if ( ! wp_script_is( $handle, 'registered' ) ) {
			return;
		}

		$design = TOCguide_Settings::get();
		$config = array(
			'excludeThemeStyles' => ! empty( $design['exclude_theme_styles'] ),
			'markerStyle'        => isset( $design['design_marker_style'] ) ? $design['design_marker_style'] : '',
			'borderFill'         => isset( $design['design_border_fill'] ) ? $design['design_border_fill'] : '',
			'shadow'             => isset( $design['design_shadow'] ) ? $design['design_shadow'] : '',
			'designVars'         => TOCguide_Settings::design_css_vars(),
			'accents'            => self::accent_map(),
		);

		wp_add_inline_script(
			$handle,
			'window.tocguideEditor = ' . wp_json_encode( $config ) . ';',
			'before'
		);
	}

	/**
	 * How WordPress strips accents in the site language.
	 *
	 * The editor uses it to work out the same heading slugs as sanitize_title().
	 *
	 * @return array<string, string> Accented text to plain text, changed entries only.
	 */
	public static function accent_map() {
		$from = array( 'l·l', '€', '£' );
		// Latin-1 Supplement to Latin Extended-B, then Latin Extended Additional.
		foreach ( array_merge( range( 0xA0, 0x24F ), range( 0x1E00, 0x1EFF ) ) as $code ) {
			$from[] = html_entity_decode( '&#' . $code . ';', ENT_QUOTES, 'UTF-8' );
		}

		$from = array_values( array_unique( $from ) );
		$to   = explode( "\n", remove_accents( implode( "\n", $from ) ) );

		return count( $from ) === count( $to ) ? array_diff_assoc( array_combine( $from, $to ), array_combine( $from, $from ) ) : array();
	}

	/**
	 * Drop full-page caches after design or layout settings change.
	 *
	 * Saved colours and presets are printed into the post HTML. A page cache
	 * would keep showing the previous outline until it expired.
	 */
	public function purge_page_cache() {
		if ( has_action( 'litespeed_purge_all' ) ) {
			do_action( 'litespeed_purge_all' );
		}
		if ( function_exists( 'rocket_clean_domain' ) ) {
			rocket_clean_domain();
		}
		if ( function_exists( 'w3tc_flush_posts' ) ) {
			w3tc_flush_posts();
		}
		if ( function_exists( 'wp_cache_clear_cache' ) ) {
			wp_cache_clear_cache();
		}
	}

	/**
	 * Add the outline's anchor ids to the headings in the finished content.
	 *
	 * Working on the_content rather than on each block keeps headings from the
	 * theme's templates out of it, and every call starts fresh, so building an
	 * excerpt first does not use the ids up.
	 *
	 * @param string $content Rendered post content.
	 * @return string
	 */
	public function inject_heading_ids( $content ) {
		$post_id = (int) get_the_ID();
		if ( is_admin() || ! $post_id || ! in_the_loop() || ! TOCguide_Headings::is_current_post( $post_id ) ) {
			return $content;
		}

		if ( post_password_required( $post_id ) || ! TOCguide_Headings::should_inject_ids() ) {
			return $content;
		}

		return TOCguide_Headings::inject_ids_in_html( $content, TOCguide_Headings::get_page( $post_id, max( 1, (int) get_query_var( 'page' ) ) ) );
	}

	/**
	 * [tocguide] shortcode — same output as the block, for classic content and theme templates.
	 *
	 * @param array|string $atts Shortcode attributes.
	 * @return string
	 */
	public function shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'title'       => __( 'Table of Contents', 'tocguide' ),
				'showtitle'   => '1',
				'titletag'    => 'p',
				'h1'          => '0',
				'h2'          => '1',
				'h3'          => '1',
				'h4'          => '0',
				'h5'          => '0',
				'h6'          => '0',
				'ordered'     => '0',
				'numbering'   => 'default',
				'markers'     => '1',
				'collapsible' => '0',
				'collapsed'   => '0',
				'close'       => '1',
				'focus'       => '0',
				'sticky'      => '0',
				'fixed'       => '0',
				'compact'     => '0',
				'columns'     => '1',
				'underline'   => '0',
				'highlight'   => '',
				'maxheight'   => '0',
				'min'         => '-1',
				'smooth'      => 'inherit',
				'style'       => 'default',
				'theme'       => 'inherit',
				// Reading Guide shortcode attributes.
				'preview'     => '0',   // hover-preview tooltip on TOC links.
				'sectiontime' => '0',   // reading time per section, without the full guide.
				'guide'       => '0',   // full Reading Guide mode.
				'previews'    => '0',   // inline section content previews.
				'density'     => '0',   // section density bars.
				'readtime'    => '0',   // per-section read-time estimates.
				'progress'    => '0',   // reading progress fade.
				'reactions'   => '0',   // emoji reactions per section.
				'citations'   => '0',   // one-click academic citations.
				'citation'    => 'apa', // citation format (apa|mla|chicago|harvard|plain).
				'export'      => '0',   // show copy/download/print toolbar.
			// Study tool shortcode attributes.
				'rprogress'   => '0',   // reading progress bar.
				'bookmark'    => '0',   // resume reading bookmark.
				'rnotes'      => '0',   // reader note pads per section.
			),
			$atts,
			'tocguide'
		);

		$post_id = get_the_ID();
		if ( ! $post_id ) {
			return '';
		}

		$style = sanitize_key( $atts['style'] );
		if ( ! in_array( $style, TOCguide_Headings::allowed_style_slugs(), true ) ) {
			$style = 'default';
		}

		$numbering = sanitize_key( $atts['numbering'] );
		if ( ! in_array( $numbering, TOCguide_Settings::NUMBERING, true ) ) {
			$numbering = 'default';
		}

		$smooth = sanitize_key( $atts['smooth'] );
		if ( ! in_array( $smooth, array( 'inherit', 'on', 'off' ), true ) ) {
			$smooth = 'inherit';
		}

		$title_tag = strtolower( sanitize_html_class( $atts['titletag'] ) );
		if ( ! in_array( $title_tag, array( 'p', 'h2', 'h3', 'h4' ), true ) ) {
			$title_tag = 'p';
		}

		$highlight = '' === $atts['highlight']
			? (bool) TOCguide_Settings::get_value( 'highlight_active' )
			: $this->is_truthy( $atts['highlight'] );

		$guide_mode    = $this->is_truthy( $atts['guide'] );
		$preview_hover = $this->is_truthy( $atts['preview'] );

		$allowed_citation = array( 'apa', 'mla', 'chicago', 'harvard', 'plain' );
		$citation_style   = sanitize_key( $atts['citation'] );
		if ( ! in_array( $citation_style, $allowed_citation, true ) ) {
			$citation_style = 'apa';
		}

		$theme = sanitize_key( $atts['theme'] );
		if ( ! in_array( $theme, array( 'inherit', 'exclude', 'include' ), true ) ) {
			$theme = 'inherit';
		}
		$exclude_theme = 'inherit';
		if ( 'exclude' === $theme ) {
			$exclude_theme = 'yes';
		} elseif ( 'include' === $theme ) {
			$exclude_theme = 'no';
		}

		$attributes = array(
			'title'               => sanitize_text_field( $atts['title'] ),
			'showTitle'           => $this->is_truthy( $atts['showtitle'] ),
			'titleTag'            => $title_tag,
			'showH1'              => $this->is_truthy( $atts['h1'] ),
			'showH2'              => $this->is_truthy( $atts['h2'] ),
			'showH3'              => $this->is_truthy( $atts['h3'] ),
			'showH4'              => $this->is_truthy( $atts['h4'] ),
			'showH5'              => $this->is_truthy( $atts['h5'] ),
			'showH6'              => $this->is_truthy( $atts['h6'] ),
			'ordered'             => $this->is_truthy( $atts['ordered'] ) || 'default' !== $numbering,
			'numbering'           => $numbering,
			'hideMarkers'         => ! $this->is_truthy( $atts['markers'] ),
			'collapsible'         => $this->is_truthy( $atts['collapsible'] ),
			'collapsedDefault'    => $this->is_truthy( $atts['collapsed'] ),
			'showClose'           => $this->is_truthy( $atts['close'] ),
			'focusMode'           => $this->is_truthy( $atts['focus'] ),
			'sticky'              => $this->is_truthy( $atts['sticky'] ),
			'fixedLeft'           => $this->is_truthy( $atts['fixed'] ),
			'compact'             => $this->is_truthy( $atts['compact'] ),
			'twoColumns'          => (int) $atts['columns'] >= 2,
			'underlineLinks'      => $this->is_truthy( $atts['underline'] ),
			'excludeThemeStyles'  => $exclude_theme,
			'stylePreset'         => $style,
			'className'           => 'is-style-' . $style,
			'highlightActive'     => $highlight,
			'scrollOffset'        => -1,
			'maxHeight'           => max( 0, (int) $atts['maxheight'] ),
			'minHeadings'         => (int) $atts['min'],
			'smoothScroll'        => $smooth,
			// Reading Guide attributes.
			'previewOnHover'      => $preview_hover,
			'sectionTime'         => $this->is_truthy( $atts['sectiontime'] ),
			'guideMode'           => $guide_mode,
			'showPreviews'        => $guide_mode && $this->is_truthy( $atts['previews'] ),
			'showDensity'         => $guide_mode && $this->is_truthy( $atts['density'] ),
			'showReadTime'        => $guide_mode && $this->is_truthy( $atts['readtime'] ),
			'trackProgress'       => $guide_mode && $this->is_truthy( $atts['progress'] ),
			'showReactions'       => $guide_mode && $this->is_truthy( $atts['reactions'] ),
			'showCitations'       => $guide_mode && $this->is_truthy( $atts['citations'] ),
			'citationStyle'       => $citation_style,
			'sectionNotes'        => array(),
			'sectionStatus'       => array(),
			'showExport'          => $this->is_truthy( $atts['export'] ),
			'showReadingProgress' => $this->is_truthy( $atts['rprogress'] ),
			'showBookmark'        => $this->is_truthy( $atts['bookmark'] ),
			'showReaderNotes'     => $this->is_truthy( $atts['rnotes'] ),
		);

		return TOCguide_Headings::render_nav( $attributes, $post_id, false );
	}

	/**
	 * Register the shortcode.
	 */
	public function register_shortcode() {
		add_shortcode( 'tocguide', array( $this, 'shortcode' ) );
	}

	/**
	 * Load the outline's CSS and script in the head, only on pages that show one.
	 *
	 * Outlines found later (widgets, templates) load their own when they print.
	 */
	public function enqueue_front_assets() {
		if ( $this->page_has_outline() ) {
			TOCguide_Headings::enqueue_assets();
			return;
		}

		// Before 6.9, WordPress loads every block's CSS on every page of a classic theme.
		if ( ! TOCguide_Headings::has_printed() && ! $this->widgets_have_outline() ) {
			wp_dequeue_style( TOCguide_Headings::STYLE_HANDLE );
		}
	}

	/**
	 * Whether the post being viewed will show an outline.
	 *
	 * @return bool
	 */
	private function page_has_outline() {
		$post = is_singular() ? get_post() : null;
		if ( ! $post || post_password_required( $post ) ) {
			return false;
		}
		if ( TOCguide_Headings::post_has_outline( $post ) ) {
			return true;
		}
		return $this->auto_inserts_into( $post )
			&& TOCguide_Headings::outline_items( TOCguide_Settings::block_attributes(), $post->ID );
	}

	/**
	 * Whether auto-insert applies to this post.
	 *
	 * It skips posts where the author already placed an outline, ours or the
	 * WordPress one, so there are never two.
	 *
	 * @param WP_Post $post Post object.
	 * @return bool
	 */
	private function auto_inserts_into( $post ) {
		$settings = TOCguide_Settings::get();
		return 'none' !== $settings['auto_insert']
			&& in_array( $post->post_type, (array) $settings['auto_insert_types'], true )
			&& ! has_block( 'tocguide/table-of-contents', $post )
			&& ! TOCguide_Headings::content_has_shortcode( $post->post_content )
			&& ! TOCguide_Core_Toc::in_post( $post );
	}

	/**
	 * Whether a widget holds the block or shortcode.
	 *
	 * Sidebars print after the head, so this keeps their CSS from arriving late.
	 *
	 * @return bool
	 */
	private function widgets_have_outline() {
		foreach ( array( 'widget_block', 'widget_text', 'widget_custom_html' ) as $option ) {
			if ( false !== strpos( (string) wp_json_encode( get_option( $option, array() ) ), 'tocguide' ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Auto-insert a TOC when no block, shortcode, or core outline is present.
	 *
	 * @param string $content Post content.
	 * @return string
	 */
	public function auto_insert( $content ) {
		if ( is_admin() || ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}

		$post = get_post();
		if ( ! $post || ! $this->auto_inserts_into( $post ) ) {
			return $content;
		}

		$toc = self::render_auto_block( (int) $post->ID );
		if ( '' === $toc ) {
			return $content;
		}

		if ( 'after_first_heading' === TOCguide_Settings::get_value( 'auto_insert' ) ) {
			// A callback, because "$1" in a heading would be read as a backreference.
			$updated = preg_replace_callback(
				'/<\/h[1-6]>/i',
				static function ( $closing_tag ) use ( $toc ) {
					return $closing_tag[0] . $toc;
				},
				$content,
				1
			);
			return is_string( $updated ) ? $updated : $content . $toc;
		}

		return $toc . $content;
	}

	/**
	 * Render the Gutenberg Table of Contents block using auto-generate settings.
	 *
	 * @param int $post_id Post ID (passed through block context).
	 * @return string
	 */
	public static function render_auto_block( $post_id ) {
		$attributes = TOCguide_Settings::block_attributes();
		if ( post_password_required( $post_id ) || ! TOCguide_Headings::outline_items( $attributes, $post_id ) ) {
			// Rendering the block would load its CSS and script even with nothing to show.
			return '';
		}
		$registry = WP_Block_Type_Registry::get_instance();

		if ( class_exists( 'WP_Block' ) && $registry->is_registered( 'tocguide/table-of-contents' ) ) {
			$block = new WP_Block(
				array(
					'blockName'    => 'tocguide/table-of-contents',
					'attrs'        => $attributes,
					'innerBlocks'  => array(),
					'innerHTML'    => '',
					'innerContent' => array(),
				),
				array(
					'postId'   => (int) $post_id,
					'postType' => get_post_type( $post_id ),
				)
			);
			$html  = $block->render( array( 'dynamic' => true ) );
			if ( is_string( $html ) && '' !== $html ) {
				return $html;
			}
		}

		return TOCguide_Headings::render_nav( $attributes, $post_id, false );
	}

	/**
	 * Settings + Docs links on the Plugins screen.
	 *
	 * @param array $links Existing action links.
	 * @return array
	 */
	public function action_links( $links ) {
		$settings = '<a href="' . esc_url( admin_url( 'options-general.php?page=tocguide' ) ) . '">' . esc_html__( 'Settings', 'tocguide' ) . '</a>';
		$docs     = '<a href="' . esc_url( admin_url( 'options-general.php?page=tocguide&tab=support' ) ) . '">' . esc_html__( 'Docs & Support', 'tocguide' ) . '</a>';
		array_unshift( $links, $settings, $docs );
		return $links;
	}

	/**
	 * Extra meta links.
	 *
	 * @param array  $links Already-formed links.
	 * @param string $file  Plugin basename.
	 * @return array
	 */
	public function row_meta( $links, $file ) {
		if ( TOCGUIDE_BASENAME !== $file ) {
			return $links;
		}
		$links[] = '<a href="https://matthummel-pa.github.io/tocguide/" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Documentation', 'tocguide' ) . '</a>';
		$links[] = '<a href="https://github.com/matthummel-pa/tocguide/issues" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Support', 'tocguide' ) . '</a>';
		return $links;
	}

	/**
	 * Truthy shortcode values.
	 *
	 * @param mixed $value Raw attribute.
	 * @return bool
	 */
	private function is_truthy( $value ) {
		return in_array( strtolower( (string) $value ), array( '1', 'true', 'yes', 'on' ), true );
	}

	/**
	 * Activation: store a one-time welcome flag. Do not delete data on deactivate.
	 */
	public static function activate() {
		if ( false === get_option( TOCguide_Settings::OPTION ) ) {
			add_option( TOCguide_Settings::OPTION, TOCguide_Settings::defaults(), '', true );
		}
		set_transient( 'tocguide_activation_redirect', 1, 30 );
	}

	/**
	 * Deactivation must not delete settings (Envato + WP.org).
	 */
	public static function deactivate() {
		delete_transient( 'tocguide_activation_redirect' );
	}
}
