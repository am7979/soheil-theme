<?php
/*
 * Template Name: Privacy Policy Page
 */
get_header();
?>
<main id="primary" class="site-main">
    <section class="py-20 md:py-24 text-center" style="background-color: var(--surface);">
        <div class="max-w-3xl mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-extrabold"><?php esc_html_e( 'Privacy Policy', 'soheil' ); ?></h1>
            <p class="mt-4 text-lg" style="color: var(--text-muted);">
                <?php esc_html_e( 'Last updated: July 23, 2025', 'soheil' ); ?>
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
                            <a href="#introduction" class="block py-1"><?php esc_html_e( 'Introduction', 'soheil' ); ?></a>
                            <a href="#information-we-collect" class="block py-1"><?php esc_html_e( 'Information We Collect', 'soheil' ); ?></a>
                            <a href="#how-we-use-information" class="block py-1"><?php esc_html_e( 'How We Use Information', 'soheil' ); ?></a>
                            <a href="#cookies" class="block py-1"><?php esc_html_e( 'Cookies', 'soheil' ); ?></a>
                            <a href="#your-rights" class="block py-1"><?php esc_html_e( 'Your Rights', 'soheil' ); ?></a>
                            <a href="#contact-us" class="block py-1"><?php esc_html_e( 'Contact Us', 'soheil' ); ?></a>
                        </nav>
                    </details>
                </div>
                <div class="hidden lg:block toc-sidebar no-print">
                    <h3 class="font-bold mb-3"><?php esc_html_e( 'On this page', 'soheil' ); ?></h3>
                    <nav id="toc-nav">
                        <a href="#introduction"><?php esc_html_e( 'Introduction', 'soheil' ); ?></a>
                        <a href="#information-we-collect"><?php esc_html_e( 'Information We Collect', 'soheil' ); ?></a>
                        <a href="#how-we-use-information"><?php esc_html_e( 'How We Use Information', 'soheil' ); ?></a>
                        <a href="#cookies"><?php esc_html_e( 'Cookies', 'soheil' ); ?></a>
                        <a href="#your-rights"><?php esc_html_e( 'Your Rights', 'soheil' ); ?></a>
                        <a href="#contact-us"><?php esc_html_e( 'Contact Us', 'soheil' ); ?></a>
                    </nav>
                </div>
            </aside>
            <main class="lg:col-span-3">
                <div class="content-section" id="introduction">
                    <h2><?php esc_html_e( '1. Introduction', 'soheil' ); ?></h2>
                    <p><?php esc_html_e( 'Welcome to [YourSite Name]. We are committed to protecting your personal information and your right to privacy. If you have any questions or concerns about our policy, or our practices with regards to your personal information, please contact us at [contact@yoursite.com].', 'soheil' ); ?></p>
                    <p><?php esc_html_e( 'When you visit our website and use our services, you trust us with your personal information. We take your privacy very seriously. In this privacy notice, we describe our privacy policy. We seek to explain to you in the clearest way possible what information we collect, how we use it and what rights you have in relation to it.', 'soheil' ); ?></p>
                </div>
                <div class="content-section" id="information-we-collect">
                    <h2><?php esc_html_e( '2. Information We Collect', 'soheil' ); ?></h2>
                    <p><?php esc_html_e( 'We collect personal information that you voluntarily provide to us when you register on the website, express an interest in obtaining information about us or our products and services, when you participate in activities on the website or otherwise when you contact us.', 'soheil' ); ?></p>
                    <p><?php esc_html_e( 'The personal information that we collect depends on the context of your interactions with us and the website, the choices you make and the products and features you use. The personal information we collect may include the following:', 'soheil' ); ?></p>
                    <ul>
                        <li><?php esc_html_e( 'Names', 'soheil' ); ?></li>
                        <li><?php esc_html_e( 'Email addresses', 'soheil' ); ?></li>
                        <li><?php esc_html_e( 'Usernames and passwords', 'soheil' ); ?></li>
                        <li><?php esc_html_e( 'Contact preferences', 'soheil' ); ?></li>
                    </ul>
                </div>
                <div class="content-section" id="how-we-use-information">
                    <h2><?php esc_html_e( '3. How We Use Your Information', 'soheil' ); ?></h2>
                    <p><?php esc_html_e( 'We use personal information collected via our website for a variety of business purposes described below. We process your personal information for these purposes in reliance on our legitimate business interests, in order to enter into or perform a contract with you, with your consent, and/or for compliance with our legal obligations.', 'soheil' ); ?></p>
                </div>
                <div class="content-section" id="cookies">
                    <h2><?php esc_html_e( '4. Cookies and Similar Technologies', 'soheil' ); ?></h2>
                    <p><?php esc_html_e( 'We may use cookies and similar tracking technologies like web beacons and pixels to access or store information. Specific information about how we use such technologies and how you can refuse certain cookies is set out in our Cookie Policy.', 'soheil' ); ?></p>
                </div>
                <div class="content-section" id="your-rights">
                    <h2><?php esc_html_e( '5. Your Privacy Rights', 'soheil' ); ?></h2>
                    <p><?php esc_html_e( 'In some regions (like the European Economic Area), you have rights that allow you greater access to and control over your personal information. You may review, change, or terminate your account at any time.', 'soheil' ); ?></p>
                </div>
                <div class="content-section" id="contact-us">
                    <h2><?php esc_html_e( '6. Contact Us', 'soheil' ); ?></h2>
                    <p><?php esc_html_e( 'If you have questions or comments about this policy, you may email us at [contact@yoursite.com] or by post to:', 'soheil' ); ?></p>
                    <p><?php esc_html_e( '[Your Company Name] [Your Address] [City, State, Zip Code]', 'soheil' ); ?></p>
                </div>
            </main>
        </div>
    </div>

    <div id="gdpr-banner" class="gdpr-banner p-4 rounded-lg max-w-lg no-print">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
            <p class="text-sm flex-grow" style="color: var(--text-muted);">
                <?php esc_html_e( 'We use cookies to enhance your experience. By continuing to visit this site you agree to our use of cookies.', 'soheil' ); ?>
                <a href="#" class="underline"><?php esc_html_e( 'Learn more', 'soheil' ); ?></a>.
            </p>
            <button id="gdpr-accept" class="bg-[color:var(--primary)] text-[color:var(--text-primary)] font-bold py-2 px-4 rounded-full text-sm shrink-0">
                <?php esc_html_e( 'Accept', 'soheil' ); ?>
            </button>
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
        const gdprBanner = document.getElementById('gdpr-banner');
        const gdprAcceptBtn = document.getElementById('gdpr-accept');
        if (localStorage.getItem('gdpr-accepted') !== 'true') {
            gdprBanner.classList.remove('hidden');
        } else {
            gdprBanner.classList.add('hidden');
        }
        gdprAcceptBtn.addEventListener('click', () => {
            gdprBanner.classList.add('hidden');
            localStorage.setItem('gdpr-accepted', 'true');
        });
    });
</script>
<?php
get_footer();
