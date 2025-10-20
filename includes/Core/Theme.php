<?php
/**
 * Core Theme Class
 *
 * @package ThemeBoilerplate\Core
 */

declare(strict_types=1);

namespace ThemeBoilerplate\Core;

use ThemeBoilerplate\Traits\Base;

defined( 'ABSPATH' ) || exit;

/**
 * Theme Core Class
 *
 * Handles core theme initialization and setup
 */
final class Theme {

	use Base;

	/**
	 * Initialize theme
	 *
	 * @return void
	 */
	public function init() {
		$this->register_rest_routes();
		$this->setup_templates();
	}

	/**
	 * Setup template management
	 *
	 * @return void
	 */
	private function setup_templates() {
		// Initialize template system
		add_action( 'init', function() {
			\ThemeBoilerplate\Core\Template::get_instance()->init();
		} );
	}

	/**
	 * Register REST API routes
	 *
	 * @return void
	 */
	private function register_rest_routes() {
		add_action( 'rest_api_init', array( $this, 'rest_api_init' ) );
	}

	/**
	 * Initialize REST API
	 *
	 * @return void
	 */
	public function rest_api_init() {
		// Example: Get page configuration for React
		register_rest_route(
			THEME_BOILERPLATE_ROUTE_PREFIX,
			'/page/(?P<id>\d+)/config',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_page_config' ),
				'permission_callback' => 'is_user_logged_in',
			)
		);

		// Example: Dashboard stats endpoint
		register_rest_route(
			THEME_BOILERPLATE_ROUTE_PREFIX,
			'/dashboard/stats',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_dashboard_stats' ),
				'permission_callback' => 'is_user_logged_in',
			)
		);
	}

	/**
	 * Get page configuration
	 *
	 * @param \WP_REST_Request $request Request object.
	 * @return array|\WP_Error
	 */
	public function get_page_config( $request ) {
		$page_id = absint( $request['id'] );

		if ( ! $page_id ) {
			return new \WP_Error( 'invalid_id', 'Invalid page ID', array( 'status' => 400 ) );
		}

		return array(
			'layout'  => get_page_template_slug( $page_id ) ?: 'default',
			'pageId'  => $page_id,
			'title'   => get_the_title( $page_id ),
			'content' => apply_filters( 'the_content', get_post_field( 'post_content', $page_id ) ),
		);
	}

	/**
	 * Get dashboard stats
	 *
	 * @return array
	 */
	public function get_dashboard_stats() {
		if ( ! is_user_logged_in() ) {
			return new \WP_Error( 'unauthorized', 'You must be logged in', array( 'status' => 401 ) );
		}

		$user_id = get_current_user_id();

		return array(
			'posts'    => count_user_posts( $user_id ),
			'comments' => get_comments(
				array(
					'user_id' => $user_id,
					'count'   => true,
				)
			),
			'user'     => array(
				'name'  => wp_get_current_user()->display_name,
				'email' => wp_get_current_user()->user_email,
			),
		);
	}
}

