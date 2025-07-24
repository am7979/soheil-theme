<?php
/**
 * Theme functions and definitions
 *
 * @package SoheilTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

//Theme's constants
define('soheil_theme_URI', get_template_directory_uri());
define('soheil_theme_DIR', get_template_directory());
define( 'soheil_theme_VERSION', '0.0.1' );

if ( ! isset( $content_width ) ) {
	$content_width = 800; // Pixels.
}

if ( ! function_exists( 'soheil_theme_setup' ) ) {
	/**
	 * Set up theme support.
	 *
	 * @return void
	 */
	function soheil_theme_setup() {
		if ( is_admin() ) {
			soheil_maybe_update_theme_version_in_db();
		}

		if ( apply_filters( 'soheil_theme_register_menus', true ) ) {
			register_nav_menus( [ 'menu-1' => esc_html__( 'Header', 'soheil-theme' ) ] );
			register_nav_menus( [ 'menu-2' => esc_html__( 'Footer', 'soheil-theme' ) ] );
		}

		if ( apply_filters( 'soheil_theme_post_type_support', true ) ) {
			add_post_type_support( 'page', 'excerpt' );
		}

		if ( apply_filters( 'soheil_theme_add_theme_support', true ) ) {
			add_theme_support( 'post-thumbnails' );
			add_theme_support( 'automatic-feed-links' );
			add_theme_support( 'title-tag' );
			add_theme_support(
				'html5',
				[
					'search-form',
					'comment-form',
					'comment-list',
					'gallery',
					'caption',
					'script',
					'style',
				]
			);
			add_theme_support(
				'custom-logo',
				[
					'height'      => 100,
					'width'       => 350,
					'flex-height' => true,
					'flex-width'  => true,
				]
			);

			/*
			 * Editor Style.
			 */
			add_editor_style( 'classic-editor.css' );

			/*
			 * Gutenberg wide images.
			 */
			add_theme_support( 'align-wide' );

			/*
			 * WooCommerce.
			 */
			if ( apply_filters( 'soheil_theme_add_woocommerce_support', true ) ) {
				// WooCommerce in general.
				add_theme_support( 'woocommerce' );
				// Enabling WooCommerce product gallery features (are off by default since WC 3.0.0).
				// zoom.
				add_theme_support( 'wc-product-gallery-zoom' );
				// lightbox.
				add_theme_support( 'wc-product-gallery-lightbox' );
				// swipe.
				add_theme_support( 'wc-product-gallery-slider' );
			}
		}
	}
}
add_action( 'after_setup_theme', 'soheil_theme_setup' );

function soheil_maybe_update_theme_version_in_db() {
	$theme_version_option_name = 'soheil_theme_version';
	// The theme version saved in the database.
	$soheil_theme_db_version = get_option( $theme_version_option_name );

	// If the 'soheil_theme_version' option does not exist in the DB, or the version needs to be updated, do the update.
	if ( ! $soheil_theme_db_version || version_compare( $soheil_theme_db_version, soheil_theme_VERSION, '<' ) ) {
		update_option( $theme_version_option_name, soheil_theme_VERSION );
	}
}

if ( ! function_exists( 'soheil_theme_scripts_styles' ) ) {
	/**
	 * Theme Scripts & Styles.
	 *
	 * @return void
	 */
	function soheil_theme_scripts_styles() {
		$min_suffix = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

		if ( apply_filters( 'soheil_theme_enqueue_style', true ) ) {
			wp_enqueue_style(
				'soheil-theme',
				get_template_directory_uri() . '/style' . $min_suffix . '.css',
				[],
				soheil_theme_VERSION
			);
		}

		if ( apply_filters( 'soheil_theme_enqueue_theme_style', true ) ) {
			wp_enqueue_style(
				'soheil-theme-theme-style',
				get_template_directory_uri() . '/theme' . $min_suffix . '.css',
				[],
				soheil_theme_VERSION
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'soheil_theme_scripts_styles' );

// add widget support
if (function_exists("register_sidebar")) {
  register_sidebar();
}

if ( ! function_exists( 'soheil_theme_register_elementor_locations' ) ) {
	/**
	 * Register Elementor Locations.
	 *
	 * @param ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager theme manager.
	 *
	 * @return void
	 */
	function soheil_theme_register_elementor_locations( $elementor_theme_manager ) {
		if ( apply_filters( 'soheil_theme_register_elementor_locations', true ) ) {
			$elementor_theme_manager->register_all_core_location();
		}
	}
}
add_action( 'elementor/theme/register_locations', 'soheil_theme_register_elementor_locations' );

if ( ! function_exists( 'soheil_theme_content_width' ) ) {
	/**
	 * Set default content width.
	 *
	 * @return void
	 */
	function soheil_theme_content_width() {
		$GLOBALS['content_width'] = apply_filters( 'soheil_theme_content_width', 800 );
	}
}
add_action( 'after_setup_theme', 'soheil_theme_content_width', 0 );

if ( is_admin() ) {
	require get_template_directory() . '/includes/admin-functions.php';
}

/**
 * If Elementor is installed and active, we can load the Elementor-specific Settings & Features
*/

// Allow active/inactive via the Experiments
require get_template_directory() . '/includes/elementor-functions.php';

/**
 * Include customizer registration functions
*/
function soheil_register_customizer_functions() {
	if ( is_customize_preview() ) {
		require get_template_directory() . '/includes/customizer-functions.php';
	}
}
add_action( 'init', 'soheil_register_customizer_functions' );

if ( ! function_exists( 'soheil_theme_check_hide_title' ) ) {
	/**
	 * Check hide title.
	 *
	 * @param bool $val default value.
	 *
	 * @return bool
	 */
	function soheil_theme_check_hide_title( $val ) {
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			$current_doc = Elementor\Plugin::instance()->documents->get( get_the_ID() );
			if ( $current_doc && 'yes' === $current_doc->get_settings( 'hide_title' ) ) {
				$val = false;
			}
		}
		return $val;
	}
}
add_filter( 'soheil_theme_page_title', 'soheil_theme_check_hide_title' );

/**
 * BC:
 * In v2.7.0 the theme removed the `soheil_theme_body_open()` from `header.php` replacing it with `wp_body_open()`.
 * The following code prevents fatal errors in child themes that still use this function.
 */
if ( ! function_exists( 'soheil_theme_body_open' ) ) {
	function soheil_theme_body_open() {
		wp_body_open();
	}
}
/**
 * Add Font Group to Elementor
 */
add_filter( 'elementor/fonts/groups', 'prefix_elementor_custom_fonts_group', 10, 1 );
function prefix_elementor_custom_fonts_group( $font_groups ) {
	$font_groups['FARSI'] = __( 'فونت فارسی' );
	return $font_groups;
}
add_filter( 'elementor/fonts/additional_fonts', 'prefix_elementor_custom_fonts', 10, 1 );
function prefix_elementor_custom_fonts( $additional_fonts ) {

	//	$additional_fonts['Font-family'] 	= 'FARSI';
	$additional_fonts['DimaBarf']		= 'FARSI';
	$additional_fonts['IRANSansX']		= 'FARSI';
	$additional_fonts['IRANSansDN'] = 'FARSI';
	$additional_fonts['IRANSansX'] 	= 'FARSI';
	$additional_fonts['VazirCode'] 	= 'FARSI';
	return $additional_fonts;
}
/**
 * Add stylesheet
 */
function custom_wp_enqueue_style() {
wp_enqueue_style( 'kjfont', "https://cdn.jsdelivr.net/gh/am7979/kjfonts@82a59442a827dda5b4dd4b6ad338a3f2951d20a7/font.css" );
}
add_action ( 'wp_enqueue_scripts', 'custom_wp_enqueue_style' );
add_action( 'admin_head', 'custom_wp_enqueue_style' );
/**
 * remove login errors
 */
function failed_login () {
	return 'نام کاربری یا رمز عبور اشتباه است.';
}
add_filter ( 'login_errors', 'failed_login' );
/**
 * remove html tags in comments
 */
function wptime_process_comment($commentdata){
    $commentdata['comment_content'] = strip_tags($commentdata['comment_content']);
    return $commentdata;
}
add_filter( 'preprocess_comment' , 'wptime_process_comment' );
add_filter('comment_text', 'wp_filter_nohtml_kses');
add_filter('comment_text_rss', 'wp_filter_nohtml_kses');
add_filter('comment_excerpt', 'wp_filter_nohtml_kses');
/**
 * delete usernames in comments
 */
function remove_comment_author_class($classes){
    foreach($classes as $key => $class)
        {
            if(strstr($class,"comment-author-"))
                {
                    unset($classes[$key]);
                }
            }
            return $classes;
        }
add_filter('comment_class','remove_comment_author_class');

// Disable Gutenberg on the back end.
add_filter( 'use_block_editor_for_post', '__return_false' );

// Disable Gutenberg for widgets.
add_filter( 'use_widgets_block_editor', '__return_false' );

add_action( 'wp_enqueue_scripts', function() {
    // Remove CSS on the front end.
    wp_dequeue_style( 'wp-block-library' );

    // Remove Gutenberg theme.
    wp_dequeue_style( 'wp-block-library-theme' );

    // Remove inline global CSS on the front end.
    wp_dequeue_style( 'global-styles' );
		}, 20 );

// add admin css
add_action('admin_head', 'kj_admin_fonts');
function kj_admin_fonts() {
  echo '<style>
    body, td, textarea, input, select, a, #wpadminbar *:not([class="ab-icon"]), .rtl h1, .rtl h2, .rtl h3, .rtl h4, .rtl h5, .rtl h6, .wp-core-ui, .media-menu, .media-frame *, .media-modal * {
  font-family: "IRANSansX" !important;
    }
  </style>';
}
