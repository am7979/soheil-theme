<footer class="global-footer py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="youtube-cta rounded-lg mb-12 p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-6" style="background-color: var(--primary);">
            <div class="flex items-center gap-3 text-white text-xl font-bold">
                <i data-lucide="youtube"></i>
                <span><?php esc_html_e( 'Subscribe to our YouTube Channel', 'soheil' ); ?></span>
            </div>
            <a href="https://www.youtube.com/channel/CHANNEL_ID?sub_confirmation=1" target="_blank" rel="noopener" class="subscribe-btn px-6 py-3 rounded-md font-bold" style="background-color: var(--text-primary); color: var(--background);">
                <?php esc_html_e( 'Subscribe', 'soheil' ); ?>
            </a>
        </div>
        <?php if ( is_active_sidebar( 'footer-widget-area' ) ) : ?>
            <div class="footer-widgets grid grid-cols-1 md:grid-cols-4 gap-8">
                <?php dynamic_sidebar( 'footer-widget-area' ); ?>
            </div>
        <?php else : ?>
            <div class="footer-widgets grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?>
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Homepage', 'soheil' ); ?>" class="mb-4 inline-block">
                            <svg width="120" height="32" viewBox="0 0 120 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="32" height="32" rx="8" fill="var(--primary)"/>
                                <text x="42" y="22" font-family="Vazirmatn, sans-serif" font-size="16" font-weight="800" fill="var(--text-primary)"><?php esc_html_e( 'YourLogo', 'soheil' ); ?></text>
                            </svg>
                        </a>
                    <?php } ?>
                    <p class="text-sm" style="color: var(--text-muted);">
                        <?php esc_html_e( 'A blog about modern web development, SEO, and performance.', 'soheil' ); ?>
                    </p>
                </div>
                <div class="md:hidden">
                    <details class="footer-accordion py-2 border-b" style="border-color: var(--border);">
                        <summary class="flex justify-between items-center"><span><?php esc_html_e( 'Categories', 'soheil' ); ?></span><i data-lucide="chevron-down" class="footer-accordion-icon"></i></summary>
                        <ul class="mt-4 space-y-2">
                            <li><a href="#" class="text-sm" style="color: var(--text-muted);"><?php esc_html_e( 'SEO', 'soheil' ); ?></a></li>
                            <li><a href="#" class="text-sm" style="color: var(--text-muted);"><?php esc_html_e( 'JavaScript', 'soheil' ); ?></a></li>
                        </ul>
                    </details>
                    <details class="footer-accordion py-2 border-b" style="border-color: var(--border);">
                        <summary class="flex justify-between items-center"><span><?php esc_html_e( 'Company', 'soheil' ); ?></span><i data-lucide="chevron-down" class="footer-accordion-icon"></i></summary>
                        <ul class="mt-4 space-y-2">
                            <li><a href="#" class="text-sm" style="color: var(--text-muted);"><?php esc_html_e( 'About', 'soheil' ); ?></a></li>
                            <li><a href="#" class="text-sm" style="color: var(--text-muted);"><?php esc_html_e( 'Contact', 'soheil' ); ?></a></li>
                        </ul>
                    </details>
                </div>
                <div class="hidden md:block">
                    <h4 class="font-bold mb-4"><?php esc_html_e( 'Categories', 'soheil' ); ?></h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-sm" style="color: var(--text-muted);"><?php esc_html_e( 'SEO', 'soheil' ); ?></a></li>
                        <li><a href="#" class="text-sm" style="color: var(--text-muted);"><?php esc_html_e( 'JavaScript', 'soheil' ); ?></a></li>
                        <li><a href="#" class="text-sm" style="color: var(--text-muted);"><?php esc_html_e( 'Performance', 'soheil' ); ?></a></li>
                    </ul>
                </div>
                <div class="hidden md:block">
                    <h4 class="font-bold mb-4"><?php esc_html_e( 'Company', 'soheil' ); ?></h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-sm" style="color: var(--text-muted);"><?php esc_html_e( 'About', 'soheil' ); ?></a></li>
                        <li><a href="#" class="text-sm" style="color: var(--text-muted);"><?php esc_html_e( 'Contact', 'soheil' ); ?></a></li>
                        <li><a href="#" class="text-sm" style="color: var(--text-muted);"><?php esc_html_e( 'Resources', 'soheil' ); ?></a></li>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
        <nav class="mt-8">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'footer',
                'menu_class'     => 'footer-menu flex gap-4',
                'container'      => false,
                'fallback_cb'    => 'soheil_menu_fallback',
            ) );
            ?>
        </nav>
        <div class="mt-12 pt-8 border-t flex flex-col md:flex-row justify-between items-center gap-4" style="border-color: var(--border);">
            <div class="text-sm text-center md:text-left" style="color: var(--text-muted);">
                <span>&copy; <?php echo date_i18n( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'soheil' ); ?></span>
                <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" class="ml-4"><?php esc_html_e( 'Privacy Policy', 'soheil' ); ?></a>
                <a href="<?php echo esc_url( home_url( '/terms-conditions/' ) ); ?>" class="ml-4"><?php esc_html_e( 'Terms of Service', 'soheil' ); ?></a>
            </div>
            <div class="flex space-x-4">
                <a href="#" aria-label="Twitter"><i data-lucide="twitter"></i></a>
                <a href="#" aria-label="LinkedIn"><i data-lucide="linkedin"></i></a>
                <a href="#" aria-label="GitHub"><i data-lucide="github"></i></a>
            </div>
        </div>
    </div>
</footer>
<?php get_template_part( 'template-parts/popup' ); ?>
<a href="#" id="back-to-top" class="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'soheil' ); ?>">
    <i data-lucide="chevron-up"></i>
</a>
<?php wp_footer(); ?>
</body>
</html>
