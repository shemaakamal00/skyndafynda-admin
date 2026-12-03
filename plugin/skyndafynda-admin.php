<?php

/** 
 * Plugin Name: SkyndaFynda Admin
 * Description: Sänka priser på flera plagg samtidigt, med säljarens lägsta pris som gräns
 * Version: 0.1.0
 * Author: Shemaa Kamal
 * Requires Plugins: woocommerce
 */

// Stoppar om någon försöker öppna filen direkt i webbläsaren
if (!defined('ABSPATH')) {
    exit;
}

// 1. Visar fälkten på produktsidan (i filen "General")
add_action('woocommerce_product_options_general_product_data', 'sf_render_product_fields');

function sf_render_product_fields()
{
    woocommerce_wp_text_input([
        'id' => '_sf_intake_date',
        'label' => 'Inlämnad',
        'type' => 'date',
        'desc_tip'  => true,
        'description' => 'Datum då plagget lämnades in.',
    ]);

    woocommerce_wp_text_input([
        'id' => '_sf_floor_price',
        'label' => 'Lägsta pris (kr)',
        'data_type' => 'price',
        'desc_tip' => true,
        'description' => 'Lägsta pris som säljaren har godkänt.'
    ]);
}

// 2. Sparar fälten när produkten sparas
add_action('woocommerce_admin_process_product_object', 'sf_save_product_fields');

function sf_save_product_fields(WC_Product $product)
{
    if (isset($_POST['_sf_intake_date'])) {
        $date = sanitize_text_field(wp_unslash($_POST['_sf_intake_date']));

        // Sparar bara tomt värde eller ett riktigt datum med format ÅÅÅÅ-MM-DD
        if ($date === '' || preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $product->update_meta_data('_sf_intake_date', $date);
        }
    }

    if (isset($_POST['_sf_floor_price'])) {
        $floor = wc_format_decimal(wp_unslash($_POST['_sf_floor_price']));
        $product->update_meta_data('_sf_floor_price', $floor);
    }
}
