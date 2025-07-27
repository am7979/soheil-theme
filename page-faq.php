<?php
/*
 * Template Name: FAQ Page
 */
get_header();
?>
<main id="primary" class="site-main">
    <section class="py-20 md:py-32 text-center" style="background-color: var(--surface);">
        <div class="max-w-3xl mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-extrabold"><?php esc_html_e( 'Frequently Asked Questions', 'soheil' ); ?></h1>
            <p class="mt-4 text-lg md:text-xl" style="color: var(--text-muted);">
                <?php esc_html_e( "Have a question? We're here to help.", 'soheil' ); ?>
            </p>
        </div>
    </section>

    <section class="py-16 md:py-24">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <div class="relative">
                    <input type="search" id="faq-search" placeholder="<?php echo esc_attr__( 'Search questions...', 'soheil' ); ?>" class="form-input w-full p-4 pl-12 text-lg rounded-full" style="background-color: var(--surface);" />
                    <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-6 h-6" style="color: var(--text-muted);"></i>
                </div>
            </div>

            <div class="faq-tabs flex flex-wrap justify-center gap-2 mb-12">
                <button data-category="all" class="active"><?php esc_html_e( 'All', 'soheil' ); ?></button>
                <button data-category="general"><?php esc_html_e( 'General', 'soheil' ); ?></button>
                <button data-category="technical"><?php esc_html_e( 'Technical', 'soheil' ); ?></button>
                <button data-category="billing"><?php esc_html_e( 'Billing', 'soheil' ); ?></button>
            </div>

            <div id="faq-list" class="space-y-4">
                <details class="faq-item" data-category="general">
                    <summary>
                        <span><?php esc_html_e( 'What is this platform about?', 'soheil' ); ?></span>
                        <i data-lucide="chevron-down" class="faq-icon"></i>
                    </summary>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            <p><?php esc_html_e( 'This is a theme designed for content creators, focusing on SEO, performance, and a great reading experience. It provides various templates like this FAQ page to build a comprehensive website.', 'soheil' ); ?></p>
                        </div>
                    </div>
                </details>
                <details class="faq-item" data-category="technical">
                    <summary>
                        <span><?php esc_html_e( 'What technologies are used?', 'soheil' ); ?></span>
                        <i data-lucide="chevron-down" class="faq-icon"></i>
                    </summary>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            <p><?php esc_html_e( 'The front-end is built with modern HTML, CSS (using Tailwind CSS for utility classes), and vanilla JavaScript for interactivity. It\'s designed to be a lightweight and fast WordPress theme.', 'soheil' ); ?></p>
                        </div>
                    </div>
                </details>
                <details class="faq-item" data-category="billing">
                    <summary>
                        <span><?php esc_html_e( 'Is there a free version?', 'soheil' ); ?></span>
                        <i data-lucide="chevron-down" class="faq-icon"></i>
                    </summary>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            <p><?php esc_html_e( 'Currently, this is a premium theme. We may consider a free version with limited features in the future. Please subscribe to our newsletter for updates!', 'soheil' ); ?></p>
                        </div>
                    </div>
                </details>
                <details class="faq-item" data-category="general">
                    <summary>
                        <span><?php esc_html_e( 'How do I get support?', 'soheil' ); ?></span>
                        <i data-lucide="chevron-down" class="faq-icon"></i>
                    </summary>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            <p><?php esc_html_e( 'You can reach out to us via the contact page for any questions or support requests. We typically respond within 24 business hours.', 'soheil' ); ?></p>
                        </div>
                    </div>
                </details>
                <div class="faq-item hidden" id="no-results-message">
                    <div class="p-8 text-center" style="color: var(--text-muted);">
                        <i data-lucide="search-x" class="w-12 h-12 mx-auto mb-4"></i>
                        <p class="font-bold"><?php esc_html_e( 'No questions found matching your search.', 'soheil' ); ?></p>
                    </div>
                </div>
            </div>

            <div class="mt-16 text-center p-8 rounded-lg" style="background-color: var(--surface);">
                <h3 class="text-2xl font-bold"><?php esc_html_e( 'Still have a question?', 'soheil' ); ?></h3>
                <p class="mt-2" style="color: var(--text-muted);">
                    <?php esc_html_e( "If you can't find the answer you're looking for, please don't hesitate to reach out.", 'soheil' ); ?>
                </p>
                <a href="#" class="btn btn-primary mt-6"><?php esc_html_e( 'Contact Us', 'soheil' ); ?></a>
            </div>
        </div>
    </section>
</main>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('faq-search');
        const tabs = document.querySelectorAll('.faq-tabs button');
        const faqItems = document.querySelectorAll('#faq-list .faq-item:not(#no-results-message)');
        const noResultsMessage = document.getElementById('no-results-message');
        let currentCategory = 'all';
        function filterFAQs() {
            const term = searchInput.value.toLowerCase();
            let hasVisible = false;
            faqItems.forEach(item => {
                const question = item.querySelector('summary span').textContent.toLowerCase();
                const answer = item.querySelector('.faq-answer-content p').textContent.toLowerCase();
                const category = item.getAttribute('data-category');
                const matchesCategory = currentCategory === 'all' || category === currentCategory;
                const matchesSearch = question.includes(term) || answer.includes(term);
                if (matchesCategory && matchesSearch) {
                    item.style.display = 'block';
                    hasVisible = true;
                } else {
                    item.style.display = 'none';
                }
            });
            noResultsMessage.style.display = hasVisible ? 'none' : 'block';
        }
        searchInput.addEventListener('input', () => {
            setTimeout(filterFAQs, 150);
        });
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                currentCategory = tab.getAttribute('data-category');
                filterFAQs();
            });
        });
    });
</script>
<?php
get_footer();

