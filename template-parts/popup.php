<?php
/**
 * Newsletter Popup
 */
?>
<div id="newsletter-popup" class="popup-overlay" role="dialog" aria-modal="true" aria-labelledby="popup-title">
    <div class="popup-modal grid grid-cols-1 md:grid-cols-2">
        <button id="popup-close-btn" class="absolute top-4 right-4 p-2 rounded-full hover:bg-gray-200 dark:hover:bg-gray-700" aria-label="<?php esc_attr_e( 'Close popup', 'soheil' ); ?>">
            <i data-lucide="x"></i>
        </button>
        <div class="hidden md:block bg-cover bg-center" style="background-image: url('https://placehold.co/400x500/161b22/FFFFFF?text=Illustration');"></div>
        <div class="p-8 md:p-12 flex flex-col justify-center text-center md:text-left">
            <div id="popup-form-content">
                <i data-lucide="mail-check" class="w-12 h-12 mx-auto md:mx-0 mb-4" style="color: var(--primary);"></i>
                <h2 id="popup-title" class="text-3xl font-extrabold"><?php esc_html_e( 'Join Our Newsletter', 'soheil' ); ?></h2>
                <p class="mt-2" style="color: var(--text-muted);">
                    <?php esc_html_e( 'Get the latest articles, tutorials, and resources delivered straight to your inbox. No spam, ever.', 'soheil' ); ?>
                </p>
                <form id="popup-form" class="mt-6 space-y-4">
                    <input type="email" id="popup-email" placeholder="<?php echo esc_attr__( 'you@example.com', 'soheil' ); ?>" required class="form-input w-full p-3 rounded-md" style="background-color: var(--surface);">
                    <div class="flex items-start text-left">
                        <input type="checkbox" id="popup-consent" required class="mt-1 mr-2">
                        <label for="popup-consent" class="text-xs" style="color: var(--text-muted);">
                            <?php esc_html_e( 'I agree to receive emails and understand I can unsubscribe at any time.', 'soheil' ); ?>
                        </label>
                    </div>
                    <button type="submit" id="popup-submit-btn" class="btn btn-primary w-full" disabled><?php esc_html_e( 'Subscribe', 'soheil' ); ?></button>
                </form>
            </div>
            <div id="popup-success-content" class="hidden text-center">
                <i data-lucide="party-popper" class="w-16 h-16 mx-auto mb-4" style="color: var(--primary);"></i>
                <h2 class="text-3xl font-extrabold"><?php esc_html_e( "You're In!", 'soheil' ); ?></h2>
                <p class="mt-2" style="color: var(--text-muted);">
                    <?php esc_html_e( 'Thanks for subscribing. Check your inbox for a confirmation email.', 'soheil' ); ?>
                </p>
            </div>
        </div>
    </div>
</div>
