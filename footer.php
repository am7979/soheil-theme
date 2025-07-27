<footer class="global-footer py-12">
    <div class="container">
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
        <?php endif; ?>
        <nav class="mt-8">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'footer',
                'menu_class'     => 'footer-menu flex gap-4',
                'container'      => false,
                'fallback_cb'    => false,
            ) );
            ?>
        </nav>
    </div>
</footer>
<?php get_template_part( 'template-parts/popup' ); ?>
<a href="#" id="back-to-top" class="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'soheil' ); ?>">
    <i data-lucide="chevron-up"></i>
</a>
<?php wp_footer(); ?>
</body>
</html>
