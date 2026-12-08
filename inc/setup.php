<?php
function boodoo_wp_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'boodoo-wp' ),
    ) );
}
add_action( 'after_setup_theme', 'boodoo_wp_setup' );
