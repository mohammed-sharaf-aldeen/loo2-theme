<?php
/**
 * Theme Setup - Registers theme support, menus, and sidebars
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function loo2_theme_setup() {
    // Make theme available for translation
    load_theme_textdomain( 'loo2', get_template_directory() . '/languages' );

    // Add default posts and comments RSS feed links to head
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails
    add_theme_support( 'post-thumbnails' );

    // Custom image sizes for products
    add_image_size( 'loo2-product-card', 300, 400, true );
    add_image_size( 'loo2-hero', 1440, 600, true );
    add_image_size( 'loo2-category', 400, 300, true );

    // Register Navigation Menus
    register_nav_menus(
        array(
            'primary'        => __( 'القائمة الرئيسية', 'loo2' ),
            'footer-1'       => __( 'الفوتر - الشركة', 'loo2' ),
            'footer-2'       => __( 'الفوتر - شراء', 'loo2' ),
            'footer-3'       => __( 'الفوتر - مساعدة', 'loo2' ),
            'footer-4'       => __( 'الفوتر - المجتمع', 'loo2' ),
            'footer-social'  => __( 'الفوتر - التواصل الاجتماعي', 'loo2' ),
        )
    );

    // Switch default core markup to valid HTML5
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    // Add theme support for selective refresh for widgets
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Add support for editor styles
    add_theme_support( 'editor-styles' );

    // Add support for responsive embedded content
    add_theme_support( 'responsive-embeds' );

    // Add support for custom logo
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 60,
            'width'       => 200,
            'flex-height' => true,
            'flex-width'  => true,
        )
    );

    // WooCommerce support
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'loo2_theme_setup' );

/**
 * Register widget areas.
 */
function loo2_widgets_init() {
    register_sidebar(
        array(
            'name'          => __( 'Footer Column 1', 'loo2' ),
            'id'            => 'footer-1',
            'description'   => __( 'Footer widgets area 1', 'loo2' ),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title font-bold text-white text-lg mb-4">',
            'after_title'   => '</h3>',
        )
    );

    register_sidebar(
        array(
            'name'          => __( 'Footer Column 2', 'loo2' ),
            'id'            => 'footer-2',
            'description'   => __( 'Footer widgets area 2', 'loo2' ),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title font-bold text-white text-lg mb-4">',
            'after_title'   => '</h3>',
        )
    );

    register_sidebar(
        array(
            'name'          => __( 'Shop Sidebar', 'loo2' ),
            'id'            => 'shop-sidebar',
            'description'   => __( 'Sidebar for shop pages', 'loo2' ),
            'before_widget' => '<div id="%1$s" class="widget %2$s mb-6">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title font-bold text-lg mb-4">',
            'after_title'   => '</h3>',
        )
    );
}
add_action( 'widgets_init', 'loo2_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function loo2_scripts() {
    $theme_version = wp_get_theme()->get( 'Version' );
    
    // Main stylesheet (compiled Tailwind)
    wp_enqueue_style(
        'loo2-style',
        get_stylesheet_uri(),
        array(),
        $theme_version
    );

    // Google Fonts - Almarai & Tajawal
    wp_enqueue_style(
        'loo2-google-fonts',
        'https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&family=Tajawal:wght@300;400;500;700;800;900&display=swap',
        array(),
        null
    );

    // Material Symbols
    wp_enqueue_style(
        'loo2-material-symbols',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap',
        array(),
        null
    );

    // Splide.js CSS
    wp_enqueue_style(
        'splide',
        'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css',
        array(),
        '4.1.4'
    );

    // FontAwesome Free 6
    wp_enqueue_style(
        'loo2-fontawesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        array(),
        '6.5.1'
    );

    // Alpine.js (deferred)
    wp_enqueue_script(
        'alpinejs',
        'https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js',
        array(),
        '3.13.0',
        true
    );

    // Splide.js
    wp_enqueue_script(
        'splide',
        'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js',
        array(),
        '4.1.4',
        true
    );

    // Splide Auto Scroll Extension
    wp_enqueue_script(
        'splide-auto-scroll',
        'https://cdn.jsdelivr.net/npm/@splidejs/splide-extension-auto-scroll@0.5.3/dist/js/splide-extension-auto-scroll.min.js',
        array( 'splide' ),
        '0.5.3',
        true
    );

    // Theme JavaScript
    wp_enqueue_script(
        'loo2-theme',
        get_template_directory_uri() . '/js/theme.js',
        array( 'splide', 'splide-auto-scroll' ),
        $theme_version,
        true
    );

    // Localize script for AJAX
    wp_localize_script(
        'loo2-theme',
        'loo2Ajax',
        array(
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'loo2_ajax_nonce' ),
        )
    );

    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'loo2_scripts' );

/**
 * Add defer attribute to specific scripts.
 */
function loo2_defer_scripts( $tag, $handle, $src ) {
    $defer_scripts = array( 'alpinejs', 'splide', 'splide-auto-scroll', 'loo2-theme' );

    if ( in_array( $handle, $defer_scripts, true ) ) {
        return str_replace( ' src', ' defer src', $tag );
    }

    return $tag;
}
add_filter( 'script_loader_tag', 'loo2_defer_scripts', 10, 3 );

/**
 * Add RTL and dark mode classes to html element.
 */
function loo2_html_attributes( $output ) {
    return $output . ' class="dark"';
}
// add_filter( 'language_attributes', 'loo2_html_attributes' );

/**
 * Add custom body classes.
 */
function loo2_body_classes( $classes ) {
    // Add class for RTL
    if ( is_rtl() ) {
        $classes[] = 'rtl';
    }

    // Add class for WooCommerce pages
    if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
        $classes[] = 'woocommerce-page';
    }

    return $classes;
}
add_filter( 'body_class', 'loo2_body_classes' );
