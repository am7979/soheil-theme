<?php
get_header();
$author = get_queried_object();
?>
<main id="primary" class="site-main">
    <section class="author-hero h-48 md:h-64" style="background-image: url('https://placehold.co/1920x400/161b22/FFFFFF?text=Cover+Image');"></section>
    <section class="px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto -mt-16 md:-mt-20">
            <div class="flex flex-col md:flex-row items-center md:items-end gap-4 md:gap-8">
                <?php echo get_avatar( $author->ID, 164, '', esc_attr( $author->display_name ), array( 'class' => 'author-avatar w-32 h-32 md:w-40 md:h-40 rounded-full object-cover' ) ); ?>
                <div class="flex-grow text-center md:text-left">
                    <h1 class="text-3xl md:text-4xl font-extrabold" style="font-weight: 800;">
                        <?php echo esc_html( $author->display_name ); ?>
                    </h1>
                    <?php if ( $bio = get_the_author_meta( 'description', $author->ID ) ) : ?>
                        <p class="text-lg" style="color: var(--text-muted);">
                            <?php echo esc_html( $bio ); ?>
                        </p>
                    <?php endif; ?>
                </div>
                <?php if ( $yt = get_the_author_meta( 'youtube', $author->ID ) ) : ?>
                    <a href="<?php echo esc_url( $yt ); ?>" class="btn shrink-0 w-full md:w-auto" style="background-color: var(--author-accent); color: white;">
                        <i data-lucide="youtube"></i>
                        <span><?php esc_html_e( 'Subscribe on YouTube', 'soheil' ); ?></span>
                    </a>
                <?php endif; ?>
            </div>
            <div class="mt-8 p-6 rounded-lg" style="background-color: var(--surface);">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-2">
                        <h2 class="text-xl font-bold mb-2"><?php esc_html_e( 'About Me', 'soheil' ); ?></h2>
                        <?php if ( $bio ) : ?>
                            <p class="text-sm mb-4" style="color: var(--text-muted);">
                                <?php echo esc_html( $bio ); ?>
                            </p>
                        <?php endif; ?>
                        <div class="flex items-center gap-4">
                            <?php if ( $twitter = get_the_author_meta( 'twitter', $author->ID ) ) : ?>
                                <a href="<?php echo esc_url( $twitter ); ?>" aria-label="Twitter" style="color: var(--text-muted);"><i data-lucide="twitter"></i></a>
                            <?php endif; ?>
                            <?php if ( $linkedin = get_the_author_meta( 'linkedin', $author->ID ) ) : ?>
                                <a href="<?php echo esc_url( $linkedin ); ?>" aria-label="LinkedIn" style="color: var(--text-muted);"><i data-lucide="linkedin"></i></a>
                            <?php endif; ?>
                            <?php if ( $github = get_the_author_meta( 'github', $author->ID ) ) : ?>
                                <a href="<?php echo esc_url( $github ); ?>" aria-label="GitHub" style="color: var(--text-muted);"><i data-lucide="github"></i></a>
                            <?php endif; ?>
                            <?php if ( $website = get_the_author_meta( 'url', $author->ID ) ) : ?>
                                <a href="<?php echo esc_url( $website ); ?>" aria-label="Website" style="color: var(--text-muted);"><i data-lucide="globe"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold mb-2"><?php esc_html_e( 'My Stats', 'soheil' ); ?></h2>
                        <div class="space-y-2">
                            <div class="flex items-center gap-3 text-sm">
                                <i data-lucide="file-text" class="w-5 h-5" style="color: var(--author-accent);"></i>
                                <div>
                                    <span class="font-bold"><?php echo count_user_posts( $author->ID ); ?></span>
                                    <span style="color: var(--text-muted);">
                                        <?php esc_html_e( 'Posts Published', 'soheil' ); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                <i data-lucide="eye" class="w-5 h-5" style="color: var(--author-accent);"></i>
                                <div>
                                    <span class="font-bold">1.2M</span>
                                    <span style="color: var(--text-muted);">
                                        <?php esc_html_e( 'Total Views', 'soheil' ); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                <i data-lucide="clock" class="w-5 h-5" style="color: var(--author-accent);"></i>
                                <div>
                                    <span class="font-bold">7 min</span>
                                    <span style="color: var(--text-muted);">
                                        <?php esc_html_e( 'Avg. Read Time', 'soheil' ); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="px-4 sm:px-6 lg:px-8 py-12">
        <div class="max-w-5xl mx-auto">
            <h2 class="text-3xl font-extrabold mb-8">
                <?php printf( esc_html__( 'Articles by %s', 'soheil' ), esc_html( $author->display_name ) ); ?>
            </h2>
            <div class="flex flex-col sm:flex-row gap-4 justify-between items-center mb-8 p-4 rounded-lg" style="background-color: var(--surface); border: 1px solid var(--border);">
                <div class="flex items-center gap-2">
                    <i data-lucide="filter"></i>
                    <span class="font-bold"><?php esc_html_e( 'Filter by Category:', 'soheil' ); ?></span>
                    <select class="p-2 rounded-md border" style="background-color: var(--background); border-color: var(--border);">
                        <option><?php esc_html_e( 'All Categories', 'soheil' ); ?></option>
                        <option>SEO</option>
                        <option>JavaScript</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <i data-lucide="arrow-up-down"></i>
                    <span class="font-bold"><?php esc_html_e( 'Sort by:', 'soheil' ); ?></span>
                    <select class="p-2 rounded-md border" style="background-color: var(--background); border-color: var(--border);">
                        <option><?php esc_html_e( 'Newest', 'soheil' ); ?></option>
                        <option><?php esc_html_e( 'Most Popular', 'soheil' ); ?></option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                    <a href="<?php the_permalink(); ?>" class="post-card group block">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'medium', array( 'class' => 'w-full h-auto aspect-[16/9] object-cover' ) ); ?>
                        <?php else : ?>
                            <img src="https://placehold.co/600x338/FFB800/111111?text=Post" alt="Post" class="w-full h-auto aspect-[16/9] object-cover" />
                        <?php endif; ?>
                        <div class="p-6">
                            <h3 class="post-card-title text-xl font-bold mb-2 group-hover:text-[color:var(--accent-1)] transition-colors">
                                <?php the_title(); ?>
                            </h3>
                            <div class="text-xs" style="color: var(--text-muted);">
                                <span><?php echo get_the_date(); ?> &bull; <?php echo esc_html( soheil_reading_time() ); ?></span>
                            </div>
                        </div>
                    </a>
                <?php endwhile; endif; ?>
            </div>
            <nav class="pagination flex justify-center gap-2 mt-12" aria-label="Pagination">
                <?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
            </nav>
            <div class="mt-16 p-8 rounded-lg" style="background-color: var(--surface); border: 1px solid var(--border);">
                <h2 class="text-2xl font-bold mb-4">
                    <?php printf( esc_html__( 'More About %s', 'soheil' ), esc_html( $author->display_name ) ); ?>
                </h2>
                <div class="prose dark:prose-invert max-w-none" style="color: var(--text-muted);">
                    <p><?php esc_html_e( "This is the optional SEO text block where the author can provide more context about their expertise, the topics they cover, and why readers should follow their work. It's great for long-tail keywords.", 'soheil' ); ?></p>
                </div>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
?>
