<?php
/**
 * Template Name: Dashboard (React SPA)
 * Template Post Type: page
 *
 * Full React SPA with sidebar navigation
 *
 * @package ThemeBoilerplate
 */

defined( 'ABSPATH' ) || exit;

// Protect this template.
if ( ! is_user_logged_in() ) {
	wp_redirect( wp_login_url( get_permalink() ) );
	exit;
}

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="dashboard-root" 
	 data-template="dashboard"
	 data-layout="sidebar"
	 data-page-id="<?php echo esc_attr( get_the_ID() ); ?>"
	 data-page-slug="<?php echo esc_attr( get_post_field( 'post_name', get_the_ID() ) ); ?>"
	 class="flex flex-1 flex-col min-h-[calc(100vh-var(--wp-admin--admin-bar--height,0px))]"></div>

<?php wp_footer(); ?>
</body>
</html>
