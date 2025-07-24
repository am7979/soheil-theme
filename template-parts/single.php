<?php
/**
 * The template for displaying singular post-types: posts, pages and user-defined custom post types.
 *
 * @package SoheilTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

while ( have_posts() ) :
	the_post();
	?>

<main id="content" <?php post_class( 'site-main' ); ?>>
	<?php if ( apply_filters( 'soheil_theme_page_title', true ) ) : ?>
		<header class="page-header">
			<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
		</header>
	<?php endif; ?>
	<div class="page-content">
		<?php the_content(); ?>
		<div class="post-tags">
			<?php the_tags( '<span class="tag-links">' . esc_html__( 'Tagged ', 'soheil-theme' ), null, '</span>' ); ?>
		</div>

		<?php
		// Get the current post ID
		$post_id = get_the_ID();

		// Get the post meta value for view count
		$view_count = get_post_meta($post_id, 'post_views', true);

		// Display the view count
		echo 'تعداد بازدید: ' . $view_count;
		?>

		<?php wp_link_pages(); ?>
	</div>

	<?php comments_template(); ?>
</main>

<?php
endwhile;
