<?php
get_header();
?>
<main id="primary" class="site-main">
    <section class="lp-section overflow-hidden">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="text-center lg:text-left">
                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
                    <?php esc_html_e( 'Master Modern', 'soheil' ); ?>
                    <span class="gradient-underline"><?php esc_html_e( 'Web Development & SEO', 'soheil' ); ?></span>
                </h1>
                <p class="mt-4 text-lg md:text-xl max-w-xl mx-auto lg:mx-0" style="color: var(--text-muted);">
                    <?php esc_html_e( 'High-quality tutorials, in-depth articles, and practical courses to help you build faster, smarter, and rank higher.', 'soheil' ); ?>
                </p>
                <div class="mt-8 flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                    <a href="#" class="btn btn-primary"><?php esc_html_e( 'Explore Courses', 'soheil' ); ?></a>
                    <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="btn btn-secondary"><?php esc_html_e( 'Read Latest Articles', 'soheil' ); ?></a>
                </div>
            </div>
            <div class="flex justify-center">
                <img src="https://placehold.co/600x600/161b22/FFFFFF?text=Hero+Image" alt="<?php esc_attr_e( 'Hero Illustration', 'soheil' ); ?>" class="rounded-2xl shadow-2xl w-full max-w-md" />
            </div>
        </div>
    </section>

    <section class="py-8" style="background-color: var(--surface);">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-center items-center gap-8 sm:gap-16" id="trust-bar">
            <div class="trust-badge flex items-center gap-3">
                <i data-lucide="star" class="w-8 h-8" style="color: var(--primary);"></i>
                <div><div class="font-bold text-lg"><?php esc_html_e( '4.9 Star Rating', 'soheil' ); ?></div><p class="text-sm" style="color: var(--text-muted);"><?php esc_html_e( 'Based on 500+ reviews', 'soheil' ); ?></p></div>
            </div>
            <div class="trust-badge flex items-center gap-3">
                <i data-lucide="youtube" class="w-8 h-8" style="color: var(--accent-1);"></i>
                <div><div class="font-bold text-lg"><?php esc_html_e( '25K+ Subscribers', 'soheil' ); ?></div><p class="text-sm" style="color: var(--text-muted);"><?php esc_html_e( 'On our YouTube channel', 'soheil' ); ?></p></div>
            </div>
            <div class="trust-badge flex items-center gap-3">
                <i data-lucide="users" class="w-8 h-8" style="color: var(--accent-2);"></i>
                <div><div class="font-bold text-lg"><?php esc_html_e( '5K+ Students', 'soheil' ); ?></div><p class="text-sm" style="color: var(--text-muted);"><?php esc_html_e( 'Enrolled in our courses', 'soheil' ); ?></p></div>
            </div>
        </div>
    </section>

    <section class="lp-section">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl md:text-4xl font-extrabold"><?php esc_html_e( 'Latest Articles', 'soheil' ); ?></h2>
                <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="btn btn-secondary hidden sm:inline-flex"><?php esc_html_e( 'View All', 'soheil' ); ?></a>
            </div>
            <div class="scroll-carousel -mx-4 px-4">
                <?php
                $latest = new WP_Query( array( 'posts_per_page' => 4 ) );
                if ( $latest->have_posts() ) :
                    while ( $latest->have_posts() ) : $latest->the_post(); ?>
                        <div class="carousel-item pr-4">
                            <a href="<?php the_permalink(); ?>" class="block bg-[color:var(--surface)] rounded-lg shadow-md overflow-hidden h-full">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-40 object-cover' ) ); ?>
                                <?php else : ?>
                                    <img src="https://placehold.co/600x338/FFB800/111111?text=Post" alt="" class="w-full h-40 object-cover" />
                                <?php endif; ?>
                                <div class="p-4">
                                    <?php $cats = get_the_category(); if ( $cats ) : ?>
                                        <span class="text-xs font-bold uppercase" style="color: var(--accent-1);"><?php echo esc_html( $cats[0]->name ); ?></span>
                                    <?php endif; ?>
                                    <h3 class="font-bold mt-1"><?php the_title(); ?></h3>
                                    <p class="text-xs mt-2" style="color: var(--text-muted);">
                                        <?php echo esc_html( soheil_reading_time() ); ?>
                                    </p>
                                </div>
                            </a>
                        </div>
                    <?php endwhile; wp_reset_postdata(); endif; ?>
            </div>
        </div>
    </section>

    <section class="lp-section">
        <div class="max-w-4xl mx-auto">
            <div class="prose dark:prose-invert max-w-none" style="color: var(--text-muted);">
                <h2><?php esc_html_e( 'Learn Web Development and SEO the Right Way', 'soheil' ); ?></h2>
                <p><?php esc_html_e( 'This is the SEO rich text block. Here, you can elaborate on your mission, the topics you cover, and why your approach is unique. This content is crucial for ranking on high-value, broad keywords like "learn web development" or "SEO tutorials". Use H2 and H3 tags to structure your content logically and include internal links to your main categories or important articles.', 'soheil' ); ?></p>
            </div>
            <div class="mt-8">
                <details class="faq-item">
                    <summary><span><?php esc_html_e( 'What topics do you cover?', 'soheil' ); ?></span><i data-lucide="chevron-down" class="faq-icon"></i></summary>
                    <div class="faq-answer"><div class="faq-answer-content"><p><?php esc_html_e( 'We focus on modern JavaScript, performance optimization, and practical SEO strategies.', 'soheil' ); ?></p></div></div>
                </details>
                <details class="faq-item">
                    <summary><span><?php esc_html_e( 'Who are the courses for?', 'soheil' ); ?></span><i data-lucide="chevron-down" class="faq-icon"></i></summary>
                    <div class="faq-answer"><div class="faq-answer-content"><p><?php esc_html_e( 'Our courses are designed for developers of all levels, from beginners looking to build a strong foundation to experienced pros wanting to stay on the cutting edge.', 'soheil' ); ?></p></div></div>
                </details>
            </div>
        </div>
    </section>

    <section class="lp-section">
        <div class="max-w-7xl mx-auto p-8 md:p-12 rounded-lg text-center" style="background: linear-gradient(90deg, var(--accent-1), var(--accent-3));">
            <h2 class="text-3xl md:text-4xl font-extrabold text-white"><?php esc_html_e( 'Join Thousands of Developers', 'soheil' ); ?></h2>
            <p class="mt-4 text-lg max-w-2xl mx-auto text-white/80"><?php esc_html_e( 'Subscribe to get our best content delivered straight to your inbox.', 'soheil' ); ?></p>
            <a href="#" class="btn mt-8" style="background-color: white; color: var(--text-primary);">
                <?php esc_html_e( 'Subscribe Now', 'soheil' ); ?>
            </a>
        </div>
    </section>
</main>
<?php get_footer(); ?>
