<?php
/**
 * Asset Enqueue Class
 *
 * @package ThemeBoilerplate\Assets
 */

declare(strict_types=1);

namespace ThemeBoilerplate\Assets;

use ThemeBoilerplate\Traits\Base;
use ThemeBoilerplate\Core\Template;
use ThemeBoilerplate\Libs\Assets;

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue Class
 *
 * Handles enqueuing of theme assets
 */
final class Enqueue {

	use Base;

	/**
	 * Initialize
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_public' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_dashboard' ) );
	}

	/**
	 * Enqueue public assets
	 *
	 * @return void
	 */
	public function enqueue_public() {
		// Load public assets on all pages except dashboard templates.
		if ( Template::is_dashboard_template() ) {
			return;
		}

		Assets\enqueue_asset(
			THEME_BOILERPLATE_DIR . '/assets/public/dist',
			'src/public/main.jsx',
			array(
				'handle'       => 'theme-boilerplate-public',
				'dependencies' => array(),
				'in-footer'    => true,
			)
		);

		// Localize script.
		wp_localize_script(
			'theme-boilerplate-public',
			'themeBoilerplateData',
			array(
				'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'theme-boilerplate-nonce' ),
				'restUrl'  => rest_url( THEME_BOILERPLATE_ROUTE_PREFIX . '/' ),
				'siteUrl'  => get_site_url(),
				'userInfo' => $this->get_user_data(),
			)
		);
	}

	/**
	 * Enqueue dashboard assets
	 *
	 * @return void
	 */
	public function enqueue_dashboard() {
		// Only load on pages using dashboard templates.
		if ( ! Template::is_dashboard_template() ) {
			return;
		}

		Assets\enqueue_asset(
			THEME_BOILERPLATE_DIR . '/assets/dashboard/dist',
			'src/dashboard/main.jsx',
			array(
				'handle'       => 'theme-boilerplate-dashboard',
				'dependencies' => array(),
				'in-footer'    => true,
			)
		);

		// Pass configuration to React.
		$current_user  = wp_get_current_user();
		$page_template = get_page_template_slug();

		wp_localize_script(
			'theme-boilerplate-dashboard',
			'themeBoilerplateData',
			array(
				'restUrl'   => rest_url( THEME_BOILERPLATE_ROUTE_PREFIX . '/' ),
				'nonce'     => wp_create_nonce( 'wp_rest' ),
				'siteUrl'   => get_site_url(),
				'logoutUrl' => wp_logout_url( home_url() ),
				'template'  => $page_template,
				'pageId'    => get_the_ID(),
				'user'      => array(
					'id'     => $current_user->ID,
					'name'   => $current_user->display_name,
					'email'  => $current_user->user_email,
					'avatar' => get_avatar_url( $current_user->ID ),
					'role'   => $current_user->roles[0] ?? 'subscriber',
				),
			)
		);
	}


	/**
	 * Get user data for script localization
	 *
	 * @return array
	 */
	private function get_user_data(): array {
		$user_data = array(
			'isLoggedIn' => is_user_logged_in(),
			'username'   => '',
			'avatar'     => '',
			'userId'     => 0,
		);

		if ( is_user_logged_in() ) {
			$current_user          = wp_get_current_user();
			$user_data['username'] = $current_user->display_name;
			$user_data['avatar']   = get_avatar_url( $current_user->ID );
			$user_data['userId']   = $current_user->ID;
		}

		return $user_data;
	}
}

