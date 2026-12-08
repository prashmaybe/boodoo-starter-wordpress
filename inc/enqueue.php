<?php
define( 'BOODOO_USE_CDN', false ); // Set to true to load from CDN instead of node_modules
define( 'BOODOO_VERSION', '1.4.0' );

function boodoo_wp_enqueue_assets() {
    if ( BOODOO_USE_CDN ) {
        $css_url = 'https://cdn.jsdelivr.net/npm/boodoo@' . BOODOO_VERSION . '/dist/css/boodoo.min.css';
        $js_url  = 'https://cdn.jsdelivr.net/npm/boodoo@' . BOODOO_VERSION . '/dist/js/boodoo.min.js';
    } else {
        $css_url = get_template_directory_uri() . '/node_modules/boodoo/dist/css/boodoo.min.css';
        $js_url  = get_template_directory_uri() . '/node_modules/boodoo/dist/js/boodoo.min.js';
    }

    wp_enqueue_style( 'boodoo-core', $css_url, array(), BOODOO_VERSION );
    wp_enqueue_style( 'boodoo-wp-overrides', get_template_directory_uri() . '/assets/css/wp-overrides.css', array( 'boodoo-core' ), BOODOO_VERSION );

    wp_enqueue_script( 'boodoo-core-js', $js_url, array(), BOODOO_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'boodoo_wp_enqueue_assets' );
