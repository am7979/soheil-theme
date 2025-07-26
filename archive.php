<?php
get_header();
$term   = get_queried_object();
$color  = get_term_meta( $term->term_id, 'color', true );
$color  = $color ? $color : 'var(--accent-2)';
$cover  = get_term_meta( $term->term_id, 'image', true );
?>
<main id="primary" class="site-main" style="--category-accent: <?php echo esc_attr( $color ); ?>;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <?php if ( is_category() ) : ?>
            <section class="category-hero mb-12" style="background-image: url('<?php echo $cover ? esc_url( $cover ) : 'https://placehold.co/1200x400/00D6EF/FFFFFF?text=Category+Cover'; ?>');">
                <div class="relative p-8 md:p-16 text-center">
                    <nav aria-label="Breadcrumb" class="text-sm mb-4 text-white/80">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white"><?php esc_html_e( 'Home', 'soheil' ); ?></a> &rsaquo;
                        <span><?php echo esc_html( get_taxonomy( 'category' )->labels->singular_name ); ?></span> &rsaquo;
                        <span class="font-bold"><?php single_cat_title(); ?></span>
                    </nav>
                    <h1 class="text-4xl md:text-6xl font-extrabold" style="font-weight: 800;">
                        <?php single_cat_title(); ?>
                    </h1>
                    <?php if ( category_description() ) : ?>
                        <p class="mt-4 text-lg max-w-2xl mx-auto text-white/90"><?php echo category_description(); ?></p>
                    <?php endif; ?>
                </div>
            </section>
        <?php else : ?>
            <nav aria-label="Breadcrumb" class="text-sm mb-4" style="color: var(--text-muted);">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: var(--accent-1);" ><?php esc_html_e( 'Home', 'soheil' ); ?></a> &rsaquo;
                <span><?php echo esc_html( get_taxonomy( 'post_tag' )->labels->singular_name ); ?></span> &rsaquo;
                <span class="font-bold"><?php single_tag_title(); ?></span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-8" style="font-weight: 800;">
                <?php printf( esc_html__( 'Posts tagged "%s"', 'soheil' ), single_tag_title( '', false ) ); ?>
            </h1>
        <?php endif; ?>
        <div class="flex flex-col sm:flex-row gap-4 justify-between items-center mb-8 p-4 rounded-lg" style="background-color: var(--surface); border: 1px solid var(--border);">
            <div class="flex items-center gap-2">
                <i data-lucide="filter"></i>
                <span class="font-bold"><?php esc_html_e( 'Filter by Tag:', 'soheil' ); ?></span>
                <select class="p-2 rounded-md border" style="background-color: var(--background); border-color: var(--border);">
                    <option><?php esc_html_e( 'All Tags', 'soheil' ); ?></option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <i data-lucide="arrow-up-down"></i>
                <span class="font-bold"><?php esc_html_e( 'Sort by:', 'soheil' ); ?></span>
                <select class="p-2 rounded-md border" style="background-color: var(--background); border-color: var(--border);">
                    <option><?php esc_html_e( 'Newest', 'soheil' ); ?></option>
                    <option><?php esc_html_e( 'Most Viewed', 'soheil' ); ?></option>
                    <option><?php esc_html_e( 'Most Liked', 'soheil' ); ?></option>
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
            <h2 class="text-2xl font-bold mb-4">
                <?php printf( esc_html__( 'More About %s', 'soheil' ), esc_html( $term->name ) ); ?>
            </h2>
            <div class="prose dark:prose-invert max-w-none" style="color: var(--text-muted);">
                <p><?php esc_html_e( 'This is where you can add custom, SEO-rich content to provide more context for the archive page.', 'soheil' ); ?></p>
                <p><?php esc_html_e( 'You can include headings, lists, and even FAQ blocks here to capture long-tail keywords and provide additional value to users who scroll to the bottom of the page.', 'soheil' ); ?></p>
            </div>
        </div>
    </div>
</main>
<?php
get_footer();
