<?php
get_header();
?>
<main id="primary" class="site-main container text-center py-16">
    <div class="glitch-wrapper">
        <div class="glitch" data-text="404">404</div>
    </div>
    <h1 class="text-3xl md:text-5xl font-extrabold"><?php esc_html_e( 'Whoops! Lost Signal?', 'soheil' ); ?></h1>
    <p class="mt-4 text-lg max-w-2xl mx-auto" style="color: var(--text-muted);">
        <?php esc_html_e( "Looks like this page went on a little adventure and got lost. Don't worry, we can help you find your way back.", 'soheil' ); ?>
    </p>
    <div class="w-full max-w-lg mx-auto mt-8">
        <?php get_search_form(); ?>
    </div>
    <div class="mt-16">
        <h2 class="text-2xl font-bold mb-6"><?php esc_html_e( 'Or check out these popular posts:', 'soheil' ); ?></h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-left">
            <?php
            $query = new WP_Query( array( 'posts_per_page' => 3 ) );
            if ( $query->have_posts() ) :
                while ( $query->have_posts() ) :
                    $query->the_post();
                    ?>
                    <a href="<?php the_permalink(); ?>" class="post-card group block">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'medium', array( 'class' => 'w-full h-32 object-cover' ) ); ?>
                        <?php endif; ?>
                        <div class="p-4">
                            <h3 class="font-bold group-hover:text-[color:var(--accent-1)] transition-colors"><?php the_title(); ?></h3>
                        </div>
                    </a>
                <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
    <div class="mt-12 flex flex-col sm:flex-row justify-center gap-4">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">
            <i data-lucide="home"></i>
            <span><?php esc_html_e( 'Go to Homepage', 'soheil' ); ?></span>
        </a>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-secondary">
            <i data-lucide="mail"></i>
            <span><?php esc_html_e( 'Contact Us', 'soheil' ); ?></span>
        </a>
    </div>
</main>
<?php
get_footer();
?>
