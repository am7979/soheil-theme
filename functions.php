<?php
/**
 * Soheil Theme functions and definitions
 *
 * @package Soheil
 * @version 0.0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

if ( ! function_exists( 'soheil_setup' ) ) :
function soheil_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
    add_theme_support( 'custom-logo' );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'soheil' ),
        'footer'  => __( 'Footer Menu', 'soheil' ),
    ) );
}
endif;
add_action( 'after_setup_theme', 'soheil_setup' );

/**
 * Load translations from .po files without storing .mo files.
 */
function soheil_load_po() {
    $language = get_theme_mod( 'soheil_language', 'en' );
    $locale   = ( 'fa' === $language ) ? 'fa_IR' : 'en_US';
    $po_file  = get_template_directory() . '/languages/' . $locale . '.po';
    if ( file_exists( $po_file ) ) {
        require_once ABSPATH . WPINC . '/pomo/po.php';
        require_once ABSPATH . WPINC . '/pomo/mo.php';
        $po = new PO();
        $po->import_from_file( $po_file );
        $mo = new MO();
        foreach ( $po->entries as $entry ) {
            $mo->add_entry( $entry );
        }
        $tmp = tempnam( sys_get_temp_dir(), 'soheil' );
        $mo->export_to_file( $tmp );
        load_textdomain( 'soheil', $tmp );
        unlink( $tmp );
    }
}
add_action( 'after_setup_theme', 'soheil_load_po' );

/**
 * Add language option to the Customizer
 */
function soheil_customize_register( $wp_customize ) {
    $wp_customize->add_setting( 'soheil_language', array(
        'default'   => 'en',
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'soheil_language_control', array(
        'label'    => __( 'Site Language', 'soheil' ),
        'section'  => 'title_tagline',
        'settings' => 'soheil_language',
        'type'     => 'select',
        'choices'  => array(
            'en' => 'English',
            'fa' => 'فارسی',
        ),
    ) );
}
add_action( 'customize_register', 'soheil_customize_register' );

/**
 * Filter language attributes based on Customizer setting
 */
function soheil_language_attributes( $output ) {
    $language = get_theme_mod( 'soheil_language', 'en' );
    $dir = ( 'fa' === $language ) ? 'rtl' : 'ltr';
    return sprintf( 'lang="%s" dir="%s"', esc_attr( $language ), esc_attr( $dir ) );
}
add_filter( 'language_attributes', 'soheil_language_attributes' );

/**
 * Enqueue theme stylesheet.
 */
function soheil_enqueue_assets() {
    wp_enqueue_style( 'vazirmatn', get_template_directory_uri() . '/assets/fonts/vazirmatn.css', array(), null );

    $handle = 'soheil-style';
    $src    = get_stylesheet_uri();
    wp_register_style( $handle, $src, array( 'vazirmatn' ), null );
    wp_enqueue_style( $handle );

    wp_enqueue_script( 'lucide', 'https://unpkg.com/lucide@latest', array(), null, true );
    wp_enqueue_script( 'soheil-theme', get_template_directory_uri() . '/assets/js/theme.js', array( 'lucide' ), null, true );
    wp_enqueue_script( 'soheil-popup', get_template_directory_uri() . '/assets/js/popup.js', array(), null, true );
    wp_localize_script( 'soheil-popup', 'soheilPopup', array(
        'subscribing' => __( 'Subscribing...', 'soheil' ),
    ) );

    wp_enqueue_script( 'soheil-search', get_template_directory_uri() . '/assets/js/search.js', array(), null, true );
    $debounce   = apply_filters( 'soheil_search_debounce', 300 );
    $min_length = apply_filters( 'soheil_search_min_length', 3 );
    wp_localize_script( 'soheil-search', 'soheilSearch', array(
        'endpoint'     => esc_url_raw( rest_url( 'soheil/v1/search' ) ),
        'resultsLabel' => __( 'Search Results', 'soheil' ),
        'similarLabel' => __( 'Similar Results', 'soheil' ),
        'topLabel'     => __( 'Top Searches', 'soheil' ),
        'noResults'    => __( 'Nothing Found', 'soheil' ),
        'loadMore'     => __( 'Load more', 'soheil' ),
        'loading'      => __( 'Loading...', 'soheil' ),
        'debounce'     => (int) $debounce,
        'minLength'    => (int) $min_length,
    ) );
}
add_action( 'wp_enqueue_scripts', 'soheil_enqueue_assets' );

/**
 * Register widget areas.
 */
function soheil_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Header Widget Area', 'soheil' ),
        'id'            => 'header-widget-area',
        'before_widget' => '<div class="header-widget">',
        'after_widget'  => '</div>',
    ) );
    register_sidebar( array(
        'name'          => __( 'Footer Widget Area', 'soheil' ),
        'id'            => 'footer-widget-area',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
    ) );
}
add_action( 'widgets_init', 'soheil_widgets_init' );

/**
 * Create About page on theme activation.
 */
function soheil_create_about_page() {
    $slug = 'about';
    if ( null === get_page_by_path( $slug ) ) {
        wp_insert_post( array(
            'post_title'   => __( 'About', 'soheil' ),
            'post_name'    => $slug,
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'page_template' => 'page-about.php',
        ) );
    }
}
add_action( 'after_switch_theme', 'soheil_create_about_page' );

/**
 * Auto-create the Contact page on theme activation.
 */
function soheil_create_contact_page() {
    $slug = 'contact';
    if ( null === get_page_by_path( $slug ) ) {
        wp_insert_post( array(
            'post_title'   => __( 'Contact', 'soheil' ),
            'post_name'    => $slug,
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'page_template' => 'page-contact.php',
        ) );
    }
}
add_action( 'after_switch_theme', 'soheil_create_contact_page' );

/**
 * Auto-create the Date Archive page on theme activation.
 */
function soheil_create_date_archive_page() {
    $slug = 'date-archive';
    if ( null === get_page_by_path( $slug ) ) {
        wp_insert_post( array(
            'post_title'   => __( 'Date Archive', 'soheil' ),
            'post_name'    => $slug,
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'page_template' => 'page-date-archive.php',
        ) );
    }
}
add_action( 'after_switch_theme', 'soheil_create_date_archive_page' );

/**
 * Auto-create the FAQ page on theme activation.
 */
function soheil_create_faq_page() {
    $slug = 'faq';
    if ( null === get_page_by_path( $slug ) ) {
        wp_insert_post( array(
            'post_title'   => __( 'FAQ', 'soheil' ),
            'post_name'    => $slug,
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'page_template' => 'page-faq.php',
        ) );
    }
}
add_action( 'after_switch_theme', 'soheil_create_faq_page' );

/**
 * Auto-create the Privacy Policy page on theme activation.
 */
function soheil_create_privacy_policy_page() {
    $slug = 'privacy-policy';
    if ( null === get_page_by_path( $slug ) ) {
        wp_insert_post( array(
            'post_title'   => __( 'Privacy Policy', 'soheil' ),
            'post_name'    => $slug,
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'page_template' => 'page-privacy-policy.php',
        ) );
    }
}
add_action( 'after_switch_theme', 'soheil_create_privacy_policy_page' );

/**
 * Auto-create the Terms & Conditions page on theme activation.
 */
function soheil_create_terms_conditions_page() {
    $slug = 'terms-conditions';
    if ( null === get_page_by_path( $slug ) ) {
        wp_insert_post( array(
            'post_title'   => __( 'Terms & Conditions', 'soheil' ),
            'post_name'    => $slug,
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'page_template' => 'page-terms-conditions.php',
        ) );
    }
}
add_action( 'after_switch_theme', 'soheil_create_terms_conditions_page' );

/**
 * Register AMP endpoint and template handling.
 */
function soheil_add_amp_endpoint() {
    add_rewrite_endpoint( 'amp', EP_PERMALINK );
}
add_action( 'init', 'soheil_add_amp_endpoint' );

function soheil_amp_query_vars( $vars ) {
    $vars[] = 'amp';
    return $vars;
}
add_filter( 'query_vars', 'soheil_amp_query_vars' );

function soheil_amp_template( $template ) {
    if ( get_query_var( 'amp' ) && is_single() ) {
        $amp = locate_template( 'single-amp.php' );
        if ( $amp ) {
            return $amp;
        }
    }
    return $template;
}
add_filter( 'template_include', 'soheil_amp_template' );

function soheil_flush_rewrites() {
    soheil_add_amp_endpoint();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'soheil_flush_rewrites' );

function soheil_reading_time() {
    $content = get_post_field( 'post_content', get_the_ID() );
    $word_count = str_word_count( wp_strip_all_tags( $content ) );
    $minutes = ceil( $word_count / 200 );
    return sprintf( _n( '%s min read', '%s mins read', $minutes, 'soheil' ), $minutes );
}

/**
 * Store post headings for quick access.
 */
function soheil_save_headings( $post_id, $post, $update ) {
    if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
        return;
    }

    $headings = array();
    if ( preg_match_all( '/<h[1-6][^>]*>(.*?)<\/h[1-6]>/', $post->post_content, $matches ) ) {
        foreach ( $matches[1] as $heading ) {
            $headings[] = wp_strip_all_tags( $heading );
        }
    }

    update_post_meta( $post_id, 'soheil_headings', implode( "\n", $headings ) );
}
add_action( 'save_post', 'soheil_save_headings', 10, 3 );

/**
 * Clear cached search results.
 */
function soheil_clear_search_transients( $post_id = 0 ) {
    if ( $post_id && ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) ) {
        return;
    }

    global $wpdb;
    $like       = $wpdb->esc_like( 'soheil_search_' ) . '%';
    $transients = $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s", '_transient_' . $like ) );

    foreach ( $transients as $option ) {
        $key = substr( $option, strlen( '_transient_' ) );
        delete_transient( $key );
    }

    if ( is_multisite() ) {
        $transients = $wpdb->get_col( $wpdb->prepare( "SELECT meta_key FROM {$wpdb->sitemeta} WHERE meta_key LIKE %s", '_site_transient_' . $like ) );
        foreach ( $transients as $option ) {
            $key = substr( $option, strlen( '_site_transient_' ) );
            delete_site_transient( $key );
        }
    }
}

add_action( 'save_post', 'soheil_clear_search_transients', 20 );
add_action( 'deleted_post', 'soheil_clear_search_transients' );

/**
 * Log a search term and result count.
 *
 * @param string $term  Search term.
 * @param int    $count Number of results.
 */
function soheil_log_search( $term, $count ) {
    $enabled = apply_filters( 'soheil_enable_search_logging', true );
    if ( ! $enabled ) {
        return;
    }

    $logs   = get_option( 'soheil_search_logs', array() );
    $logs[] = array(
        'time'  => current_time( 'mysql' ),
        'term'  => $term,
        'count' => (int) $count,
    );

    update_option( 'soheil_search_logs', $logs );
}

/**
 * REST API endpoint for live search.
 */
function soheil_rest_search( WP_REST_Request $request ) {
    $term       = sanitize_text_field( $request->get_param( 'q' ) );
    $post_types = $request->get_param( 'post_type' );
    if ( ! $post_types ) {
        $post_types = $request->get_param( 'type' );
    }
    $post_types = $post_types ? array_map( 'sanitize_text_field', (array) $post_types ) : array( 'post', 'page' );
    $categories = $request->get_param( 'category' );
    $categories = $categories ? array_map( 'sanitize_text_field', (array) $categories ) : array();
    $ids        = $request->get_param( 'ids' );
    $ids        = $ids ? array_map( 'intval', explode( ',', $ids ) ) : array();
    $fuzzy      = (bool) $request->get_param( 'fuzzy' );
    $page       = max( 1, (int) $request->get_param( 'page' ) );
    $per_page   = (int) $request->get_param( 'per_page' );
    if ( ! $per_page ) {
        $per_page = $fuzzy ? 20 : 5;
    } else {
        $per_page = max( 1, min( 20, $per_page ) );
    }

    $cache_key = 'soheil_search_' . md5( $term . '|' . implode( ',', $post_types ) . '|' . implode( ',', $categories ) . '|' . implode( ',', $ids ) . '|' . (int) $fuzzy . '|' . $page . '|' . $per_page );
    $cached    = get_transient( $cache_key );
    if ( false !== $cached ) {
        return rest_ensure_response( $cached );
    }

    $args = array(
        's'              => $term,
        'post_type'      => $post_types,
        'posts_per_page' => $per_page,
        'paged'          => $page,
        'orderby'        => $fuzzy ? 'title' : 'relevance',
    );
    if ( ! empty( $categories ) ) {
        $args['category_name'] = implode( ',', $categories );
    }

    if ( ! empty( $ids ) ) {
        $args['post__in'] = $ids;
        $args['orderby']  = 'post__in';
    }

    $query   = new WP_Query( $args );
    $results = array();

    foreach ( $query->posts as $post ) {
        $item = array(
            'id'       => $post->ID,
            'title'    => get_the_title( $post ),
            'link'     => get_permalink( $post ),
            'headings' => get_post_meta( $post->ID, 'soheil_headings', true ),
        );

        if ( $fuzzy ) {
            $item['score'] = levenshtein( mb_strtolower( $term ), mb_strtolower( $post->post_title ) );
        }

        $results[] = $item;
    }

    if ( $fuzzy ) {
        usort(
            $results,
            function ( $a, $b ) {
                return $a['score'] <=> $b['score'];
            }
        );
        $results = array_slice( $results, 0, 5 );
        foreach ( $results as &$r ) {
            unset( $r['score'] );
        }
        unset( $r );
    }

    wp_reset_postdata();

    $response = array(
        'items'       => $results,
        'total_pages' => (int) $query->max_num_pages,
    );

    set_transient( $cache_key, $response, 10 * MINUTE_IN_SECONDS );

    soheil_log_search( $term, $query->found_posts );

    return rest_ensure_response( $response );
}

add_action(
    'rest_api_init',
    function () {
        register_rest_route(
            'soheil/v1',
            '/search',
            array(
                'methods'             => WP_REST_Server::READABLE,
                'callback'            => 'soheil_rest_search',
                'permission_callback' => '__return_true',
            )
        );
    }
);

/**
 * Output a simple navigation when no menu is assigned.
 *
 * @param array $args Menu arguments.
 */
function soheil_menu_fallback( $args ) {
    $class = isset( $args['menu_class'] ) ? $args['menu_class'] : '';
    echo '<ul class="' . esc_attr( $class ) . '">';
    echo '<li><a href="' . esc_url( get_permalink( get_option( 'page_for_posts' ) ) ) . '">' . esc_html__( 'Articles', 'soheil' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'About', 'soheil' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact', 'soheil' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/faq/' ) ) . '">' . esc_html__( 'FAQ', 'soheil' ) . '</a></li>';
    echo '</ul>';
}

