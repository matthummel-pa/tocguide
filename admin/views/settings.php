<?php
/**
 * Settings and support page markup.
 *
 * @package TOCguide
 *
 * @var string $tab      Active tab.
 * @var array  $settings Current settings.
 * @var array  $types    Public post type objects.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tocguide_docs_url    = 'https://matthummel-pa.github.io/tocguide/';
$tocguide_github_url  = 'https://github.com/matthummel-pa/tocguide';
$tocguide_support_url = 'https://github.com/matthummel-pa/tocguide/issues';
?>
<div class="wrap tocguide-admin">
	<div class="tocguide-admin__hero">
		<div class="tocguide-admin__brand">
			<img src="<?php echo esc_url( TOCGUIDE_URL . 'assets/brand/tocguide-mark.svg' ); ?>" alt="" width="48" height="48">
			<div>
				<h1><?php esc_html_e( 'TOCguide', 'tocguide' ); ?></h1>
				<p><?php esc_html_e( 'Server-rendered table of contents for the WordPress block editor.', 'tocguide' ); ?></p>
			</div>
		</div>
		<p class="tocguide-admin__version"><?php echo esc_html( sprintf( /* translators: %s: plugin version */ __( 'Version %s', 'tocguide' ), TOCGUIDE_VERSION ) ); ?></p>
	</div>

	<nav class="nav-tab-wrapper tocguide-admin__tabs" aria-label="<?php esc_attr_e( 'TOCguide sections', 'tocguide' ); ?>">
		<a href="<?php echo esc_url( admin_url( 'options-general.php?page=tocguide' ) ); ?>" class="nav-tab <?php echo 'settings' === $tab ? 'nav-tab-active' : ''; ?>"<?php echo 'settings' === $tab ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Settings', 'tocguide' ); ?></a>
		<a href="<?php echo esc_url( admin_url( 'options-general.php?page=tocguide&tab=support' ) ); ?>" class="nav-tab <?php echo 'support' === $tab ? 'nav-tab-active' : ''; ?>"<?php echo 'support' === $tab ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Docs &amp; Support', 'tocguide' ); ?></a>
	</nav>

	<?php if ( 'support' === $tab ) : ?>
		<div class="tocguide-admin__grid">
			<section class="tocguide-card">
				<h2><?php esc_html_e( 'Get started', 'tocguide' ); ?></h2>
				<ol>
					<li><?php esc_html_e( 'Edit a post that has Heading blocks (H1-H6; H1 is off by default).', 'tocguide' ); ?></li>
					<li><?php esc_html_e( 'Click + and search for "Table of Contents".', 'tocguide' ); ?></li>
					<li><?php esc_html_e( 'Optional: pick a style, numbered list, collapse, or sticky in the block sidebar.', 'tocguide' ); ?></li>
					<li><?php esc_html_e( 'Preview the post and click a link - it should jump to that heading.', 'tocguide' ); ?></li>
				</ol>
				<p>
					<a class="button button-primary" href="<?php echo esc_url( $tocguide_docs_url . 'documentation.html' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Full documentation', 'tocguide' ); ?></a>
					<a class="button" href="<?php echo esc_url( $tocguide_github_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'GitHub repository', 'tocguide' ); ?></a>
				</p>
			</section>

			<section class="tocguide-card">
				<h2><?php esc_html_e( 'Need help?', 'tocguide' ); ?></h2>
				<p><?php esc_html_e( 'Support is provided through GitHub issues. Include your WordPress version, PHP version, theme, and steps to reproduce.', 'tocguide' ); ?></p>
				<p><a class="button" href="<?php echo esc_url( $tocguide_support_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Report a bug or request a feature', 'tocguide' ); ?></a></p>
				<ul class="tocguide-admin__links">
					<li><a href="<?php echo esc_url( $tocguide_docs_url . 'documentation.html' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Full documentation', 'tocguide' ); ?></a></li>
					<li><a href="<?php echo esc_url( $tocguide_docs_url . 'documentation.html#reading-guide' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Reading Guide docs', 'tocguide' ); ?></a></li>
					<li><a href="<?php echo esc_url( $tocguide_docs_url . 'documentation.html#compatibility' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Compatibility notes', 'tocguide' ); ?></a></li>
					<li><a href="<?php echo esc_url( $tocguide_github_url . '/blob/main/CHANGELOG.md' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Changelog', 'tocguide' ); ?></a></li>
					<li><a href="<?php echo esc_url( $tocguide_github_url . '/blob/main/SECURITY.md' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Security policy', 'tocguide' ); ?></a></li>
				</ul>
			</section>

			<section class="tocguide-card tocguide-card--wide tocguide-compat-card">
				<h2><?php esc_html_e( 'Compatibility', 'tocguide' ); ?></h2>
				<p class="description"><?php esc_html_e( 'TOCguide is built to work alongside your theme, SEO plugin, and page builder. Exclude theme styles (on by default) keeps list numbers and fonts independent of the theme. It makes no remote calls and loads no third-party assets.', 'tocguide' ); ?></p>
				<div class="tocguide-compat-grid">
					<div class="tocguide-compat-group">
						<strong><?php esc_html_e( 'WordPress &amp; PHP', 'tocguide' ); ?></strong>
						<ul>
							<li><?php esc_html_e( 'WordPress 6.6 through 7.2', 'tocguide' ); ?></li>
							<li><?php esc_html_e( 'PHP 7.4, 8.0, 8.1, 8.2, 8.3', 'tocguide' ); ?></li>
							<li><?php esc_html_e( 'Block editor + Classic Editor (shortcode)', 'tocguide' ); ?></li>
						</ul>
					</div>
					<div class="tocguide-compat-group">
						<strong><?php esc_html_e( 'SEO plugins', 'tocguide' ); ?></strong>
						<ul>
							<li><?php esc_html_e( 'Yoast SEO - no schema conflicts', 'tocguide' ); ?></li>
							<li><?php esc_html_e( 'Rank Math - schema opt-in only', 'tocguide' ); ?></li>
							<li><?php esc_html_e( 'All in One SEO, SEOPress', 'tocguide' ); ?></li>
						</ul>
					</div>
					<div class="tocguide-compat-group">
						<strong><?php esc_html_e( 'Themes', 'tocguide' ); ?></strong>
						<ul>
							<li><?php esc_html_e( 'Twenty Twenty-Four / Twenty Twenty-Five', 'tocguide' ); ?></li>
							<li><?php esc_html_e( 'Astra, Kadence, GeneratePress, Blocksy', 'tocguide' ); ?></li>
							<li><?php esc_html_e( 'Any theme - keep its styles or exclude them', 'tocguide' ); ?></li>
						</ul>
					</div>
					<div class="tocguide-compat-group">
						<strong><?php esc_html_e( 'Page builders', 'tocguide' ); ?></strong>
						<ul>
							<li><?php esc_html_e( 'Elementor - heading JSON parsed automatically', 'tocguide' ); ?></li>
							<li><?php esc_html_e( 'Bricks, Divi, Beaver, WPBakery, Oxygen', 'tocguide' ); ?></li>
							<li><?php esc_html_e( 'Any builder - HTML scan fallback', 'tocguide' ); ?></li>
						</ul>
					</div>
				</div>
				<p><a href="<?php echo esc_url( $tocguide_docs_url . 'documentation.html#compatibility' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Full compatibility notes', 'tocguide' ); ?> &rarr;</a></p>
			</section>

			<section class="tocguide-card tocguide-card--wide">
				<h2><?php esc_html_e( 'Reading Guide', 'tocguide' ); ?> <span class="tocguide-badge-new">v1.1</span></h2>
				<p class="description"><?php esc_html_e( 'Enable in the block sidebar. Adds hover section previews, read-time estimates, content density bars, reading progress, emoji reactions, author notes, and one-click academic citations. Everything is extracted server-side - zero external APIs.', 'tocguide' ); ?></p>
				<p><a href="<?php echo esc_url( $tocguide_docs_url . 'documentation.html#reading-guide' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Reading Guide documentation', 'tocguide' ); ?> &rarr;</a></p>
			</section>

			<section class="tocguide-card tocguide-card--wide">
				<h2><?php esc_html_e( 'Shortcode', 'tocguide' ); ?></h2>
				<p><?php esc_html_e( 'Use this in classic content, page-builder text widgets, or a theme template (via do_shortcode):', 'tocguide' ); ?> <code>[tocguide]</code></p>
				<table class="widefat striped tocguide-shortcodes">
					<tbody>
						<tr>
							<th scope="row"><?php esc_html_e( 'Layout &amp; behavior:', 'tocguide' ); ?></th>
							<td>
								<code>title</code>
								<code>showtitle</code>
								<code>titletag</code>
								<code>h1&ndash;h6</code>
								<code>ordered</code>
								<code>numbering</code>
								<code>markers</code>
								<code>collapsible</code>
								<code>collapsed</code>
								<code>close="0"</code>
								<code>focus="1"</code>
								<code>sticky</code>
								<code>fixed="1"</code>
								<code>compact</code>
								<code>columns</code>
								<code>underline</code>
								<code>highlight</code>
								<code>maxheight</code>
								<code>min</code>
								<code>smooth</code>
								<code>style</code>
								<code>theme="exclude|include"</code>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Reading Guide:', 'tocguide' ); ?></th>
							<td>
								<code>preview="1"</code> <?php esc_html_e( '(hover tooltip)', 'tocguide' ); ?>
								<code>guide="1"</code> <?php esc_html_e( '(full guide mode)', 'tocguide' ); ?>
								<code>previews="1"</code>
								<code>density="1"</code>
								<code>readtime="1"</code>
								<code>sectiontime="1"</code>
								<code>progress="1"</code>
								<code>reactions="1"</code>
								<code>citations="1"</code>
								<code>citation="apa|mla|chicago|harvard|plain"</code>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Study tools:', 'tocguide' ); ?></th>
							<td>
								<code>rprogress="1"</code> <?php esc_html_e( '(reading progress bar)', 'tocguide' ); ?>
								<code>bookmark="1"</code> <?php esc_html_e( '(resume reading)', 'tocguide' ); ?>
								<code>rnotes="1"</code> <?php esc_html_e( '(reader note pads per section)', 'tocguide' ); ?>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Export &amp; print:', 'tocguide' ); ?></th>
							<td>
								<code>export="1"</code> <?php esc_html_e( '(adds Copy / .md / .doc / Print buttons)', 'tocguide' ); ?>
							</td>
						</tr>
					</tbody>
				</table>
				<p><code>[tocguide title="On this page" style="boxed" preview="1" export="1"]</code></p>
				<p><code>[tocguide guide="1" previews="1" readtime="1" reactions="1" citations="1" export="1"]</code></p>
				<p><code>[tocguide rprogress="1" bookmark="1" rnotes="1"]</code></p>
			</section>

			<section class="tocguide-card tocguide-card--wide">
				<h2><?php esc_html_e( 'Skip a heading', 'tocguide' ); ?></h2>
				<p><?php esc_html_e( 'Add the CSS class no-toc or tocguide-skip to a Heading block (Advanced > Additional CSS class(es)) to keep it out of the outline.', 'tocguide' ); ?></p>
			</section>
		</div>
	<?php else : ?>
		<?php
		$tocguide_opt = TOCguide_Settings::OPTION;
		?>
		<?php
		$tocguide_sections = array(
			'reading'       => __( 'Reading', 'tocguide' ),
			'auto'          => __( 'Auto-insert', 'tocguide' ),
			'design'        => __( 'Style editor', 'tocguide' ),
			'guide'         => __( 'Reading Guide', 'tocguide' ),
			'study'         => __( 'Study tools', 'tocguide' ),
			'seo'           => __( 'SEO & data', 'tocguide' ),
			'accessibility' => __( 'Accessibility', 'tocguide' ),
		);
		$tocguide_section  = isset( $_GET['section'] ) ? sanitize_key( wp_unslash( $_GET['section'] ) ) : 'reading'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! isset( $tocguide_sections[ $tocguide_section ] ) ) {
			$tocguide_section = 'reading';
		}
		$tocguide_preview_style = '';
		foreach ( TOCguide_Settings::design_css_vars() as $tocguide_prop => $tocguide_val ) {
			$tocguide_preview_style .= $tocguide_prop . ':' . $tocguide_val . ';';
		}
		$tocguide_preview_classes = array(
			'tocguide',
			'wp-block-tocguide-table-of-contents',
			'tocguide--' . $settings['auto_style'],
			'is-style-' . $settings['auto_style'],
		);
		if ( ! empty( $settings['exclude_theme_styles'] ) ) {
			$tocguide_preview_classes[] = 'is-theme-isolated';
		}
		if ( ! empty( $settings['auto_compact'] ) ) {
			$tocguide_preview_classes[] = 'is-compact';
		}
		if ( ! empty( $settings['auto_hide_markers'] ) ) {
			$tocguide_preview_classes[] = 'is-no-markers';
		}
		if ( TOCguide_Settings::has_design_colors() ) {
			$tocguide_preview_classes[] = 'has-design-colors';
		}
		$tocguide_preview_classes = array_merge( $tocguide_preview_classes, TOCguide_Settings::appearance_classes() );
		$tocguide_focus_preview = isset( $settings['focus_style'] ) ? $settings['focus_style'] : 'default';
		$tocguide_focus_attr    = '';
		if ( in_array( $tocguide_focus_preview, array( 'bold', 'high-contrast' ), true ) ) {
			$tocguide_focus_attr = ' data-tocguide-focus="' . esc_attr( $tocguide_focus_preview ) . '"';
		}
		?>
		<form action="options.php" method="post" class="tocguide-admin__form">
			<?php settings_fields( 'tocguide_settings_group' ); ?>

			<div class="tocguide-admin__sections" role="tablist" aria-label="<?php esc_attr_e( 'Settings sections', 'tocguide' ); ?>">
				<?php foreach ( $tocguide_sections as $tocguide_section_id => $tocguide_section_label ) : ?>
					<a
						class="tocguide-admin__section<?php echo $tocguide_section_id === $tocguide_section ? ' is-active' : ''; ?>"
						role="tab"
						id="tocguide-tab-<?php echo esc_attr( $tocguide_section_id ); ?>"
						href="<?php echo esc_url( admin_url( 'options-general.php?page=tocguide&section=' . $tocguide_section_id ) ); ?>"
						aria-controls="tocguide-section-<?php echo esc_attr( $tocguide_section_id ); ?>"
						aria-selected="<?php echo $tocguide_section_id === $tocguide_section ? 'true' : 'false'; ?>"
					><?php echo esc_html( $tocguide_section_label ); ?></a>
				<?php endforeach; ?>
			</div>

			<div class="tocguide-admin__layout">
			<div class="tocguide-admin__main">

			<section class="tocguide-card" id="tocguide-section-reading" role="tabpanel" aria-labelledby="tocguide-tab-reading"<?php echo 'reading' === $tocguide_section ? '' : ' hidden'; ?>>
				<h2><?php esc_html_e( 'Reading experience', 'tocguide' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Smooth scroll', 'tocguide' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[smooth_scroll]" value="1" <?php checked( $settings['smooth_scroll'], 1 ); ?>>
								<?php esc_html_e( 'Animate jumps to headings (respects reduced-motion preferences).', 'tocguide' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="tocguide-scroll-offset"><?php esc_html_e( 'Scroll offset (px)', 'tocguide' ); ?></label></th>
						<td>
							<input name="<?php echo esc_attr( $tocguide_opt ); ?>[scroll_offset]" id="tocguide-scroll-offset" type="number" min="0" max="400" class="small-text" value="<?php echo esc_attr( (string) $settings['scroll_offset'] ); ?>">
							<p class="description"><?php esc_html_e( 'Space to leave under a sticky admin bar or site header so headings are not covered.', 'tocguide' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Highlight active heading', 'tocguide' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[highlight_active]" value="1" <?php checked( $settings['highlight_active'], 1 ); ?>>
								<?php esc_html_e( 'Mark the section currently in view in the table of contents.', 'tocguide' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="tocguide-min-headings"><?php esc_html_e( 'Minimum headings', 'tocguide' ); ?></label></th>
						<td>
							<input name="<?php echo esc_attr( $tocguide_opt ); ?>[min_headings]" id="tocguide-min-headings" type="number" min="1" max="10" class="small-text" value="<?php echo esc_attr( (string) $settings['min_headings'] ); ?>">
							<p class="description"><?php esc_html_e( 'Hide the TOC when a post has fewer matching headings than this.', 'tocguide' ); ?></p>
						</td>
					</tr>
				</table>
			</section>

			<section class="tocguide-card" id="tocguide-section-auto" role="tabpanel" aria-labelledby="tocguide-tab-auto"<?php echo 'auto' === $tocguide_section ? '' : ' hidden'; ?>>
				<h2><?php esc_html_e( 'Auto-generate the block', 'tocguide' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Prints the Table of Contents Gutenberg block on the front end. Posts that already have the block (or the [tocguide] shortcode) are left alone. You can still insert the block by hand in the editor.', 'tocguide' ); ?></p>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Position', 'tocguide' ); ?></th>
						<td>
							<fieldset>
								<legend class="screen-reader-text"><?php esc_html_e( 'Position', 'tocguide' ); ?></legend>
								<label><input type="radio" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_insert]" value="none" <?php checked( $settings['auto_insert'], 'none' ); ?>> <?php esc_html_e( 'Off - only show when the block or shortcode is added', 'tocguide' ); ?></label><br>
								<label><input type="radio" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_insert]" value="before" <?php checked( $settings['auto_insert'], 'before' ); ?>> <?php esc_html_e( 'Top of content', 'tocguide' ); ?></label><br>
								<label><input type="radio" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_insert]" value="after_first_heading" <?php checked( $settings['auto_insert'], 'after_first_heading' ); ?>> <?php esc_html_e( 'After the first heading', 'tocguide' ); ?></label><br>
								<label><input type="radio" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_insert]" value="fixed-left" <?php checked( $settings['auto_insert'], 'fixed-left' ); ?>> <?php esc_html_e( 'Fixed left', 'tocguide' ); ?></label>
							</fieldset>
							<p class="description"><?php esc_html_e( 'Fixed left keeps the outline on the left of the main content on wide screens when reading a single post or page. The rest of the page stays put. On small screens, and on archive pages, it stays with the content.', 'tocguide' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Post types', 'tocguide' ); ?></th>
						<td>
							<fieldset class="tocguide-admin__checks">
								<legend class="screen-reader-text"><?php esc_html_e( 'Post types', 'tocguide' ); ?></legend>
								<?php foreach ( $types as $tocguide_post_type_obj ) : ?>
									<label>
										<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_insert_types][]" value="<?php echo esc_attr( $tocguide_post_type_obj->name ); ?>" <?php checked( in_array( $tocguide_post_type_obj->name, $settings['auto_insert_types'], true ) ); ?>>
										<?php echo esc_html( $tocguide_post_type_obj->labels->singular_name ); ?>
									</label>
								<?php endforeach; ?>
							</fieldset>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="tocguide-auto-title"><?php esc_html_e( 'Title', 'tocguide' ); ?></label></th>
						<td>
							<input name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_title]" id="tocguide-auto-title" type="text" class="regular-text" value="<?php echo esc_attr( $settings['auto_title'] ); ?>">
							<p>
								<label>
									<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_show_title]" value="1" <?php checked( $settings['auto_show_title'], 1 ); ?>>
									<?php esc_html_e( 'Show the title above the list', 'tocguide' ); ?>
								</label>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="tocguide-auto-title-tag"><?php esc_html_e( 'Title element', 'tocguide' ); ?></label></th>
						<td>
							<select name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_title_tag]" id="tocguide-auto-title-tag">
								<option value="p" <?php selected( $settings['auto_title_tag'], 'p' ); ?>><?php esc_html_e( 'Paragraph', 'tocguide' ); ?></option>
								<option value="h2" <?php selected( $settings['auto_title_tag'], 'h2' ); ?>>H2</option>
								<option value="h3" <?php selected( $settings['auto_title_tag'], 'h3' ); ?>>H3</option>
								<option value="h4" <?php selected( $settings['auto_title_tag'], 'h4' ); ?>>H4</option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Heading levels', 'tocguide' ); ?></th>
						<td>
							<fieldset class="tocguide-admin__checks">
								<legend class="screen-reader-text"><?php esc_html_e( 'Heading levels', 'tocguide' ); ?></legend>
								<?php
								$tocguide_level_keys = array(
									'auto_show_h1' => 'H1',
									'auto_show_h2' => 'H2',
									'auto_show_h3' => 'H3',
									'auto_show_h4' => 'H4',
									'auto_show_h5' => 'H5',
									'auto_show_h6' => 'H6',
								);
								foreach ( $tocguide_level_keys as $tocguide_key => $tocguide_label ) :
									?>
									<label>
										<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[<?php echo esc_attr( $tocguide_key ); ?>]" value="1" <?php checked( $settings[ $tocguide_key ], 1 ); ?>>
										<?php echo esc_html( $tocguide_label ); ?>
									</label>
								<?php endforeach; ?>
							</fieldset>
							<p class="description"><?php esc_html_e( 'H1 is usually the post title. Leave it off unless headings inside the content use H1.', 'tocguide' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'List', 'tocguide' ); ?></th>
						<td>
							<fieldset>
								<legend class="screen-reader-text"><?php esc_html_e( 'List', 'tocguide' ); ?></legend>
								<label>
									<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_ordered]" value="1" <?php checked( $settings['auto_ordered'], 1 ); ?>>
									<?php esc_html_e( 'Numbered list', 'tocguide' ); ?>
								</label><br>
								<label for="tocguide-auto-numbering"><?php esc_html_e( 'Numbering', 'tocguide' ); ?></label>
								<select name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_numbering]" id="tocguide-auto-numbering">
									<option value="default" <?php selected( $settings['auto_numbering'], 'default' ); ?>><?php esc_html_e( 'Sequential (1, 2, 3)', 'tocguide' ); ?></option>
									<option value="nested" <?php selected( $settings['auto_numbering'], 'nested' ); ?>><?php esc_html_e( 'Nested (1, 1.1, 1.1.1)', 'tocguide' ); ?></option>
									<option value="upper-alpha" <?php selected( $settings['auto_numbering'], 'upper-alpha' ); ?>><?php esc_html_e( 'Letters (A, B, C)', 'tocguide' ); ?></option>
									<option value="lower-alpha" <?php selected( $settings['auto_numbering'], 'lower-alpha' ); ?>><?php esc_html_e( 'Small letters (a, b, c)', 'tocguide' ); ?></option>
									<option value="upper-roman" <?php selected( $settings['auto_numbering'], 'upper-roman' ); ?>><?php esc_html_e( 'Roman numerals (I, II, III)', 'tocguide' ); ?></option>
									<option value="lower-roman" <?php selected( $settings['auto_numbering'], 'lower-roman' ); ?>><?php esc_html_e( 'Small Roman numerals (i, ii, iii)', 'tocguide' ); ?></option>
								</select>
								<p class="description"><?php esc_html_e( 'Nested numbering applies when the list is numbered.', 'tocguide' ); ?></p>
								<label>
									<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_hide_markers]" value="1" <?php checked( $settings['auto_hide_markers'], 1 ); ?>>
									<?php esc_html_e( 'Hide bullets and browser numbers', 'tocguide' ); ?>
								</label>
							</fieldset>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Style', 'tocguide' ); ?></th>
						<td>
							<p class="description"><?php esc_html_e( 'Default, Minimal, Boxed, Underline, and Card are on the Style editor tab. Compact, below, tightens padding and type on any of them.', 'tocguide' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Layout', 'tocguide' ); ?></th>
						<td>
							<fieldset>
								<legend class="screen-reader-text"><?php esc_html_e( 'Layout', 'tocguide' ); ?></legend>
								<label>
									<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_compact]" value="1" <?php checked( $settings['auto_compact'], 1 ); ?>>
									<?php esc_html_e( 'Compact spacing', 'tocguide' ); ?>
								</label><br>
								<label>
									<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_two_columns]" value="1" <?php checked( $settings['auto_two_columns'], 1 ); ?>>
									<?php esc_html_e( 'Two columns (stacks on small screens)', 'tocguide' ); ?>
								</label><br>
								<label>
									<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_section_time]" value="1" <?php checked( $settings['auto_section_time'], 1 ); ?>>
									<?php esc_html_e( 'Reading time beside each section', 'tocguide' ); ?>
								</label><br>
								<label>
									<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_underline]" value="1" <?php checked( $settings['auto_underline'], 1 ); ?>>
									<?php esc_html_e( 'Always underline links', 'tocguide' ); ?>
								</label><br>
								<label for="tocguide-auto-max-height"><?php esc_html_e( 'Max height (px)', 'tocguide' ); ?></label>
								<input name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_max_height]" id="tocguide-auto-max-height" type="number" min="0" max="800" step="40" class="small-text" value="<?php echo esc_attr( (string) $settings['auto_max_height'] ); ?>">
								<p class="description"><?php esc_html_e( '0 is unlimited. A max height makes long outlines scroll.', 'tocguide' ); ?></p>
							</fieldset>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Behavior', 'tocguide' ); ?></th>
						<td>
							<fieldset>
								<legend class="screen-reader-text"><?php esc_html_e( 'Behavior', 'tocguide' ); ?></legend>
								<label>
									<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_sticky]" value="1" <?php checked( $settings['auto_sticky'], 1 ); ?>>
									<?php esc_html_e( 'Sticky while scrolling', 'tocguide' ); ?>
								</label><br>
								<label>
									<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_collapsible]" value="1" <?php checked( $settings['auto_collapsible'], 1 ); ?>>
									<?php esc_html_e( 'Collapsible', 'tocguide' ); ?>
								</label><br>
								<label>
									<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_collapsed]" value="1" <?php checked( $settings['auto_collapsed'], 1 ); ?>>
									<?php esc_html_e( 'Start collapsed. The left-edge outline stays open so the headings stay on screen.', 'tocguide' ); ?>
								</label><br>
								<label>
									<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_show_close]" value="1" <?php checked( $settings['auto_show_close'], 1 ); ?>>
									<?php esc_html_e( 'Close button (hides the outline; Show outline brings it back)', 'tocguide' ); ?>
								</label><br>
								<label>
									<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_focus_mode]" value="1" <?php checked( $settings['auto_focus_mode'], 1 ); ?>>
									<?php esc_html_e( 'Focused reading. Focus clears the page so only the post copy remains, on a plain sheet.', 'tocguide' ); ?>
								</label>
							</fieldset>
						</td>
					</tr>
				</table>
			</section>

			<section class="tocguide-card" id="tocguide-section-seo" role="tabpanel" aria-labelledby="tocguide-tab-seo"<?php echo 'seo' === $tocguide_section ? '' : ' hidden'; ?>>
				<h2><?php esc_html_e( 'SEO &amp; data', 'tocguide' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Schema markup', 'tocguide' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( TOCguide_Settings::OPTION ); ?>[schema_markup]" value="1" <?php checked( $settings['schema_markup'], 1 ); ?>>
								<?php esc_html_e( 'Output ItemList JSON-LD for the outline. Leave off if your SEO plugin already outputs a TOC schema.', 'tocguide' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Uninstall', 'tocguide' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( TOCguide_Settings::OPTION ); ?>[delete_data]" value="1" <?php checked( $settings['delete_data'], 1 ); ?>>
								<?php esc_html_e( 'Delete TOCguide settings when the plugin is deleted. Deactivating never deletes data.', 'tocguide' ); ?>
							</label>
						</td>
					</tr>
				</table>
			</section>

			<?php require TOCGUIDE_DIR . 'admin/views/style-editor.php'; ?>

			<!-- ── Reading Guide & Study Tools global defaults ────────────────── -->
			<section class="tocguide-card" id="tocguide-section-guide" role="tabpanel" aria-labelledby="tocguide-tab-guide"<?php echo 'guide' === $tocguide_section ? '' : ' hidden'; ?>>
				<h2>
					<?php esc_html_e( 'Reading Guide &amp; Study Tools', 'tocguide' ); ?>
					<span class="tocguide-section-badge tocguide-section-badge--guide">v1.1</span>
				</h2>
				<p class="description">
					<?php esc_html_e( 'Global defaults for auto-inserted blocks and shortcodes. Manual blocks keep their own per-block settings from the editor sidebar.', 'tocguide' ); ?>
				</p>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Hover section preview', 'tocguide' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_preview_hover]" value="1" <?php checked( $settings['auto_preview_hover'], 1 ); ?>>
								<?php esc_html_e( 'Show the opening sentence of each section in a tooltip when hovering a TOC link.', 'tocguide' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Reading Guide mode', 'tocguide' ); ?></th>
						<td>
							<label>
								<input id="tocguide-auto-guide-mode" type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_guide_mode]" value="1" <?php checked( $settings['auto_guide_mode'], 1 ); ?>>
								<?php esc_html_e( 'Enable the full Reading Guide (inline previews, density bars, read time, progress fade).', 'tocguide' ); ?>
							</label>
							<div id="tocguide-guide-subopts">
								<table class="form-table" role="presentation">
									<tr>
										<th scope="row"><?php esc_html_e( 'Section content previews', 'tocguide' ); ?></th>
										<td>
											<label>
												<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_show_previews]" value="1" <?php checked( $settings['auto_show_previews'], 1 ); ?>>
												<?php esc_html_e( 'Show the first ~20 words of each section under its TOC link.', 'tocguide' ); ?>
											</label>
										</td>
									</tr>
									<tr>
										<th scope="row"><?php esc_html_e( 'Content density bars', 'tocguide' ); ?></th>
										<td>
											<label>
												<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_show_density]" value="1" <?php checked( $settings['auto_show_density'], 1 ); ?>>
												<?php esc_html_e( 'Show a proportional bar indicating each section\'s word count.', 'tocguide' ); ?>
											</label>
										</td>
									</tr>
									<tr>
										<th scope="row"><?php esc_html_e( 'Per-section read time', 'tocguide' ); ?></th>
										<td>
											<label>
												<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_show_read_time]" value="1" <?php checked( $settings['auto_show_read_time'], 1 ); ?>>
												<?php esc_html_e( 'Show an estimated read time next to each TOC link.', 'tocguide' ); ?>
											</label>
										</td>
									</tr>
									<tr>
										<th scope="row"><?php esc_html_e( 'Reading progress fade', 'tocguide' ); ?></th>
										<td>
											<label>
												<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_track_progress]" value="1" <?php checked( $settings['auto_track_progress'], 1 ); ?>>
												<?php esc_html_e( 'Fade out TOC items as the reader scrolls past each section.', 'tocguide' ); ?>
											</label>
										</td>
									</tr>
									<tr>
										<th scope="row"><?php esc_html_e( 'Emoji reactions', 'tocguide' ); ?></th>
										<td>
											<label>
												<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_show_reactions]" value="1" <?php checked( $settings['auto_show_reactions'], 1 ); ?>>
												<?php esc_html_e( 'Let readers react per section (💡 ⭐ 🤔 ✅) — stored in browser localStorage, never on your server.', 'tocguide' ); ?>
											</label>
										</td>
									</tr>
									<tr>
										<th scope="row"><?php esc_html_e( 'Academic citations', 'tocguide' ); ?></th>
										<td>
											<label>
												<input id="tocguide-auto-show-citations" type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_show_citations]" value="1" <?php checked( $settings['auto_show_citations'], 1 ); ?>>
												<?php esc_html_e( 'Show a § button that copies a formatted citation for each section — built from post meta, no external API.', 'tocguide' ); ?>
											</label>
											<div id="tocguide-citation-style-row" style="margin-top:6px;">
												<label for="tocguide-auto-citation-style"><?php esc_html_e( 'Citation format:', 'tocguide' ); ?></label>
												<select id="tocguide-auto-citation-style" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_citation_style]">
													<?php
													$tocguide_cite_formats = array(
														'apa'     => 'APA',
														'mla'     => 'MLA',
														'chicago' => 'Chicago',
														'harvard' => 'Harvard',
														'plain'   => __( 'Plain link', 'tocguide' ),
													);
													foreach ( $tocguide_cite_formats as $tocguide_cf_key => $tocguide_cf_label ) :
														?>
														<option value="<?php echo esc_attr( $tocguide_cf_key ); ?>" <?php selected( $settings['auto_citation_style'], $tocguide_cf_key ); ?>><?php echo esc_html( $tocguide_cf_label ); ?></option>
													<?php endforeach; ?>
												</select>
											</div>
										</td>
									</tr>
								</table>
							</div>
						</td>
					</tr>
				</table>
			</section>

			<!-- ── Study Tools & Export global defaults ───────────────────────── -->
			<section class="tocguide-card" id="tocguide-section-study" role="tabpanel" aria-labelledby="tocguide-tab-study"<?php echo 'study' === $tocguide_section ? '' : ' hidden'; ?>>
				<h2>
					<?php esc_html_e( 'Study Tools &amp; Export', 'tocguide' ); ?>
					<span class="tocguide-section-badge tocguide-section-badge--study">v1.2</span>
				</h2>
				<p class="description">
					<?php esc_html_e( 'All features are off by default and store data only in the reader\'s browser — nothing is sent to your server.', 'tocguide' ); ?>
				</p>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Reading progress bar', 'tocguide' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_reading_progress]" value="1" <?php checked( $settings['auto_reading_progress'], 1 ); ?>>
								<?php esc_html_e( 'Show a thin progress bar (0–100 % of headings read) above the TOC list.', 'tocguide' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Resume reading bookmark', 'tocguide' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_bookmark]" value="1" <?php checked( $settings['auto_bookmark'], 1 ); ?>>
								<?php esc_html_e( 'Bookmark the reader\'s last-read heading in localStorage and show a ↩ Resume button on return visits.', 'tocguide' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Reader note pads', 'tocguide' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_reader_notes]" value="1" <?php checked( $settings['auto_reader_notes'], 1 ); ?>>
								<?php esc_html_e( 'Add a note button to the right of each heading so readers can jot private notes (localStorage only — no account needed).', 'tocguide' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Export &amp; print toolbar', 'tocguide' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( $tocguide_opt ); ?>[auto_export]" value="1" <?php checked( $settings['auto_export'], 1 ); ?>>
								<?php esc_html_e( 'Add Copy / Download .md / Download .doc / Print buttons under the TOC.', 'tocguide' ); ?>
							</label>
						</td>
					</tr>
				</table>
			</section>

			<!-- ── Accessibility ─────────────────────────────────────────────── -->
			<section class="tocguide-card" id="tocguide-section-accessibility" role="tabpanel" aria-labelledby="tocguide-tab-accessibility"<?php echo 'accessibility' === $tocguide_section ? '' : ' hidden'; ?>>
				<h2><?php esc_html_e( 'Accessibility', 'tocguide' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="tocguide-focus-style"><?php esc_html_e( 'Focus ring style', 'tocguide' ); ?></label></th>
						<td>
							<select id="tocguide-focus-style" name="<?php echo esc_attr( $tocguide_opt ); ?>[focus_style]">
								<option value="default" <?php selected( $settings['focus_style'], 'default' ); ?>><?php esc_html_e( 'Default — 2 px outline', 'tocguide' ); ?></option>
								<option value="bold" <?php selected( $settings['focus_style'], 'bold' ); ?>><?php esc_html_e( 'Bold — 3 px outline', 'tocguide' ); ?></option>
								<option value="high-contrast" <?php selected( $settings['focus_style'], 'high-contrast' ); ?>><?php esc_html_e( 'High contrast — black outline on yellow background', 'tocguide' ); ?></option>
							</select>
							<p class="description"><?php esc_html_e( 'Tab to a sample link in the preview to see this ring. It applies on the published outline and does not affect the block editor.', 'tocguide' ); ?></p>
						</td>
					</tr>
				</table>
			</section>

			</div>

			<aside class="tocguide-preview" aria-labelledby="tocguide-preview-label">
				<p class="tocguide-preview__label" id="tocguide-preview-label"><?php esc_html_e( 'Outline preview', 'tocguide' ); ?></p>
				<p class="description"><?php esc_html_e( 'Updates as you change style, colours, and type. Save to publish this look.', 'tocguide' ); ?></p>
				<p class="tocguide-preview__status screen-reader-text" id="tocguide-preview-status" aria-live="polite"></p>
				<p class="screen-reader-text"><?php esc_html_e( 'Sample outline. These links show the current design and stay on this page.', 'tocguide' ); ?></p>
				<nav
					id="tocguide-preview-nav"
					class="<?php echo esc_attr( implode( ' ', $tocguide_preview_classes ) ); ?>"
					style="<?php echo esc_attr( $tocguide_preview_style ); ?>"
					aria-labelledby="tocguide-preview-label"
					<?php echo $tocguide_focus_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped when built. ?>
				>
					<div class="tocguide__header">
						<p class="tocguide__title"><?php esc_html_e( 'Table of Contents', 'tocguide' ); ?></p>
						<div class="tocguide__header-actions">
							<span class="tocguide__focus"><span><?php esc_html_e( 'Focus', 'tocguide' ); ?></span></span>
						</div>
					</div>
					<div class="tocguide__list" role="list">
						<div class="tocguide__item" role="listitem">
							<div class="tocguide__item-row">
								<span class="tocguide__marker">1</span>
								<a class="tocguide__link" href="#tocguide-preview-nav"><?php esc_html_e( 'Getting started', 'tocguide' ); ?></a>
							</div>
						</div>
						<div class="tocguide__item" role="listitem">
							<div class="tocguide__item-row">
								<span class="tocguide__marker">2</span>
								<a class="tocguide__link" href="#tocguide-preview-nav"><?php esc_html_e( 'How the styles differ', 'tocguide' ); ?></a>
							</div>
						</div>
						<div class="tocguide__item" role="listitem">
							<div class="tocguide__item-row">
								<span class="tocguide__marker">3</span>
								<a class="tocguide__link" href="#tocguide-preview-nav"><?php esc_html_e( 'Colours, type, and spacing', 'tocguide' ); ?></a>
							</div>
						</div>
					</div>
				</nav>
			</aside>
			</div>

			<div class="tocguide-admin__save">
				<?php submit_button( __( 'Save settings', 'tocguide' ) ); ?>
			</div>
		</form>
		<form id="tocguide-editor-send" class="hidden" method="post" target="tocguide-editor-frame"></form>
	<?php endif; ?>
</div>
