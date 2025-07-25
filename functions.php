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
    $handle = 'soheil-style';
    $src    = get_stylesheet_uri();
    wp_register_style( $handle, $src, array(), null );
    wp_enqueue_style( $handle );
}
add_action( 'wp_enqueue_scripts', 'soheil_enqueue_assets' );
