<?php
/**
 * Template Name: Dashboard (Full Width)
 * Template Post Type: page
 *
 * Full-width React dashboard without sidebar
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
	 data-layout="full"
	 style="display: flex; flex-direction: column; height: 100%;"
	 data-page-id="<?php echo esc_attr( get_the_ID() ); ?>"
	 data-page-slug="<?php echo esc_attr( get_post_field( 'post_name', get_the_ID() ) ); ?>"
	 class="min-h-screen flex"></div>

<?php wp_footer(); ?>
</body>
</html>
