<?php
get_header();
?>
<main id="primary" class="site-main">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12">
            <div class="lg:col-span-2">
                <nav aria-label="Breadcrumb" class="text-sm mb-4" style="color: var(--text-muted);">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: var(--accent-1);">
                        <?php esc_html_e( 'Home', 'soheil' ); ?>
                    </a> &rsaquo;
                    <span><?php esc_html_e( 'Blog', 'soheil' ); ?></span>
                </nav>
                <header class="mb-8">
                    <h1 class="text-4xl md:text-5xl font-extrabold"><?php esc_html_e( 'From the Blog', 'soheil' ); ?></h1>
                    <p class="mt-4 text-lg" style="color: var(--text-muted);">
                        <?php esc_html_e( 'The latest articles, guides, and resources on modern web development, SEO, and performance.', 'soheil' ); ?>
                    </p>
                </header>
                <div class="flex flex-col sm:flex-row gap-4 justify-between items-center mb-8 p-4 rounded-lg" style="background-color: var(--surface); border: 1px solid var(--border);">
                    <div class="flex items-center gap-2">
                        <i data-lucide="filter"></i>
                        <span class="font-bold"><?php esc_html_e( 'Filter by:', 'soheil' ); ?></span>
                        <select class="p-2 rounded-md border" style="background-color: var(--background); border-color: var(--border);">
                            <option><?php esc_html_e( 'All Categories', 'soheil' ); ?></option>
                        </select>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="arrow-up-down"></i>
                        <span class="font-bold"><?php esc_html_e( 'Sort by:', 'soheil' ); ?></span>
                        <select class="p-2 rounded-md border" style="background-color: var(--background); border-color: var(--border);">
                            <option><?php esc_html_e( 'Newest', 'soheil' ); ?></option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                        <a href="<?php the_permalink(); ?>" class="post-card group block">
                            <div class="relative">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto aspect-[16/9] object-cover' ) ); ?>
                                <?php else : ?>
                                    <img src="https://placehold.co/600x338/FFB800/111111?text=Post" alt="<?php the_title_attribute(); ?>" class="w-full h-auto aspect-[16/9] object-cover" />
                                <?php endif; ?>
                                <?php $cats = get_the_category(); if ( $cats ) : ?>
                                    <div class="post-card-category"><?php echo esc_html( $cats[0]->name ); ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="p-6">
                                <h2 class="post-card-title text-xl font-bold mb-2 group-hover:text-[color:var(--accent-1)] transition-colors"><?php the_title(); ?></h2>
                                <p class="post-card-excerpt text-sm mb-4" style="color: var(--text-muted);">
                                    <?php echo wp_trim_words( get_the_excerpt(), 30 ); ?>
                                </p>
                                <div class="flex justify-between items-center text-xs" style="color: var(--text-muted);">
                                    <span><?php printf( esc_html__( 'By %1$s • %2$s', 'soheil' ), get_the_author(), soheil_reading_time() ); ?></span>
                                </div>
                            </div>
                        </a>
                    <?php endwhile; else : ?>
                        <?php get_template_part( 'template-parts/content', 'none' ); ?>
                    <?php endif; ?>
                </div>
                <nav class="pagination flex justify-center gap-2 mt-12" aria-label="Pagination">
                    <?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
                </nav>
                <div class="mt-16 p-8 rounded-lg" style="background-color: var(--surface); border: 1px solid var(--border);">
                    <h2 class="text-2xl font-bold mb-4"><?php esc_html_e( 'More About Our Blog', 'soheil' ); ?></h2>
                    <div class="prose dark:prose-invert max-w-none" style="color: var(--text-muted);">
                        <p><?php esc_html_e( 'This is where you can add custom, SEO-rich content to provide more context for the blog index or category archive page. This text block helps establish topical authority and can answer common questions related to the category.', 'soheil' ); ?></p>
                        <p><?php esc_html_e( 'You can include headings, lists, and even FAQ blocks here to capture long-tail keywords and provide additional value to users who scroll to the bottom of the page.', 'soheil' ); ?></p>
                    </div>
                </div>
            </div>
            <aside class="lg:col-span-1">
                <div class="sidebar-sticky space-y-8">
                    <div class="sidebar-widget">
                        <h3 class="text-xl font-bold mb-4"><?php esc_html_e( 'Ad', 'soheil' ); ?></h3>
                        <div class="w-full h-64 rounded-lg flex items-center justify-center" style="background-color: var(--background);">
                            <span style="color: var(--text-muted);">Ad Banner 300x250</span>
                        </div>
                    </div>
                    <div class="sidebar-widget">
                        <h3 class="text-xl font-bold mb-4"><?php esc_html_e( 'Categories', 'soheil' ); ?></h3>
                        <ul class="space-y-2">
                            <?php wp_list_categories( array( 'title_li' => '', 'show_count' => true ) ); ?>
                        </ul>
                    </div>
                    <div class="sidebar-widget">
                        <h3 class="text-xl font-bold mb-4"><?php esc_html_e( 'Popular Posts', 'soheil' ); ?></h3>
                        <ul class="space-y-4">
                            <?php
                            $popular = new WP_Query( array(
                                'posts_per_page' => 2,
                                'orderby'        => 'comment_count',
                                'order'          => 'DESC',
                            ) );
                            if ( $popular->have_posts() ) :
                                while ( $popular->have_posts() ) : $popular->the_post();
                                    ?>
                                    <li class="flex items-start gap-4">
                                        <?php if ( has_post_thumbnail() ) : ?>
                                            <?php the_post_thumbnail( array(80,80), array( 'class' => 'w-16 h-16 object-cover rounded-md' ) ); ?>
                                        <?php else : ?>
                                            <img src="https://placehold.co/80x80/FFB800/111111?text=" alt="" class="w-16 h-16 object-cover rounded-md" />
                                        <?php endif; ?>
                                        <a href="<?php the_permalink(); ?>" class="font-semibold text-sm hover:text-[color:var(--accent-1)]"><?php the_title(); ?></a>
                                    </li>
                                    <?php
                                endwhile;
                                wp_reset_postdata();
                            endif;
                            ?>
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>
<?php
get_footer();
?>
