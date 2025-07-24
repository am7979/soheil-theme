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
    load_theme_textdomain( 'soheil', get_template_directory() . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
}
endif;
add_action( 'after_setup_theme', 'soheil_setup' );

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
