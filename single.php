<?php
/**
 * Single post template built from template-parts/html/single.html
 *
 * @package Soheil
 */

get_header();
?>

<div id="reading-progress-bar"></div>

<main id="primary" class="site-main article-container mt-16">
    <?php
    while ( have_posts() ) :
        the_post();
    ?>

    <aside class="share-rail hidden xl:flex flex-col space-y-2">
        <a class="w-10 h-10 flex items-center justify-center rounded-full" style="background-color: var(--surface); border: 1px solid var(--border);" href="https://twitter.com/share?url=<?php echo urlencode( get_permalink() ); ?>" target="_blank" rel="nofollow"><i data-lucide="twitter"></i></a>
        <a class="w-10 h-10 flex items-center justify-center rounded-full" style="background-color: var(--surface); border: 1px solid var(--border);" href="https://www.linkedin.com/shareArticle?url=<?php echo urlencode( get_permalink() ); ?>" target="_blank" rel="nofollow"><i data-lucide="linkedin"></i></a>
        <div class="relative">
            <button id="copy-link-btn" class="w-10 h-10 flex items-center justify-center rounded-full" style="background-color: var(--surface); border: 1px solid var(--border);"><i data-lucide="link"></i></button>
            <div id="copy-tooltip" class="copy-tooltip"><?php esc_html_e( 'Copied!', 'soheil' ); ?></div>
        </div>
    </aside>

    <div class="article-main-content">
        <header class="article-header">
            <nav aria-label="Breadcrumb" class="text-sm mb-4" style="color: var(--text-muted);">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: var(--accent-1);">
                    <?php esc_html_e( 'Home', 'soheil' ); ?>
                </a>
                &rsaquo;
                <?php the_category( ', ' ); ?>
            </nav>

            <?php the_title( '<h1 class="text-3xl md:text-4xl font-extrabold my-4">', '</h1>' ); ?>

            <div class="flex flex-col lg:flex-row lg:items-center gap-y-2 gap-x-4 text-sm mt-4 mb-6" style="color: var(--text-muted);">
                <div class="flex items-center flex-wrap gap-x-4 gap-y-2">
                    <div class="flex items-center gap-2 shrink-0">
                        <?php echo get_avatar( get_the_author_meta( 'ID' ), 32, '', '', array( 'class' => 'w-8 h-8 rounded-full' ) ); ?>
                        <span><?php printf( __( 'By %s', 'soheil' ), '<a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '" class="font-semibold" style="color: var(--accent-1);">' . esc_html( get_the_author() ) . '</a>' ); ?></span>
                    </div>
                    <span class="hidden md:block">&bull;</span>
                    <span><?php echo get_the_date(); ?></span>
                </div>
                <div class="flex items-center flex-wrap gap-x-4 gap-y-2">
                    <span class="hidden lg:block">&bull;</span>
                    <span><?php echo esc_html( soheil_reading_time() ); ?></span>
                </div>
            </div>

            <?php if ( has_post_thumbnail() ) : ?>
                <figure>
                    <?php the_post_thumbnail( 'full', array( 'class' => 'w-full h-auto rounded-lg object-cover' ) ); ?>
                    <?php
                        $caption = get_post( get_post_thumbnail_id() )->post_excerpt;
                        if ( $caption ) :
                    ?>
                        <figcaption class="text-center text-sm mt-2" style="color: var(--text-muted);">
                            <?php echo esc_html( $caption ); ?>
                        </figcaption>
                    <?php endif; ?>
                </figure>
            <?php endif; ?>
        </header>

        <aside class="desktop-toc hidden xl:block my-8 p-6 rounded-lg" style="background-color: var(--surface);">
            <h4 class="text-sm font-bold mb-3 uppercase tracking-wider" style="color: var(--text-muted);">
                <?php esc_html_e( 'In this article', 'soheil' ); ?>
            </h4>
            <nav id="desktop-toc-nav"></nav>
        </aside>

        <div class="entry-content content-body">
            <?php the_content(); ?>
        </div>

        <nav class="mt-12 flex justify-between" aria-label="Post">
            <div><?php previous_post_link( '%link', esc_html__( '&larr; Previous Post', 'soheil' ) ); ?></div>
            <div><?php next_post_link( '%link', esc_html__( 'Next Post &rarr;', 'soheil' ) ); ?></div>
        </nav>

        <?php
        $related = new WP_Query(
            array(
                'posts_per_page' => 3,
                'post__not_in'   => array( get_the_ID() ),
                'category__in'   => wp_get_post_categories( get_the_ID() ),
            )
        );
        if ( $related->have_posts() ) :
        ?>
        <section class="mt-12">
            <h2 class="text-2xl md:text-3xl font-extrabold mt-12 mb-6">
                <?php esc_html_e( 'You Might Also Like', 'soheil' ); ?>
            </h2>
            <div class="related-posts-carousel xl:hidden">
                <?php
                while ( $related->have_posts() ) :
                    $related->the_post();
                ?>
                <div class="related-post-card">
                    <a href="<?php the_permalink(); ?>" class="block">
                        <?php
                        if ( has_post_thumbnail() ) {
                            the_post_thumbnail( 'medium', array( 'class' => 'w-full h-32 object-cover rounded-lg' ) );
                        } else {
                            echo '<img src="https://placehold.co/400x200/00D6EF/111111?text=Post" class="w-full h-32 object-cover rounded-lg" alt="">';
                        }
                        ?>
                        <h3 class="text-md font-semibold mt-2"><?php the_title(); ?></h3>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
            <div class="related-posts-grid hidden xl:grid">
                <?php
                rewind_posts();
                while ( $related->have_posts() ) :
                    $related->the_post();
                ?>
                <div class="related-post-card">
                    <a href="<?php the_permalink(); ?>" class="block">
                        <?php
                        if ( has_post_thumbnail() ) {
                            the_post_thumbnail( 'medium', array( 'class' => 'w-full h-40 object-cover rounded-lg' ) );
                        } else {
                            echo '<img src="https://placehold.co/400x200/00D6EF/111111?text=Post" class="w-full h-40 object-cover rounded-lg" alt="">';
                        }
                        ?>
                        <h3 class="text-lg font-semibold mt-2"><?php the_title(); ?></h3>
                    </a>
                </div>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </section>
        <?php endif; ?>

        <?php
        if ( comments_open() || get_comments_number() ) :
            comments_template();
        endif;
        ?>
    </div>

    <aside class="article-sidebar hidden xl:block">
        <div class="widget space-y-4">
            <div>
                <h4 class="text-lg md:text-xl font-extrabold mb-2"><?php esc_html_e( 'Search', 'soheil' ); ?></h4>
                <input type="search" placeholder="<?php esc_attr_e( 'Search articles...', 'soheil' ); ?>" class="form-input w-full p-2 rounded-lg" style="background-color: var(--surface);" />
            </div>
            <div>
                <h4 class="text-lg md:text-xl font-extrabold mb-2"><?php esc_html_e( 'Ad', 'soheil' ); ?></h4>
                <div class="w-full h-64 rounded-lg flex items-center justify-center" style="background-color: var(--surface);">
                    <span style="color: var(--text-muted);"><?php esc_html_e( 'Ad Banner 300x250', 'soheil' ); ?></span>
                </div>
            </div>
        </div>
    </aside>

    <?php endwhile; ?>
</main>

<?php
get_footer();
