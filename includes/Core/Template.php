<?php
/**
 * Template Management Class
 *
 * @package ThemeBoilerplate\Core
 */

declare(strict_types=1);

namespace ThemeBoilerplate\Core;

use ThemeBoilerplate\Traits\Base;

defined( 'ABSPATH' ) || exit;

/**
 * Template Class
 *
 * Manages theme templates and their asset loading
 */
final class Template {

	use Base;

	/**
	 * Dashboard template constants
	 */
	const DASHBOARD_SIDEBAR_TEMPLATE = 'page-dashboard.php';
	const DASHBOARD_FULL_TEMPLATE    = 'page-dashboard-full.php';

	/**
	 * Template names for WordPress
	 */
	const DASHBOARD_SIDEBAR_NAME = 'Dashboard (React SPA)';
	const DASHBOARD_FULL_NAME    = 'Dashboard (Full Width)';

	/**
	 * Initialize template management
	 *
	 * @return void
	 */
	public function init() {
		// Note: WordPress automatically detects page templates in theme root
		// with "Template Name:" header comment. No need for registration.
		
		// Add asset cleanup for dashboard templates
		add_action( 'template_redirect', array( $this, 'maybe_clean_assets' ) );
		
		// Add rewrite rules for SPA routing
		add_action( 'init', array( $this, 'add_spa_rewrite_rules' ) );
		add_filter( 'query_vars', array( $this, 'add_spa_query_vars' ) );
		add_action( 'template_redirect', array( $this, 'handle_spa_routes' ) );
	}

	/**
	 * Check if current page is using a dashboard template
	 *
	 * @return bool
	 */
	public static function is_dashboard_template(): bool {
		if ( ! is_page() ) {
			return false;
		}

		$template = get_page_template_slug();

		$dashboard_templates = array(
			self::DASHBOARD_SIDEBAR_TEMPLATE,
			self::DASHBOARD_FULL_TEMPLATE,
		);

		return in_array( $template, $dashboard_templates, true );
	}

	/**
	 * Get the layout type for current dashboard template
	 *
	 * @return string|null 'sidebar', 'full', or null if not a dashboard template
	 */
	public static function get_dashboard_layout(): ?string {
		if ( ! self::is_dashboard_template() ) {
			return null;
		}

		$template = get_page_template_slug();

		switch ( $template ) {
			case self::DASHBOARD_SIDEBAR_TEMPLATE:
				return 'sidebar';
			case self::DASHBOARD_FULL_TEMPLATE:
				return 'full';
			default:
				return null;
		}
	}

	/**
	 * Maybe clean up assets on dashboard templates
	 *
	 * @return void
	 */
	public function maybe_clean_assets() {
		if ( ! self::is_dashboard_template() ) {
			return;
		}

		// Add action to remove unwanted scripts/styles
		add_action( 'wp_enqueue_scripts', array( $this, 'remove_unwanted_assets' ), 100 );
	}

	/**
	 * Remove unwanted scripts and styles - keep only dashboard assets
	 *
	 * @return void
	 */
	public function remove_unwanted_assets() {
		global $wp_scripts, $wp_styles;

		// Scripts to keep
		$scripts_to_keep = array(
			'theme-boilerplate-dashboard',
			'vite-client',
			'admin-bar',
			'wp-auth-check',
		);

		// Remove all scripts except the ones we need
		foreach ( $wp_scripts->queue as $handle ) {
			if ( ! in_array( $handle, $scripts_to_keep, true ) ) {
				wp_dequeue_script( $handle );
				wp_deregister_script( $handle );
			}
		}

		// Styles to keep
		$styles_to_keep = array(
			'admin-bar',
			'wp-auth-check',
			'dashicons',
			'theme-boilerplate-dashboard',
		);

		foreach ( $wp_styles->queue as $handle ) {
			if ( ! in_array( $handle, $styles_to_keep, true ) ) {
				wp_dequeue_style( $handle );
				wp_deregister_style( $handle );
			}
		}
	}

	/**
	 * Check if a specific page is using a dashboard template
	 *
	 * @param int $page_id Page ID to check.
	 * @return bool
	 */
	public static function page_uses_dashboard_template( int $page_id ): bool {
		$template = get_page_template_slug( $page_id );

		$dashboard_templates = array(
			self::DASHBOARD_SIDEBAR_TEMPLATE,
			self::DASHBOARD_FULL_TEMPLATE,
		);

		return in_array( $template, $dashboard_templates, true );
	}

	/**
	 * Add rewrite rules for SPA routing
	 *
	 * @return void
	 */
	public function add_spa_rewrite_rules() {
		// Get all pages using dashboard templates
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'posts_per_page' => -1,
				'meta_query'     => array(
					array(
						'key'     => '_wp_page_template',
						'value'   => array( self::DASHBOARD_SIDEBAR_TEMPLATE, self::DASHBOARD_FULL_TEMPLATE ),
						'compare' => 'IN',
					),
				),
			)
		);

		foreach ( $pages as $page ) {
			$page_slug = $page->post_name;
			
			// Add rewrite rule to capture any path after the page slug
			// Example: /test/overview -> serves /test/ page
			add_rewrite_rule(
				'^' . $page_slug . '(/(.*))?$',
				'index.php?pagename=' . $page_slug,
				'top'
			);
		}
	}

	/**
	 * Add custom query vars for SPA routing
	 *
	 * @param array $vars Existing query vars.
	 * @return array
	 */
	public function add_spa_query_vars( $vars ) {
		$vars[] = 'spa_route';
		return $vars;
	}

	/**
	 * Handle SPA routes - prevent 404 for client-side routes
	 *
	 * @return void
	 */
	public function handle_spa_routes() {
		if ( ! is_404() ) {
			return;
		}

		// Check if we're on a path that should be handled by a SPA page
		$request_uri = $_SERVER['REQUEST_URI'];
		$parsed_url  = wp_parse_url( $request_uri );
		$path        = $parsed_url['path'];

		// Get all pages using dashboard templates
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'posts_per_page' => -1,
				'meta_query'     => array(
					array(
						'key'     => '_wp_page_template',
						'value'   => array( self::DASHBOARD_SIDEBAR_TEMPLATE, self::DASHBOARD_FULL_TEMPLATE ),
						'compare' => 'IN',
					),
				),
			)
		);

		foreach ( $pages as $page ) {
			$page_path = '/' . $page->post_name;
			
			// If the request path starts with a SPA page path
			if ( strpos( $path, $page_path . '/' ) === 0 ) {
				// Redirect to the base page, React Router will handle the rest
				global $wp_query;
				$wp_query->is_404 = false;
				status_header( 200 );
				
				// Set up the page query
				query_posts( array( 'pagename' => $page->post_name ) );
				return;
			}
		}
	}
}

