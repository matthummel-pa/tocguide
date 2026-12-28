<?php
/**
 * Live preview for the style editor.
 *
 * @package TOCguide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shows a page with settings that have not been saved yet.
 *
 * The style editor posts its form into an iframe. The settings apply to that one
 * request and are never stored. Only an administrator with a valid nonce can use it.
 */
class TOCguide_Preview {

	const FIELD = 'tocguide_preview';

	/**
	 * Hook the preview of one of the site's own posts.
	 *
	 * Loaded on the front end only when the preview field was posted.
	 */
	public static function boot() {
		// Before the block registers, so everything on the page sees these settings.
		add_action( 'init', array( __CLASS__, 'start' ), 1 );
	}

	/**
	 * Check the request, then use the posted settings on this page.
	 */
	public static function start() {
		self::authorize();
		self::use_posted_settings( true );
		nocache_headers();
		add_filter( 'show_admin_bar', '__return_false' );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ) );
	}

	/**
	 * Stop unless an administrator sent this from the settings screen.
	 */
	private static function authorize() {
		$nonce = isset( $_POST[ self::FIELD ] ) && is_string( $_POST[ self::FIELD ] ) ? sanitize_key( wp_unslash( $_POST[ self::FIELD ] ) ) : '';
		if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( $nonce, self::FIELD ) ) {
			wp_die(
				esc_html__( 'This preview has expired. Reload the settings page.', 'tocguide' ),
				'',
				array( 'response' => 403 )
			);
		}
	}

	/**
	 * Replace the saved settings for the rest of this request.
	 *
	 * @param bool $show_outline Print an outline even if auto-insert is off.
	 */
	private static function use_posted_settings( $show_outline ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- authorize() checks the nonce, TOCguide_Settings::sanitize() cleans every value.
		$posted   = isset( $_POST[ TOCguide_Settings::OPTION ] ) ? wp_unslash( $_POST[ TOCguide_Settings::OPTION ] ) : array();
		$settings = TOCguide_Settings::sanitize( $posted );

		if ( $show_outline ) {
			if ( 'none' === $settings['auto_insert'] ) {
				$settings['auto_insert'] = 'before';
			}
			$settings['auto_insert_types'] = array_values( get_post_types( array( 'public' => true ) ) );
		}

		add_filter(
			'pre_option_' . TOCguide_Settings::OPTION,
			static function () use ( $settings ) {
				return $settings;
			}
		);
	}

	/**
	 * Mark the previewed page, and pages whose outline was placed by hand.
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	public static function body_class( $classes ) {
		$classes[] = 'tocguide-previewing';
		if ( is_singular() && TOCguide_Headings::post_has_outline( get_post() ) ) {
			$classes[] = 'tocguide-preview-own';
		}
		return $classes;
	}

	/**
	 * Posts that can be previewed: recent, public, and with an outline to show.
	 *
	 * @return array<string, string> Permalink => title.
	 */
	public static function posts() {
		// The browser only lets the editor style a page on the same address.
		$home  = wp_parse_url( home_url() );
		$admin = wp_parse_url( admin_url() );
		foreach ( array( 'scheme', 'host', 'port' ) as $part ) {
			if ( ( isset( $home[ $part ] ) ? $home[ $part ] : '' ) !== ( isset( $admin[ $part ] ) ? $admin[ $part ] : '' ) ) {
				return array();
			}
		}

		$found = get_posts(
			array(
				'post_type'      => array( 'post', 'page' ),
				'post_status'    => 'publish',
				'has_password'   => false,
				'posts_per_page' => 20,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);
		$list  = array();
		foreach ( $found as $post ) {
			$own = TOCguide_Headings::post_has_outline( $post );
			if ( ! $own && ( TOCguide_Core_Toc::in_post( $post ) || ! TOCguide_Headings::outline_items( TOCguide_Settings::block_attributes(), $post->ID ) ) ) {
				continue;
			}
			$title                              = wp_strip_all_tags( get_the_title( $post ) );
			$list[ get_permalink( $post ) ] = '' !== $title ? $title : __( '(no title)', 'tocguide' );
			if ( count( $list ) >= 8 ) {
				break;
			}
		}
		return $list;
	}

	/**
	 * Admin-ajax: a sample article with the outline, on a plain page.
	 */
	public static function sample() {
		self::authorize();
		self::use_posted_settings( false );

		// Post 0 is read from the global, so the sample needs no row in the database.
		$post                     = new WP_Post(
			(object) array(
				'ID'           => 0,
				'post_author'  => get_current_user_id(),
				'post_date'    => current_time( 'mysql' ),
				'post_title'   => __( 'How to build your first raised garden bed', 'tocguide' ),
				'post_content' => self::sample_content(),
				'post_status'  => 'publish',
				'post_type'    => 'post',
				'filter'       => 'raw',
			)
		);
		$GLOBALS['post']          = $post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- this request prints only the sample.
		$GLOBALS['wp_query']->is_singular = true;

		$content = TOCguide_Headings::inject_ids_in_html( do_blocks( $post->post_content ), TOCguide_Headings::get_all( 0 ) );
		$outline = TOCguide_Headings::render_nav( TOCguide_Settings::block_attributes(), 0, false );
		if ( 'after_first_heading' === TOCguide_Settings::get_value( 'auto_insert' ) ) {
			$split   = strpos( $content, '</h2>' ) + 5;
			$content = substr( $content, 0, $split ) . $outline . substr( $content, $split );
		} else {
			$content = $outline . $content;
		}

		header( 'Content-Type: text/html; charset=' . get_option( 'blog_charset' ) );
		include TOCGUIDE_DIR . 'admin/views/style-preview.php';
		exit;
	}

	/**
	 * The sample article, as block markup.
	 *
	 * @return string
	 */
	private static function sample_content() {
		$parts = array(
			array( 2, __( 'Pick the right spot', 'tocguide' ), __( 'Most vegetables want at least six hours of direct sun a day. Walk the yard in the morning, at noon, and in late afternoon, and note where the shade falls each time. Stay close to a hose.', 'tocguide' ) ),
			array( 2, __( 'Build the frame', 'tocguide' ), __( 'A bed four feet wide lets you reach the middle from either side without stepping on the soil. Length is up to you, though eight feet matches a standard board and saves a cut.', 'tocguide' ) ),
			array( 3, __( 'Choose your lumber', 'tocguide' ), __( 'Cedar lasts for years without treatment. Pine costs less and will need replacing sooner. Either works for a first bed, so buy what fits the budget.', 'tocguide' ) ),
			array( 3, __( 'Level the ground', 'tocguide' ), __( 'Set the frame in place and check it with a level on all four sides. Dig out the high side instead of propping up the low one, or soil will wash out after the first hard rain.', 'tocguide' ) ),
			array( 2, __( 'Fill it with good soil', 'tocguide' ), __( 'Mix topsoil and compost, roughly two parts to one. Fill to an inch below the rim so water soaks in instead of running off. Expect the level to drop over the first month.', 'tocguide' ) ),
			array( 2, __( 'Plan what to plant', 'tocguide' ), __( 'Group plants by the weather they like. Cool crops go in first and make room for warm ones later, so one bed can feed you twice in a season.', 'tocguide' ) ),
			array( 3, __( 'Cool-season crops', 'tocguide' ), __( 'Lettuce, peas, spinach, and radishes can go in weeks before the last frost. They bolt once the days turn hot.', 'tocguide' ) ),
			array( 3, __( 'Warm-season crops', 'tocguide' ), __( 'Tomatoes, peppers, and beans wait until nights stay mild. Give tomatoes a stake on planting day so you never have to push one through the roots.', 'tocguide' ) ),
			array( 2, __( 'Water and weed', 'tocguide' ), __( 'Water deeply two or three times a week instead of a little every day. Pull weeds while they are small. Ten minutes on a Saturday morning is usually enough for one bed.', 'tocguide' ) ),
		);
		$html  = '';
		foreach ( $parts as $part ) {
			$html .= sprintf(
				'<!-- wp:heading {"level":%1$d} --><h%1$d class="wp-block-heading">%2$s</h%1$d><!-- /wp:heading --><!-- wp:paragraph --><p>%3$s</p><!-- /wp:paragraph -->',
				$part[0],
				esc_html( $part[1] ),
				esc_html( $part[2] )
			);
		}
		return $html;
	}
}
