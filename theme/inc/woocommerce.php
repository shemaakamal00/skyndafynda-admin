<?php
if (!defined('ABSPATH')) {
    exit;
}

// Ta bort WooCommerce egen "Rea!"-etikett och köpknappen i produktrutnätet
add_action('init', function () {
    remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);
    remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10);
    remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);
});

// Fyra plagg per rad i butiken
add_filter('loop_shop_columns', function () {
    return 4;
});

// Etiketterna "Sänkt!" och "Sista chansen"
add_action('woocommerce_before_shop_loop_item_title', 'skyndafynda_price_badge', 10);
add_action('woocommerce_single_product_summary', 'skyndafynda_price_badge', 4);

function skyndafynda_price_badge(): void
{
    global $product;

    if (!$product instanceof WC_Product || !$product->is_on_sale()) {
        return;
    }

    // Lägsta pris kommer från pluginet. Är det avstängt visas bara "Sänkt!".
    $floor = class_exists('SkyndaFynda\ProductData')
        ? SkyndaFynda\ProductData::floor_price($product)
        : null;

    if ($floor !== null && (float) $product->get_price() <= $floor) {
        echo '<span class="sf-badge sf-badge--last">Sista chansen</span>';
    } else {
        echo '<span class="sf-badge">Sänkt!</span>';
    }
}

// "Har hängt här i 119 dagar" under namnet
add_action('woocommerce_after_shop_loop_item_title', 'skyndafynda_days_on_rail', 5);
add_action('woocommerce_single_product_summary', 'skyndafynda_days_on_rail', 6);

function skyndafynda_days_on_rail(): void
{
    global $product;

    if (!$product instanceof WC_Product || !class_exists('SkyndaFynda\ProductData')) {
        return;
    }

    $days = SkyndaFynda\ProductData::days_since_intake($product);

    if ($days === null) {
        return;
    }

    if ($days === 0) {
        $text = 'Nyinlämnad idag';
    } else {
        $text = sprintf('Har hängt här i %d %s', $days, $days === 1 ? 'dag' : 'dagar');
    }

    echo '<p class="sf-days">' . esc_html($text) . '</p>';
}
