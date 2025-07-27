<?php
/*
 * Template Name: Terms & Conditions Page
 */
get_header();
?>
<main id="primary" class="site-main">
    <section class="py-20 md:py-24 text-center" style="background-color: var(--surface);">
        <div class="max-w-3xl mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-extrabold"><?php esc_html_e( 'Terms & Conditions', 'soheil' ); ?></h1>
            <p class="mt-4 text-lg" style="color: var(--text-muted);">
                <?php esc_html_e( 'Effective Date: July 23, 2025', 'soheil' ); ?>
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 lg:gap-12">
            <aside class="lg:col-span-1">
                <div class="lg:hidden mb-8 no-print">
                    <details class="border rounded-lg" style="border-color: var(--border);">
                        <summary class="p-4 font-bold flex justify-between items-center cursor-pointer">
                            <span><?php esc_html_e( 'On this page', 'soheil' ); ?></span>
                            <i data-lucide="chevron-down"></i>
                        </summary>
                        <nav class="p-4 border-t" style="border-color: var(--border);">
                            <a href="#accounts" class="block py-1"><?php esc_html_e( 'User Accounts', 'soheil' ); ?></a>
                            <a href="#content" class="block py-1"><?php esc_html_e( 'Content Ownership', 'soheil' ); ?></a>
                            <a href="#termination" class="block py-1"><?php esc_html_e( 'Termination', 'soheil' ); ?></a>
                            <a href="#liability" class="block py-1"><?php esc_html_e( 'Limitation of Liability', 'soheil' ); ?></a>
                            <a href="#governing-law" class="block py-1"><?php esc_html_e( 'Governing Law', 'soheil' ); ?></a>
                        </nav>
                    </details>
                </div>
                <div class="hidden lg:block toc-sidebar no-print">
                    <h3 class="font-bold mb-3"><?php esc_html_e( 'On this page', 'soheil' ); ?></h3>
                    <nav id="toc-nav">
                        <a href="#accounts"><?php esc_html_e( '1. User Accounts', 'soheil' ); ?></a>
                        <a href="#content"><?php esc_html_e( '2. Content Ownership', 'soheil' ); ?></a>
                        <a href="#termination"><?php esc_html_e( '3. Termination', 'soheil' ); ?></a>
                        <a href="#liability"><?php esc_html_e( '4. Limitation of Liability', 'soheil' ); ?></a>
                        <a href="#governing-law"><?php esc_html_e( '5. Governing Law', 'soheil' ); ?></a>
                    </nav>
                </div>
            </aside>
            <main class="lg:col-span-3">
                <div class="content-section" id="accounts">
                    <h2><?php esc_html_e( '1. User Accounts', 'soheil' ); ?></h2>
                    <p><?php esc_html_e( 'When you create an account with us, you must provide us information that is accurate, complete, and current at all times. Failure to do so constitutes a breach of the Terms, which may result in immediate termination of your account on our Service.', 'soheil' ); ?></p>
                    <p><?php esc_html_e( 'You are responsible for safeguarding the password that you use to access the Service and for any activities or actions under your password, whether your password is with our Service or a third-party service.', 'soheil' ); ?></p>
                </div>
                <div class="content-section" id="content">
                    <h2><?php esc_html_e( '2. Content Ownership', 'soheil' ); ?></h2>
                    <p><?php esc_html_e( 'Our Service allows you to post, link, store, share and otherwise make available certain information, text, graphics, videos, or other material ("Content"). You are responsible for the Content that you post to the Service, including its legality, reliability, and appropriateness.', 'soheil' ); ?></p>
                </div>
                <div class="content-section" id="termination">
                    <h2><?php esc_html_e( '3. Termination', 'soheil' ); ?></h2>
                    <p><?php esc_html_e( 'We may terminate or suspend your account immediately, without prior notice or liability, for any reason whatsoever, including without limitation if you breach the Terms. Upon termination, your right to use the Service will immediately cease.', 'soheil' ); ?></p>
                </div>
                <div class="content-section" id="liability">
                    <h2><?php esc_html_e( '4. Limitation of Liability', 'soheil' ); ?></h2>
                    <p><?php esc_html_e( 'In no event shall [YourSite Name], nor its directors, employees, partners, agents, suppliers, or affiliates, be liable for any indirect, incidental, special, consequential or punitive damages, including without limitation, loss of profits, data, use, goodwill, or other intangible losses, resulting from your access to or use of or inability to access or use the Service.', 'soheil' ); ?></p>
                </div>
                <div class="content-section" id="governing-law">
                    <h2><?php esc_html_e( '5. Governing Law', 'soheil' ); ?></h2>
                    <p><?php esc_html_e( 'These Terms shall be governed and construed in accordance with the laws of the jurisdiction in which [Your Company Name] is established, without regard to its conflict of law provisions.', 'soheil' ); ?></p>
                </div>
            </main>
        </div>
    </div>
</main>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();
        const tocLinks = document.querySelectorAll('#toc-nav a');
        const headings = Array.from(tocLinks).map(link => {
            const href = link.getAttribute('href');
            return href ? document.querySelector(href) : null;
        }).filter(Boolean);
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                const id = entry.target.getAttribute('id');
                const correspondingLink = document.querySelector(`#toc-nav a[href="#${id}"]`);
                if (correspondingLink) {
                    if (entry.isIntersecting) {
                        tocLinks.forEach(link => link.classList.remove('active'));
                        correspondingLink.classList.add('active');
                    }
                }
            });
        }, { rootMargin: "-20% 0px -80% 0px" });
        headings.forEach(heading => {
            if (heading) {
                observer.observe(heading);
            }
        });
    });
</script>
<?php
get_footer();
