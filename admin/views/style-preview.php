<?php
/**
 * Sample article shown in the style editor's preview frame.
 *
 * @package TOCguide
 *
 * @var WP_Post $post    Sample post.
 * @var string  $content Article HTML with the outline in it.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo esc_html( $post->post_title ); ?></title>
<?php wp_print_styles( array( TOCguide_Headings::STYLE_HANDLE ) ); ?>
<style>
	body { margin: 0; background: #fff; color: #1b1f26; font: 18px/1.65 system-ui, "Segoe UI", sans-serif; }
	body.is-dark { background: #14181f; color: #e6e9ee; color-scheme: dark; }
	main { max-width: 1160px; margin: 0 auto; padding: 40px 24px 50vh; }
	article { max-width: 720px; margin: 0 auto; }
	h1 { margin: 0 0 16px; font-size: clamp(30px, 5vw, 44px); line-height: 1.12; }
	h2 { margin: 44px 0 10px; font-size: 28px; line-height: 1.25; }
	h3 { margin: 30px 0 8px; font-size: 21px; }
	p { margin: 0 0 18px; }
</style>
</head>
<body class="single tocguide-previewing">
<main><article>
<h1><?php echo esc_html( $post->post_title ); ?></h1>
<p><?php esc_html_e( 'A raised bed is a good first garden. The soil warms up early, the weeds stay manageable, and you can build one in a weekend.', 'tocguide' ); ?></p>
<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in sample_content() and render_nav(). ?>
</article></main>
<?php wp_print_scripts( array( TOCguide_Headings::SCRIPT_HANDLE ) ); ?>
</body>
</html>
