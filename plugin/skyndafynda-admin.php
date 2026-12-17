<?php

/** 
 * Plugin Name: SkyndaFynda Admin
 * Description: Sänk priser på flera plagg samtidigt, med säljarens lägsta pris som gräns.
 * Version: 0.2.0
 * Author: Shemaa Kamal
 * Requires Plugins: woocommerce
 */

// Stoppar om någon försöker öppna filen direkt i webbläsaren
if (!defined('ABSPATH')) {
    exit;
}

define('SF_VERSION', '0.2.0');
define('SF_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SF_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once SF_PLUGIN_DIR . 'includes/class-logger.php';
require_once SF_PLUGIN_DIR . 'includes/class-installer.php';
require_once SF_PLUGIN_DIR . 'includes/class-product-data.php';
require_once SF_PLUGIN_DIR . 'includes/class-product-fields.php';
require_once SF_PLUGIN_DIR . 'includes/class-admin-page.php';
require_once SF_PLUGIN_DIR . 'includes/class-log-page.php';
require_once SF_PLUGIN_DIR . 'includes/class-assets.php';
require_once SF_PLUGIN_DIR . 'includes/class-price-rule.php';
require_once SF_PLUGIN_DIR . 'includes/class-price-lowering.php';
require_once SF_PLUGIN_DIR . 'includes/class-price-undo.php';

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
    (new SkyndaFynda\LogPage())->register();
    (new SkyndaFynda\Assets())->register();
    (new SkyndaFynda\PriceLowering())->register();
    (new SkyndaFynda\PriceUndo())->register();
});
