<?php

namespace SkyndaFynda;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * SkyndaFyndas egen sida under WooCommerce menyn.
 */

class AdminPage
{
    public const SLUG = 'skyndafynda';

    public function register(): void
    {
        add_action('admin_menu', [$this, 'add_menu']);
    }

    public function add_menu(): void
    {
        add_submenu_page(
            'woocommerce',
            'SkyndaFynda',
            'SkyndaFynda',
            'manage_woocommerce',
            self::SLUG,
            [$this, 'render']
        );
    }

    public function render(): void
    {
        // Bara plagg som är publicerade och finns i lager (sålda visas inte)
        $products = wc_get_products([
            'status'       => 'publish',
            'stock_status' => 'instock',
            'limit'        => -1,
        ]);

        // Plaggen som legat längst först
        usort($products, function ($a, $b) {
            return (ProductData::days_since_intake($b) ?? -1)
                <=> (ProductData::days_since_intake($a) ?? -1);
        });

        require SF_PLUGIN_DIR . 'templates/overview-page.php';
    }
}
