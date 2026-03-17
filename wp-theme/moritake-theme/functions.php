<?php

// ============================================
// CSS and JS files
// ============================================
// This is like your <link> and <script> tags in HTML.
// WordPress uses this function to load them properly.

function moritake_load_assets() {

    // --- CSS ---
    // Your main stylesheet (lib/css/main.css)
    wp_enqueue_style('main-css', get_template_directory_uri() . '/lib/css/main.css');

    // Google Fonts (Poppins)
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

    // --- JS ---
    // jQuery is already included in WordPress, so we just need to load it
    wp_enqueue_script('jquery');

    // GSAP (only on the home page since that's where animations are)
    if ( is_front_page() ) {
        wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), null, true);
        wp_enqueue_script('gsap-scroll', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js', array('gsap'), null, true);
    }

    // Your main.js
    wp_enqueue_script('main-js', get_template_directory_uri() . '/lib/js/main.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'moritake_load_assets');


// ============================================
// Navigation Menu
// ============================================
// This lets you manage your menu from WordPress admin > Appearance > Menus

function moritake_setup() {
    register_nav_menus(array(
        'main-menu' => 'Main Navigation',
    ));
}
add_action('after_setup_theme', 'moritake_setup');
