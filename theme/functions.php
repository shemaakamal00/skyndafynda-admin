<?php
if (!defined('ABSPATH')) {
    exit;
}

require_once get_template_directory() . '/inc/gtm.php';
require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/woocommerce.php';
require_once get_template_directory() . '/inc/home-helpers.php';

// Funktioner som temat stöder
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    register_nav_menus([
        'main' => 'Huvudmeny',
    ]);
});

// Typsnitt och temats CSS
add_action('wp_enqueue_scripts', function () {
    $version = wp_get_theme()->get('Version');

    wp_enqueue_style(
        'skyndafynda-fonts',
        'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500&family=Inter:wght@400;500;600&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'skyndafynda-theme',
        get_template_directory_uri() . '/assets/css/theme.css',
        ['skyndafynda-fonts'],
        $version
    );
});
