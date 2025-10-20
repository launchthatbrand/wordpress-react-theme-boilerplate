<?php
/**
 * The main template file
 *
 * @package ThemeBoilerplate
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="container flex-1 mx-auto px-4 py-8">
	<?php if ( have_posts() ) : ?>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="block">
							<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-48 object-cover' ) ); ?>
						</a>
					<?php endif; ?>

					<div class="p-6">
						<h2 class="text-xl font-bold mb-2">
							<a href="<?php the_permalink(); ?>" class="hover:text-blue-600 transition-colors">
								<?php the_title(); ?>
							</a>
						</h2>

						<div class="text-gray-600 text-sm mb-4">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
						</div>

						<div class="text-gray-700 mb-4">
							<?php the_excerpt(); ?>
						</div>

						<a href="<?php the_permalink(); ?>" class="text-blue-600 hover:text-blue-700 font-medium hover:underline">
							<?php esc_html_e( 'Read more', 'theme-boilerplate' ); ?> →
						</a>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<?php
		// Pagination.
		the_posts_pagination(
			array(
				'mid_size'  => 2,
				'prev_text' => __( '← Previous', 'theme-boilerplate' ),
				'next_text' => __( 'Next →', 'theme-boilerplate' ),
				'class'     => 'mt-8',
			)
		);
		?>

	<?php else : ?>
		<div class="text-center py-12">
			<h1 class="text-3xl font-bold mb-4"><?php esc_html_e( 'Nothing Found', 'theme-boilerplate' ); ?></h1>
			<p class="text-gray-600"><?php esc_html_e( 'It seems we can\'t find what you\'re looking for.', 'theme-boilerplate' ); ?></p>
		</div>
	<?php endif; ?>
</main>

<?php
get_footer();

