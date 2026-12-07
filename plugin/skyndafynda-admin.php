<?php

/** 
 * Plugin Name: SkyndaFynda Admin
 * Description: Sänk priser på flera plagg samtidigt, med säljarens lägsta pris som gräns.
 * Version: 0.1.0
 * Author: Shemaa Kamal
 * Requires Plugins: woocommerce
 */

// Stoppar om någon försöker öppna filen direkt i webbläsaren
if (!defined('ABSPATH')) {
    exit;
}

define('SF_PLUGIN_DIR', plugin_dir_path(__FILE__));

require_once SF_PLUGIN_DIR . 'includes/class-logger.php';
require_once SF_PLUGIN_DIR . 'includes/class-installer.php';
require_once SF_PLUGIN_DIR . 'includes/class-product-data.php';
require_once SF_PLUGIN_DIR . 'includes/class-product-fields.php';
require_once SF_PLUGIN_DIR . 'includes/class-admin-page.php';

// Skapar tabellen när pluginet aktiveras
register_activation_hook(__FILE__, [SkyndaFynda\Installer::class, 'install']);

// Startar pluginet när alla plugins är laddade
add_action('plugins_loaded', function () {
    if (!class_exists('WooCommerce')) {
        return;
    }
    SkyndaFynda\Installer::maybe_upgrade();
    (new SkyndaFynda\ProductFields())->register();
    (new SkyndaFynda\AdminPage())->register();
});
