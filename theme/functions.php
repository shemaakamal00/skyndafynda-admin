<?php
if (!defined('ABSPATH')) {
    exit;
}

require_once get_template_directory() . '/inc/gtm.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    register_nav_menus([
        'main' => 'Huvudmeny',
    ]);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'skyndafynda-theme',
        get_template_directory_uri() . '/assets/css/theme.css',
        [],
        wp_get_theme()->get('Version')
    );
});

// Tar bort "REA" från produktkort och produktsida.
add_action('init', function () {
    remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);
    remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10);
});

// Etiketterna "Sänkt!" och "Sista chansen"
add_action('woocommerce_before_shop_loop_item_title', 'skyndafynda_price_badge', 10);
add_action('woocommerce_before_single_product_summary', 'skyndafynda_price_badge', 10);

function skyndafynda_price_badge(): void
{
    global $product;

    if (!$product instanceof WC_Product) {
        return;
    }

    $floor = class_exists('SkyndaFynda\ProductData')
        ? SkyndaFynda\ProductData::floor_price($product)
        : null;

    if ($floor !== null && $product->is_on_sale() && (float) $product->get_price() <= $floor) {
        echo '<span class="sf-badge sf-badge--last">Sista chansen</span>';
    } elseif ($product->is_on_sale()) {
        echo '<span class="sf-badge">Sänkt!</span>';
    }
}
