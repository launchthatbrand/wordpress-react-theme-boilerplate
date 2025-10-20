<?php
/**
 * The footer template
 *
 * @package ThemeBoilerplate
 */

defined( 'ABSPATH' ) || exit;
?>

<footer class="bg-gray-900 text-white mt-12">
	<div class="container mx-auto px-4 py-8">
		<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
			<!-- About Section -->
			<div>
				<h3 class="text-lg font-bold mb-4"><?php bloginfo( 'name' ); ?></h3>
				<p class="text-gray-400"><?php bloginfo( 'description' ); ?></p>
			</div>

			<!-- Footer Menu -->
			<div>
				<h3 class="text-lg font-bold mb-4"><?php esc_html_e( 'Quick Links', 'theme-boilerplate' ); ?></h3>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'space-y-2 text-gray-400',
						'fallback_cb'    => false,
					)
				);
				?>
			</div>

			<!-- Footer Widget -->
			<div>
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				<?php endif; ?>
			</div>
		</div>

		<div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
			<p>
				&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.
				<?php esc_html_e( 'All rights reserved.', 'theme-boilerplate' ); ?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

