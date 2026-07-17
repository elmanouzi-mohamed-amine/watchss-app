<?php
/**
 * Enqueue script and styles for the child theme.
 */
function woodmart_child_enqueue_styles() {
    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array( 'woodmart-style' ), woodmart_get_theme_info( 'Version' ) );
    wp_enqueue_style( 'woodmart-child-homepage', get_stylesheet_directory_uri() . '/assets/css/homepage.css', array( 'child-style' ), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'woodmart_child_enqueue_styles', 1000 );

/**
 * Use custom templates for the requested boutique pages without touching the Shop page.
 */
function woodmart_child_page_template( $template ) {
    $target_pages = array( 'home', 'abaout-us', 'about-us', 'contact-us', 'faq', 'track-order', 'wishlist' );

    if ( is_front_page() && file_exists( get_stylesheet_directory() . '/front-page.php' ) ) {
        return get_stylesheet_directory() . '/front-page.php';
    }

    if ( is_page( $target_pages ) && file_exists( get_stylesheet_directory() . '/page-luxury.php' ) ) {
        return get_stylesheet_directory() . '/page-luxury.php';
    }

    return $template;
}
add_filter( 'template_include', 'woodmart_child_page_template' );