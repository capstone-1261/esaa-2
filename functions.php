<?php

/**
 * Theme setup. Feature code lives in inc/ and is required at the bottom of this file.
 *
 * @package esaa
 */

/**
 * Turns on the WordPress features the theme uses and registers the menu locations.
 */
function esaa_setup()
{
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('responsive-embeds');
	add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets'));

	// Logo is uploaded in Appearance > Customize > Site Identity. The header falls back to the site title.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 160,
			'width'       => 160,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Menus are built in Appearance > Menus and assigned to these locations.
	register_nav_menus(
		array(
			'primary' => __('Primary navigation', 'esaa'),
			'footer'  => __('Footer quick links', 'esaa'),
		)
	);
}
add_action('after_setup_theme', 'esaa_setup');

/**
 * Loads the theme's CSS. Each component gets its own file; the version is the file's last-modified
 * time so browsers pick up changes straight away. Tokens come from theme.json.
 */
function esaa_enqueue_assets()
{
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	wp_enqueue_style('esaa-base', $uri . '/assets/css/base.css', array(), (string) filemtime($dir . '/assets/css/base.css'));
	wp_enqueue_style('esaa-header', $uri . '/assets/css/header.css', array('esaa-base'), (string) filemtime($dir . '/assets/css/header.css'));
	wp_enqueue_style('esaa-footer', $uri . '/assets/css/footer.css', array('esaa-base'), (string) filemtime($dir . '/assets/css/footer.css'));
	wp_enqueue_style('esaa-breadcrumbs', $uri . '/assets/css/breadcrumbs.css', array('esaa-base'), (string) filemtime($dir . '/assets/css/breadcrumbs.css'));
	wp_enqueue_style('esaa-single', $uri . '/assets/css/articles.css', array('esaa-base'), (string) filemtime($dir . '/assets/css/articles.css'));
	wp_enqueue_style( 'esaa-base', $uri . '/assets/css/base.css', array(), (string) filemtime( $dir . '/assets/css/base.css' ) );
	wp_enqueue_style( 'esaa-header', $uri . '/assets/css/header.css', array( 'esaa-base' ), (string) filemtime( $dir . '/assets/css/header.css' ) );
	wp_enqueue_style( 'esaa-footer', $uri . '/assets/css/footer.css', array( 'esaa-base' ), (string) filemtime( $dir . '/assets/css/footer.css' ) );
	wp_enqueue_style( 'esaa-breadcrumbs', $uri . '/assets/css/breadcrumbs.css', array( 'esaa-base' ), (string) filemtime( $dir . '/assets/css/breadcrumbs.css' ) );
	wp_enqueue_style( 'esaa-components', $uri . '/assets/css/components.css', array( 'esaa-base' ), (string) filemtime( $dir . '/assets/css/components.css' ) );

	wp_enqueue_script(
		'esaa-navigation',
		$uri . '/assets/js/navigation.js',
		array(),
		(string) filemtime($dir . '/assets/js/navigation.js'),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_front_page() ) {
		wp_enqueue_script(
			'esaa-slogan-banner',
			$uri . '/assets/js/slogan-banner.js',
			array(),
			(string) filemtime( $dir . '/assets/js/slogan-banner.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	global $template;

		if ( $template && basename( $template, '.php' ) === 'page-about-us' ) {
			wp_enqueue_script(
				'esaa-what-we-do',
				$uri . '/assets/js/what-we-do.js',
				array(),
				(string) filemtime( $dir . '/assets/js/what-we-do.js' ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
}
add_action('wp_enqueue_scripts', 'esaa_enqueue_assets');

/**
 * Loads the stylesheet for the template being shown, if it has one: assets/css/pages/<template>.css, for example
 * pages/front-page.css for front-page.php or pages/archive-event.css for archive-event.php. Each page keeps its
 * styles in its own file, and adding one needs no change here.
 */
function esaa_enqueue_page_style() {
	global $template;

	$name = $template ? basename( $template, '.php' ) : '';
	$file = '/assets/css/pages/' . $name . '.css';

	if ( $name && file_exists( get_template_directory() . $file ) ) {
		wp_enqueue_style( 'esaa-page-' . $name, get_template_directory_uri() . $file, array( 'esaa-components' ), (string) filemtime( get_template_directory() . $file ) );
	}
}
add_action( 'wp_enqueue_scripts', 'esaa_enqueue_page_style', 20 );

/**
 * Adds a "js" class to <html> before anything renders, so CSS can hide things (like the mobile menu panel)
 * only when the script that shows them can run.
 */
function esaa_js_class()
{
	wp_print_inline_script_tag("document.documentElement.classList.add('js');");
}
add_action('wp_head', 'esaa_js_class', 0);

/**
 * Preloads Anton, the heading and navigation font, so headings don't swap fonts late.
 */
function esaa_preload_fonts()
{
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url(get_template_directory_uri() . '/assets/fonts/anton-regular/Anton-Regular.woff2')
	);
}
add_action('wp_head', 'esaa_preload_fonts', 1);

require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/icons.php';
require get_template_directory() . '/inc/navigation.php';
require get_template_directory() . '/inc/acf.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/queries.php';
require get_template_directory() . '/inc/contact-form.php';
