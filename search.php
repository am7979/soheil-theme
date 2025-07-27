<?php
get_header();
global $wp_query;
?>
<main id="primary" class="site-main">
    <section class="py-12" style="background-color: var(--surface);">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div aria-live="polite">
                <h1 class="text-3xl font-bold">
                    <?php
                    printf(
                        esc_html( _n( '%1$s result for "%2$s"', '%1$s results for "%2$s"', $wp_query->found_posts, 'soheil' ) ),
                        number_format_i18n( $wp_query->found_posts ),
                        get_search_query()
                    );
                    ?>
                </h1>
            </div>
            <?php get_search_form(); ?>
        </div>
    </section>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 lg:gap-12">
            <aside class="hidden lg:block lg:col-span-1">
                <div class="sidebar-sticky space-y-8">
                    <div class="sidebar-widget">
                        <h3 class="text-xl font-bold mb-4"><?php esc_html_e( 'Filter Results', 'soheil' ); ?></h3>
                        <form id="search-filter-form" class="space-y-4">
                            <div>
                                <h4 class="font-semibold mb-2"><?php esc_html_e( 'Category', 'soheil' ); ?></h4>
                                <div class="space-y-1">
                                    <?php foreach ( get_categories() as $cat ) : ?>
                                        <label class="flex items-center"><input type="checkbox" name="category[]" value="<?php echo esc_attr( $cat->slug ); ?>" class="mr-2"> <?php echo esc_html( $cat->name ); ?></label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-semibold mb-2"><?php esc_html_e( 'Content Type', 'soheil' ); ?></h4>
                                <div class="space-y-1">
                                    <label class="flex items-center"><input type="checkbox" name="post_type[]" value="post" class="mr-2"> <?php esc_html_e( 'Posts', 'soheil' ); ?></label>
                                    <label class="flex items-center"><input type="checkbox" name="post_type[]" value="page" class="mr-2"> <?php esc_html_e( 'Pages', 'soheil' ); ?></label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </aside>
            <div class="lg:col-span-3">
                <div class="flex justify-between items-center mb-8">
                    <button id="filter-drawer-btn" class="lg:hidden flex items-center gap-2 p-2 px-4 rounded-md border" style="background-color: var(--surface); border-color: var(--border);">
                        <i data-lucide="filter"></i>
                        <span class="font-bold text-sm"><?php esc_html_e( 'Filters', 'soheil' ); ?></span>
                    </button>
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-sm"><?php esc_html_e( 'Sort by:', 'soheil' ); ?></span>
                        <select class="p-2 rounded-md border text-sm" style="background-color: var(--background); border-color: var(--border);">
                            <option><?php esc_html_e( 'Best Match', 'soheil' ); ?></option>
                            <option><?php esc_html_e( 'Newest', 'soheil' ); ?></option>
                            <option><?php esc_html_e( 'Oldest', 'soheil' ); ?></option>
                            <option><?php esc_html_e( 'Most Viewed', 'soheil' ); ?></option>
                        </select>
                    </div>
                </div>
                <div class="space-y-6">
                    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                        <a href="<?php the_permalink(); ?>" class="search-result-item block p-6">
                            <div class="flex gap-6">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'medium', array( 'class' => 'hidden sm:block w-24 h-24 object-cover rounded-md' ) ); ?>
                                <?php else : ?>
                                    <img src="https://placehold.co/96x96/FFB800/111111?text=Post" alt="" class="hidden sm:block w-24 h-24 object-cover rounded-md" />
                                <?php endif; ?>
                                <div>
                                    <h2 class="text-xl font-bold mb-1 group-hover:text-[color:var(--accent-1)] transition-colors"><?php the_title(); ?></h2>
                                    <div class="text-xs mb-2" style="color: var(--text-muted);">
                                        <?php
                                        $cats = get_the_category();
                                        if ( $cats ) {
                                            printf( '<span>' . esc_html__( 'In %s', 'soheil' ) . '</span> &bull; ', '<span style="color: var(--accent-2);">' . esc_html( $cats[0]->name ) . '</span>' );
                                        }
                                        ?>
                                        <span><?php echo get_the_date(); ?></span> &bull;
                                        <span><?php echo soheil_reading_time(); ?></span>
                                    </div>
                                    <p class="text-sm" style="color: var(--text-muted);">
                                        <?php echo wp_trim_words( get_the_excerpt(), 28 ); ?>
                                    </p>
                                </div>
                            </div>
                        </a>
                    <?php endwhile; else : ?>
                        <?php get_template_part( 'template-parts/content', 'none' ); ?>
                    <?php endif; ?>
                </div>
                <nav class="pagination flex justify-center gap-2 mt-12" aria-label="<?php esc_attr_e( 'Pagination', 'soheil' ); ?>">
                    <?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
                </nav>
            </div>
        </div>
    </div>
    <div id="modal-backdrop" class="modal-backdrop"></div>
    <div id="filter-drawer" class="filter-drawer p-4">
        <div class="flex justify-between items-center pb-4 border-b" style="border-color: var(--border);">
            <h3 class="text-xl font-bold"><?php esc_html_e( 'Filter Results', 'soheil' ); ?></h3>
            <button id="filter-drawer-close-btn" class="p-2"><i data-lucide="x"></i></button>
        </div>
        <form id="drawer-filter-form" class="py-4 space-y-6">
            <div>
                <h4 class="font-semibold mb-2"><?php esc_html_e( 'Category', 'soheil' ); ?></h4>
                <div class="space-y-1">
                    <?php foreach ( get_categories() as $cat ) : ?>
                        <label class="flex items-center"><input type="checkbox" name="category[]" value="<?php echo esc_attr( $cat->slug ); ?>" class="mr-2"> <?php echo esc_html( $cat->name ); ?></label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div>
                <h4 class="font-semibold mb-2"><?php esc_html_e( 'Content Type', 'soheil' ); ?></h4>
                <div class="space-y-1">
                    <label class="flex items-center"><input type="checkbox" name="post_type[]" value="post" class="mr-2"> <?php esc_html_e( 'Posts', 'soheil' ); ?></label>
                    <label class="flex items-center"><input type="checkbox" name="post_type[]" value="page" class="mr-2"> <?php esc_html_e( 'Pages', 'soheil' ); ?></label>
                </div>
            </div>
        </form>
    </div>
</main>
<?php get_footer(); ?>
