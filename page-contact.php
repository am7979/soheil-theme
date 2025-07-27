<?php
/*
 * Template Name: Contact Page
 */
get_header();

$sent = false;
if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['soheil_contact_nonce'] ) && wp_verify_nonce( $_POST['soheil_contact_nonce'], 'soheil_send_contact' ) ) {
    $name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
    $email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    $subject = sanitize_text_field( wp_unslash( $_POST['subject'] ?? '' ) );
    $message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

    $body = sprintf( "Name: %s\nEmail: %s\n\n%s", $name, $email, $message );
    $sent = wp_mail( get_option( 'admin_email' ), $subject ? $subject : __( 'Contact Form', 'soheil' ), $body );
}
?>
<main id="primary" class="site-main">
    <section class="py-20 md:py-32 text-center" style="background-color: var(--surface);">
        <div class="max-w-3xl mx-auto px-4">
            <h1 class="text-4xl md:text-6xl font-extrabold"><?php esc_html_e( 'Contact Us', 'soheil' ); ?></h1>
            <p class="mt-4 text-lg md:text-xl" style="color: var(--text-muted);">
                <?php esc_html_e( "We'd love to hear from you. Let's get in touch.", 'soheil' ); ?>
            </p>
        </div>
    </section>

    <section class="py-16 md:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
                <div class="lg:col-span-3">
                    <?php if ( $sent ) : ?>
                        <div id="success-message" class="text-center p-8 rounded-lg" style="background-color: var(--surface); border: 1px solid var(--border);">
                            <div class="text-6xl mb-4">🎉</div>
                            <h2 class="text-2xl font-bold"><?php esc_html_e( 'Thank You!', 'soheil' ); ?></h2>
                            <p style="color: var(--text-muted);">
                                <?php esc_html_e( "Your message has been sent successfully. We'll get back to you shortly.", 'soheil' ); ?>
                            </p>
                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary mt-6"><?php esc_html_e( 'Back to Blog', 'soheil' ); ?></a>
                        </div>
                    <?php else : ?>
                        <div id="contact-form-wrapper">
                            <h2 class="text-3xl font-extrabold mb-6"><?php esc_html_e( 'Send us a message', 'soheil' ); ?></h2>
                            <form id="contact-form" class="space-y-6" method="post">
                                <?php wp_nonce_field( 'soheil_send_contact', 'soheil_contact_nonce' ); ?>
                                <div>
                                    <label for="name" class="block text-sm font-bold mb-2"><?php esc_html_e( 'Name', 'soheil' ); ?></label>
                                    <input type="text" id="name" name="name" required class="form-input" />
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-bold mb-2"><?php esc_html_e( 'Email', 'soheil' ); ?></label>
                                    <input type="email" id="email" name="email" required class="form-input" />
                                </div>
                                <div>
                                    <label for="subject" class="block text-sm font-bold mb-2"><?php esc_html_e( 'Subject', 'soheil' ); ?></label>
                                    <input type="text" id="subject" name="subject" class="form-input" />
                                </div>
                                <div>
                                    <label for="message" class="block text-sm font-bold mb-2"><?php esc_html_e( 'Message', 'soheil' ); ?></label>
                                    <textarea id="message" name="message" rows="5" required class="form-input"></textarea>
                                </div>
                                <div class="flex items-start">
                                    <input id="consent" type="checkbox" required class="h-4 w-4 mt-1 rounded border-gray-300" />
                                    <label for="consent" class="ml-2 text-sm" style="color: var(--text-muted);">
                                        <?php esc_html_e( 'I agree to the', 'soheil' ); ?> <a href="#" class="underline"><?php esc_html_e( 'Privacy Policy', 'soheil' ); ?></a>.
                                    </label>
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-primary w-full md:w-auto"><?php esc_html_e( 'Send Message', 'soheil' ); ?></button>
                                </div>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="lg:col-span-2 space-y-8">
                    <div>
                        <h3 class="text-2xl font-extrabold mb-4"><?php esc_html_e( 'Contact Information', 'soheil' ); ?></h3>
                        <div class="space-y-4 text-lg" style="color: var(--text-muted);">
                            <div class="flex items-start gap-4">
                                <i data-lucide="map-pin" class="w-6 h-6 mt-1" style="color: var(--primary);"></i>
                                <span><?php esc_html_e( '123 Creative Lane, Design City, DC 12345', 'soheil' ); ?></span>
                            </div>
                            <div class="flex items-start gap-4">
                                <i data-lucide="phone" class="w-6 h-6 mt-1" style="color: var(--primary);"></i>
                                <span><?php esc_html_e( '(123) 456-7890', 'soheil' ); ?></span>
                            </div>
                            <div class="flex items-start gap-4">
                                <i data-lucide="mail" class="w-6 h-6 mt-1" style="color: var(--primary);"></i>
                                <span><?php esc_html_e( 'hello@yoursite.com', 'soheil' ); ?></span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-2xl font-extrabold mb-4"><?php esc_html_e( 'Follow Us', 'soheil' ); ?></h3>
                        <div class="flex space-x-4">
                            <a href="#" aria-label="Twitter" class="p-3 rounded-full" style="background-color: var(--surface);"><i data-lucide="twitter"></i></a>
                            <a href="#" aria-label="LinkedIn" class="p-3 rounded-full" style="background-color: var(--surface);"><i data-lucide="linkedin"></i></a>
                            <a href="#" aria-label="YouTube" class="p-3 rounded-full" style="background-color: var(--surface);"><i data-lucide="youtube"></i></a>
                            <a href="#" aria-label="Telegram" class="p-3 rounded-full" style="background-color: var(--surface);"><i data-lucide="send"></i></a>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-2xl font-extrabold mb-4"><?php esc_html_e( 'Quick Questions', 'soheil' ); ?></h3>
                        <div class="space-y-2">
                            <details class="faq-item">
                                <summary>
                                    <span><?php esc_html_e( 'What are your business hours?', 'soheil' ); ?></span>
                                    <i data-lucide="chevron-down" class="faq-icon"></i>
                                </summary>
                                <div class="faq-answer">
                                    <div class="faq-answer-content">
                                        <p><?php esc_html_e( 'Our team is available from 9 AM to 5 PM, Monday to Friday.', 'soheil' ); ?></p>
                                    </div>
                                </div>
                            </details>
                            <details class="faq-item">
                                <summary>
                                    <span><?php esc_html_e( 'Do you accept guest posts?', 'soheil' ); ?></span>
                                    <i data-lucide="chevron-down" class="faq-icon"></i>
                                </summary>
                                <div class="faq-answer">
                                    <div class="faq-answer-content">
                                        <p><?php esc_html_e( 'We are not currently accepting guest posts, but we appreciate your interest!', 'soheil' ); ?></p>
                                    </div>
                                </div>
                            </details>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
