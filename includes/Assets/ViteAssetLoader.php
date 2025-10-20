<?php
/**
 * Vite Asset Loader
 *
 * @package ThemeBoilerplate\Assets
 */

declare(strict_types=1);

namespace ThemeBoilerplate\Assets;

defined( 'ABSPATH' ) || exit;

/**
 * Vite Asset Loader Class
 *
 * Handles loading of Vite assets in both dev and production modes
 * Based on @kucrut/vite-for-wp implementation
 */
class ViteAssetLoader {

	/**
	 * Get manifest data
	 *
	 * @param string $manifest_dir Path to manifest directory.
	 * @return object|null Manifest object or null.
	 */
	private static function get_manifest( string $manifest_dir ): ?object {
		static $manifests = array();

		$file_names = array( 'vite-dev-server', 'manifest' );

		foreach ( $file_names as $file_name ) {
			$is_dev        = $file_name === 'vite-dev-server';
			$manifest_path = "{$manifest_dir}/{$file_name}.json";

			if ( isset( $manifests[ $manifest_path ] ) ) {
				return $manifests[ $manifest_path ];
			}

			if ( is_file( $manifest_path ) && is_readable( $manifest_path ) ) {
				$manifest = json_decode( file_get_contents( $manifest_path ) );

				if ( $manifest ) {
					$manifests[ $manifest_path ] = (object) array(
						'data'   => $manifest,
						'dir'    => $manifest_dir,
						'is_dev' => $is_dev,
					);

					return $manifests[ $manifest_path ];
				}
			}
		}

		return null;
	}

	/**
	 * Enqueue asset (auto-detects dev vs production)
	 *
	 * @param string $manifest_dir Path to manifest directory.
	 * @param string $entry Entry file path.
	 * @param array  $options Enqueue options.
	 * @return bool True on success, false on failure.
	 */
	public static function enqueue( string $manifest_dir, string $entry, array $options = array() ): bool {
		$manifest = self::get_manifest( $manifest_dir );

		if ( ! $manifest ) {
			return false;
		}

		$defaults = array(
			'handle'       => 'theme-boilerplate-asset',
			'dependencies' => array(),
			'in-footer'    => true,
		);

		$options = wp_parse_args( $options, $defaults );

		if ( $manifest->is_dev ) {
			return self::load_dev_asset( $manifest, $entry, $options );
		} else {
			return self::load_prod_asset( $manifest, $entry, $options );
		}
	}

	/**
	 * Load development asset
	 *
	 * @param object $manifest Manifest object.
	 * @param string $entry Entry file path.
	 * @param array  $options Enqueue options.
	 * @return bool
	 */
	private static function load_dev_asset( object $manifest, string $entry, array $options ): bool {
		// Register Vite client.
		if ( ! wp_script_is( 'vite-client', 'registered' ) ) {
			$vite_client_url = $manifest->data->origin . '/@vite/client';
			wp_register_script( 'vite-client', $vite_client_url, array(), null, false );
			add_filter(
				'script_loader_tag',
				function ( $tag, $handle ) {
					if ( $handle === 'vite-client' ) {
						return str_replace( '<script ', '<script type="module" ', $tag );
					}
					return $tag;
				},
				10,
				2
			);
		}

		// Add vite-client as dependency.
		$options['dependencies'][] = 'vite-client';

		// Generate dev asset URL.
		$src = untrailingslashit( $manifest->data->origin ) . '/' . ltrim( $entry, '/' );

		// Register script.
		wp_register_script( $options['handle'], $src, $options['dependencies'], null, $options['in-footer'] );

		// Add type="module" attribute.
		add_filter(
			'script_loader_tag',
			function ( $tag, $handle ) use ( $options ) {
				if ( $handle === $options['handle'] ) {
					return str_replace( '<script ', '<script type="module" ', $tag );
				}
				return $tag;
			},
			10,
			2
		);

		wp_enqueue_script( $options['handle'] );

		return true;
	}

	/**
	 * Load production asset
	 *
	 * @param object $manifest Manifest object.
	 * @param string $entry Entry file path.
	 * @param array  $options Enqueue options.
	 * @return bool
	 */
	private static function load_prod_asset( object $manifest, string $entry, array $options ): bool {
		if ( ! isset( $manifest->data->{$entry} ) ) {
			return false;
		}

		$item     = $manifest->data->{$entry};
		$base_url = get_template_directory_uri() . '/' . basename( $manifest->dir );
		$src      = "{$base_url}/{$item->file}";

		// Register and enqueue JS.
		wp_register_script( $options['handle'], $src, $options['dependencies'], null, $options['in-footer'] );

		add_filter(
			'script_loader_tag',
			function ( $tag, $handle ) use ( $options ) {
				if ( $handle === $options['handle'] ) {
					return str_replace( '<script ', '<script type="module" ', $tag );
				}
				return $tag;
			},
			10,
			2
		);

		wp_enqueue_script( $options['handle'] );

		// Register and enqueue CSS.
		if ( ! empty( $item->css ) ) {
			foreach ( $item->css as $index => $css_file ) {
				$style_handle = "{$options['handle']}-{$index}";
				$css_url      = "{$base_url}/{$css_file}";
				wp_register_style( $style_handle, $css_url, array(), null );
				wp_enqueue_style( $style_handle );
			}
		}

		return true;
	}
}

