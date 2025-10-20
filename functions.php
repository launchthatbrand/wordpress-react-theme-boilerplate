<?php
/**
 * Theme Boilerplate Functions
 *
 * @package ThemeBoilerplate
 */

use ThemeBoilerplate\Core\Theme;
use ThemeBoilerplate\Assets\Enqueue;

defined( 'ABSPATH' ) || exit;

// Autoload classes via Composer.
if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
	require_once __DIR__ . '/vendor/autoload.php';
}

/**
 * Define theme constants
 */
define( 'THEME_BOILERPLATE_VERSION', '1.0.0' );
define( 'THEME_BOILERPLATE_DIR', get_template_directory() );
define( 'THEME_BOILERPLATE_URL', get_template_directory_uri() );
define( 'THEME_BOILERPLATE_ASSETS_URL', THEME_BOILERPLATE_URL . '/assets' );
define( 'THEME_BOILERPLATE_ROUTE_PREFIX', 'theme-boilerplate/v1' );

/**
 * Initialize theme
 */
function theme_boilerplate_init() {
	Theme::get_instance()->init();
	Enqueue::get_instance()->init();
}
add_action( 'after_setup_theme', 'theme_boilerplate_init' );

/**
 * Theme setup
 */
function theme_boilerplate_setup() {
	// Add theme support.
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	// Register navigation menus.
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'theme-boilerplate' ),
			'footer'  => __( 'Footer Menu', 'theme-boilerplate' ),
		)
	);

	// Load text domain.
	load_theme_textdomain( 'theme-boilerplate', THEME_BOILERPLATE_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'theme_boilerplate_setup' );

/**
 * Register widget areas
 */
function theme_boilerplate_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'theme-boilerplate' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Add widgets here to appear in your sidebar.', 'theme-boilerplate' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer', 'theme-boilerplate' ),
			'id'            => 'footer-1',
			'description'   => __( 'Add widgets here to appear in your footer.', 'theme-boilerplate' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'theme_boilerplate_widgets_init' );

/**
 * Add custom body classes
 */
function theme_boilerplate_body_classes( $classes ) {
	// Add flex class to body
	$classes[] = 'flex flex-col min-h-[calc(100vh-var(--wp-admin--admin-bar--height,0px))]';
	
	return $classes;
}
add_filter( 'body_class', 'theme_boilerplate_body_classes' );
