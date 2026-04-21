<?php
function ar_rahman_academy_enqueue_styles() {
    wp_enqueue_style( 'ar-rahman-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version') );
}
add_action( 'wp_enqueue_scripts', 'ar_rahman_academy_enqueue_styles' );

function ar_rahman_academy_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'ar-rahman-academy' ),
    ) );
}
add_action( 'after_setup_theme', 'ar_rahman_academy_setup' );
?>
