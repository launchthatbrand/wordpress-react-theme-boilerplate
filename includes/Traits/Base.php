<?php
/**
 * Base Trait
 *
 * @package ThemeBoilerplate\Traits
 */

declare(strict_types=1);

namespace ThemeBoilerplate\Traits;

defined( 'ABSPATH' ) || exit;

/**
 * Base Trait
 *
 * Provides singleton pattern and common utility methods
 */
trait Base {

	/**
	 * Singleton instance
	 *
	 * @var static
	 */
	private static $instance;

	/**
	 * Get singleton instance
	 *
	 * @return static
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new static();
		}

		return self::$instance;
	}

	/**
	 * Prevent cloning
	 */
	private function __clone() {}

	/**
	 * Prevent unserialization
	 */
	public function __wakeup() {
		throw new \Exception( 'Cannot unserialize singleton' );
	}
}

