<?php

namespace SkyndaFynda;

use WC_Product;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Fälten "Inlämnad" och "Lägsta pris" på produktsidan i admin.
 */

class ProductFields
{
    public function register(): void
    {
        add_action('woocommerce_product_options_general_product_data', [$this, 'render']);
        add_action('woocommerce_admin_process_product_object', [$this, 'save']);
    }

    public function render(): void
    {
        woocommerce_wp_text_input([
            'id' => ProductData::INTAKE_DATE,
            'label' => 'Inlämnad',
            'type' => 'date',
            'desc_tip' => true,
            'description' => 'Datum då plagget lämnades in.',
        ]);

        woocommerce_wp_text_input([
            'id' => ProductData::FLOOR_PRICE,
            'label' => 'Lägsta pris (kr)',
            'data_type' => 'price',
            'desc_tip' => true,
            'description' => 'Lägsta pris som säljaren har godkänt.',
        ]);
    }

    public function save(WC_Product $product): void
    {
        // Inlämningsdatum
        if (isset($_POST[ProductData::INTAKE_DATE])) {
            $date = sanitize_text_field(wp_unslash($_POST[ProductData::INTAKE_DATE]));

            // Spara bara tomt värde eller ett riktigt datum (ÅÅÅÅ-MM-DD)
            if ($date === '' || preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                $product->update_meta_data(ProductData::INTAKE_DATE, $date);
            }
        }

        // Lägsta pris
        if (isset($_POST[ProductData::FLOOR_PRICE])) {
            $old_floor = $product->get_meta(ProductData::FLOOR_PRICE);
            $new_floor = wc_format_decimal(wp_unslash($_POST[ProductData::FLOOR_PRICE]));

            // Inget har ändrats, så det finns inget att spara eller logga
            if ((string) $old_floor === (string) $new_floor) {
                return;
            }

            // Lägsta pris får inte vara högre än priset
            $price = (float) $product->get_regular_price();

            if ($new_floor !== '' && $price > 0 && (float) $new_floor > $price) {
                Logger::log(Logger::ACTION_FLOOR_UPDATED, Logger::STATUS_SKIPPED, [
                    'product_id' => $product->get_id(),
                    'old_value'  => $old_floor !== '' ? $old_floor : null,
                    'new_value'  => $new_floor,
                    'message'    => 'Lägsta pris kan inte vara högre än priset. Ändringen sparades inte.',
                ]);
                return;
            }

            $product->update_meta_data(ProductData::FLOOR_PRICE, $new_floor);

            Logger::log(Logger::ACTION_FLOOR_UPDATED, Logger::STATUS_SUCCESS, [
                'product_id' => $product->get_id(),
                'old_value'  => $old_floor !== '' ? $old_floor : null,
                'new_value'  => $new_floor !== '' ? $new_floor : null,
                'message'    => 'Lägsta pris ändrat på produktsidan',
            ]);
        }
    }
}
