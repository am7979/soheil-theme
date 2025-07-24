<?php get_header(); ?>
<main id="primary" class="site-main">
    <section class="error-404 not-found">
        <h1 class="page-title"><?php esc_html_e( 'Oops! That page can\x26rsquo;t be found.', 'soheil' ); ?></h1>
        <p><?php esc_html_e( 'It looks like nothing was found at this location.', 'soheil' ); ?></p>
        <?php get_search_form(); ?>
    </section>
</main>
<?php get_footer(); ?>
