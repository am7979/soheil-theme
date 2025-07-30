<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="light">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header id="global-header" class="global-header">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex-shrink-0">
                <?php if ( has_custom_logo() ) {
                    the_custom_logo();
                } else { ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Homepage', 'soheil' ); ?>">
                        <svg width="120" height="32" viewBox="0 0 120 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="32" height="32" rx="8" fill="var(--primary)"/>
                            <text x="42" y="22" font-family="Vazirmatn, sans-serif" font-size="16" font-weight="800" fill="var(--text-primary)"><?php esc_html_e( 'YourLogo', 'soheil' ); ?></text>
                        </svg>
                    </a>
                <?php } ?>
            </div>
        <nav class="desktop-nav hidden md:block absolute left-1/2 -translate-x-1/2">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_class'     => 'header-nav flex items-baseline space-x-8',
                'container'      => false,
                'fallback_cb'    => 'soheil_menu_fallback',
            ) );
            ?>
        </nav>
        <div class="flex items-center">
            <?php dynamic_sidebar( 'header-widget-area' ); ?>
            <div class="flex items-center ml-4 md:ml-6 space-x-2">
                <div id="search-container" class="search-form hidden md:flex items-center">
                    <input type="search" id="search-input" placeholder="<?php echo esc_attr_x( 'Search...', 'placeholder', 'soheil' ); ?>" class="form-input" style="color: var(--text-primary); border-bottom-color: var(--border);" />
                    <button id="search-toggle-btn" class="icon-btn p-2 rounded-full" aria-label="<?php esc_attr_e( 'Toggle search', 'soheil' ); ?>" aria-expanded="false" aria-controls="search-container">
                        <i data-lucide="search" class="search-icon block"></i>
                        <i data-lucide="x" class="close-icon hidden"></i>
                    </button>
                    <div id="search-suggestions" role="listbox" aria-live="polite">
                        <p class="text-xs font-bold uppercase tracking-wider p-2" style="color: var(--text-muted);">
                            <?php esc_html_e( 'Top Searches', 'soheil' ); ?>
                        </p>
                        <?php
                        $top_posts = get_posts( array( 'posts_per_page' => 3 ) );
                        foreach ( $top_posts as $p ) {
                            echo '<a href="' . esc_url( get_permalink( $p ) ) . '" class="block p-2 text-sm rounded-md">' . esc_html( get_the_title( $p ) ) . '</a>';
                        }
                        ?>
                    </div>
                </div>
                <button id="theme-toggle" class="icon-btn p-2 rounded-full" aria-label="<?php esc_attr_e( 'Toggle theme', 'soheil' ); ?>">
                    <i data-lucide="sun" class="block dark:hidden"></i>
                    <i data-lucide="moon" class="hidden dark:block"></i>
                </button>
            </div>
            <div class="md:hidden ml-2">
                <button id="mobile-menu-btn" class="p-2 rounded-md" aria-label="<?php esc_attr_e( 'Open main menu', 'soheil' ); ?>" aria-expanded="false">
                    <i data-lucide="menu" class="block"></i>
                </button>
            </div>
            </div>
        </div>
    </div>
</header>
<div id="mobile-nav-drawer" class="mobile-nav-drawer">
    <div class="flex justify-between items-center p-4 border-b" style="border-color: var(--border);">
        <?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Homepage', 'soheil' ); ?>">
                <svg width="120" height="32" viewBox="0 0 120 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="32" height="32" rx="8" fill="var(--primary)"/>
                    <text x="42" y="22" font-family="Vazirmatn, sans-serif" font-size="16" font-weight="800" fill="var(--text-primary)"><?php esc_html_e( 'YourLogo', 'soheil' ); ?></text>
                </svg>
            </a>
        <?php } ?>
        <button id="mobile-menu-close-btn" class="p-2" aria-label="<?php esc_attr_e( 'Close main menu', 'soheil' ); ?>"><i data-lucide="x"></i></button>
    </div>
    <div class="p-4 border-b" style="border-color: var(--border);">
        <?php get_search_form(); ?>
    </div>
    <nav>
        <?php
        wp_nav_menu( array(
            'theme_location' => 'primary',
            'container'      => false,
            'fallback_cb'    => 'soheil_menu_fallback',
        ) );
        ?>
    </nav>
</div>
