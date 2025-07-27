<?php
/*
 * Template Name: Landing Page
 */
get_header();
?>
<main id="primary" class="site-main">
    <section class="lp-section text-center bg-cover bg-center text-white" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://placehold.co/1920x1080/161b22/FFFFFF?text=Hero+BG');">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-4xl md:text-6xl font-extrabold"><?php esc_html_e( 'Build Your Next Project Faster', 'soheil' ); ?></h1>
            <p class="mt-4 text-lg md:text-xl text-white/80"><?php esc_html_e( 'A versatile, block-based page template that powers all your static and marketing pages with ease.', 'soheil' ); ?></p>
            <div class="mt-8 flex flex-col sm:flex-row justify-center gap-4">
                <a href="#" class="btn btn-primary"><?php esc_html_e( 'Get Started Now', 'soheil' ); ?></a>
                <a href="#" class="btn" style="background-color: var(--surface); color: var(--text-primary);"><?php esc_html_e( 'Learn More', 'soheil' ); ?></a>
            </div>
        </div>
    </section>

    <section class="lp-section">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-extrabold"><?php esc_html_e( 'Everything You Need', 'soheil' ); ?></h2>
                <p class="mt-4 text-lg max-w-2xl mx-auto" style="color: var(--text-muted);">
                    <?php esc_html_e( 'A library of pre-styled blocks to build any page you can imagine.', 'soheil' ); ?>
                </p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <i data-lucide="layout-template" class="w-12 h-12 mx-auto mb-4" style="color: var(--accent-1);"></i>
                    <h3 class="text-xl font-bold"><?php esc_html_e( 'Responsive Blocks', 'soheil' ); ?></h3>
                    <p class="mt-2 text-sm" style="color: var(--text-muted);">
                        <?php esc_html_e( 'All components are mobile-first and scale perfectly to any screen size.', 'soheil' ); ?>
                    </p>
                </div>
                <div class="text-center p-6">
                    <i data-lucide="palette" class="w-12 h-12 mx-auto mb-4" style="color: var(--accent-2);"></i>
                    <h3 class="text-xl font-bold"><?php esc_html_e( 'Themeable', 'soheil' ); ?></h3>
                    <p class="mt-2 text-sm" style="color: var(--text-muted);">
                        <?php esc_html_e( 'Easily switch between light and dark modes with a single click.', 'soheil' ); ?>
                    </p>
                </div>
                <div class="text-center p-6">
                    <i data-lucide="zap" class="w-12 h-12 mx-auto mb-4" style="color: var(--accent-3);"></i>
                    <h3 class="text-xl font-bold"><?php esc_html_e( 'Lightning Fast', 'soheil' ); ?></h3>
                    <p class="mt-2 text-sm" style="color: var(--text-muted);">
                        <?php esc_html_e( 'Optimized for performance with lazy-loading and critical CSS.', 'soheil' ); ?>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="lp-section" style="background-color: var(--surface);">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <img src="https://placehold.co/800x600/FFB800/111111?text=Image" alt="<?php esc_attr_e( 'Feature', 'soheil' ); ?>" class="rounded-lg shadow-lg w-full h-auto" />
            </div>
            <div>
                <h2 class="text-3xl md:text-4xl font-extrabold"><?php esc_html_e( 'Drag, Drop, and Go Live', 'soheil' ); ?></h2>
                <p class="mt-4 text-lg" style="color: var(--text-muted);">
                    <?php esc_html_e( 'Our intuitive block editor allows you to build stunning pages in minutes, not hours. Customize every aspect, from padding and margins to background colors and button styles.', 'soheil' ); ?>
                </p>
                <a href="#" class="btn btn-accent mt-6"><?php esc_html_e( 'Explore Blocks', 'soheil' ); ?></a>
            </div>
        </div>
    </section>

    <section class="lp-section">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-extrabold"><?php esc_html_e( 'Simple, Transparent Pricing', 'soheil' ); ?></h2>
                <p class="mt-4 text-lg max-w-2xl mx-auto" style="color: var(--text-muted);">
                    <?php esc_html_e( "Choose the plan that's right for you.", 'soheil' ); ?>
                </p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="p-8 rounded-lg border" style="border-color: var(--border);">
                    <h3 class="text-xl font-bold"><?php esc_html_e( 'Starter', 'soheil' ); ?></h3>
                    <p class="text-4xl font-extrabold my-4">$29<span class="text-lg font-normal" style="color: var(--text-muted);">/mo</span></p>
                    <ul class="space-y-2 text-sm" style="color: var(--text-muted);">
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-green-500"></i><?php esc_html_e( '10 Blocks', 'soheil' ); ?></li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-green-500"></i><?php esc_html_e( '1 User', 'soheil' ); ?></li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-green-500"></i><?php esc_html_e( 'Basic Support', 'soheil' ); ?></li>
                    </ul>
                    <a href="#" class="btn w-full mt-6" style="border: 1px solid var(--text-primary);">
                        <?php esc_html_e( 'Choose Plan', 'soheil' ); ?>
                    </a>
                </div>
                <div class="p-8 rounded-lg border-2" style="border-color: var(--primary);">
                    <h3 class="text-xl font-bold"><?php esc_html_e( 'Pro', 'soheil' ); ?></h3>
                    <p class="text-4xl font-extrabold my-4">$99<span class="text-lg font-normal" style="color: var(--text-muted);">/mo</span></p>
                    <ul class="space-y-2 text-sm" style="color: var(--text-muted);">
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-green-500"></i><?php esc_html_e( 'Unlimited Blocks', 'soheil' ); ?></li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-green-500"></i><?php esc_html_e( '10 Users', 'soheil' ); ?></li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-green-500"></i><?php esc_html_e( 'Priority Support', 'soheil' ); ?></li>
                    </ul>
                    <a href="#" class="btn btn-primary w-full mt-6"><?php esc_html_e( 'Choose Plan', 'soheil' ); ?></a>
                </div>
                <div class="p-8 rounded-lg border" style="border-color: var(--border);">
                    <h3 class="text-xl font-bold"><?php esc_html_e( 'Enterprise', 'soheil' ); ?></h3>
                    <p class="text-4xl font-extrabold my-4"><?php esc_html_e( 'Contact Us', 'soheil' ); ?></p>
                    <ul class="space-y-2 text-sm" style="color: var(--text-muted);">
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-green-500"></i><?php esc_html_e( 'Custom Features', 'soheil' ); ?></li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-green-500"></i><?php esc_html_e( 'Unlimited Users', 'soheil' ); ?></li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-green-500"></i><?php esc_html_e( 'Dedicated Support', 'soheil' ); ?></li>
                    </ul>
                    <a href="#" class="btn w-full mt-6" style="border: 1px solid var(--text-primary);">
                        <?php esc_html_e( 'Contact Sales', 'soheil' ); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="lp-section">
        <div class="max-w-7xl mx-auto p-8 md:p-12 rounded-lg text-center text-white" style="background: linear-gradient(90deg, var(--accent-1), var(--accent-3));">
            <h2 class="text-3xl md:text-4xl font-extrabold"><?php esc_html_e( 'Ready to Get Started?', 'soheil' ); ?></h2>
            <p class="mt-4 text-lg max-w-2xl mx-auto text-white/80"><?php esc_html_e( 'Launch your next landing page in minutes.', 'soheil' ); ?></p>
            <a href="#" class="btn mt-8" style="background-color: white; color: var(--text-primary);">
                <?php esc_html_e( 'Create Your Page', 'soheil' ); ?>
            </a>
        </div>
    </section>

    <section class="lp-section" style="background-color: var(--surface);">
        <div class="max-w-3xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-extrabold"><?php esc_html_e( 'Get in Touch', 'soheil' ); ?></h2>
                <p class="mt-4 text-lg" style="color: var(--text-muted);">
                    <?php esc_html_e( "Have questions? We'd love to hear from you.", 'soheil' ); ?>
                </p>
            </div>
            <form class="space-y-6">
                <div>
                    <label for="lp-name" class="block text-sm font-bold mb-2"><?php esc_html_e( 'Name', 'soheil' ); ?></label>
                    <input type="text" id="lp-name" class="form-input w-full p-3 rounded-md" style="background-color: var(--background);" />
                </div>
                <div>
                    <label for="lp-email" class="block text-sm font-bold mb-2"><?php esc_html_e( 'Email', 'soheil' ); ?></label>
                    <input type="email" id="lp-email" class="form-input w-full p-3 rounded-md" style="background-color: var(--background);" />
                </div>
                <div>
                    <label for="lp-message" class="block text-sm font-bold mb-2"><?php esc_html_e( 'Message', 'soheil' ); ?></label>
                    <textarea id="lp-message" rows="4" class="form-input w-full p-3 rounded-md" style="background-color: var(--background);"></textarea>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-accent"><?php esc_html_e( 'Send Message', 'soheil' ); ?></button>
                </div>
            </form>
        </div>
    </section>
</main>
<?php get_footer(); ?>
