<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package SoheilTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<main id="content" class="site-main">
	<?php if ( apply_filters( 'soheil_theme_page_title', true ) ) : ?>
		<header class="page-header">
			<h1 class="entry-title"><?php echo esc_html__( 'The page can&rsquo;t be found.', 'soheil-theme' ); ?></h1>
		</header>
	<?php endif; ?>
	<div class="page-content">
		<p><?php echo esc_html__( 'It looks like nothing was found at this location.', 'soheil-theme' ); ?></p>
	</div>

</main>
