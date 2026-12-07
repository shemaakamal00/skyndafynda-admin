<?php
namespace SkyndaFynda;

if (!defined('ABSPATH')) {
    exit;
}


/**
 * Skapar och uppdaterar pluginets databastabell
 */

class Installer
{
    public const DB_VERSION = '1.0';
    public const OPTION = 'sf_db_version';

    public static function install(): void
    {
        global $wpdb;

        $table   = Logger::table_name();
        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            batch_id varchar(36) DEFAULT NULL,
            product_id bigint(20) unsigned DEFAULT NULL,
            action varchar(50) NOT NULL,
            status varchar(20) NOT NULL,
            old_value varchar(255) DEFAULT NULL,
            new_value varchar(255) DEFAULT NULL,
            message text DEFAULT NULL,
            user_id bigint(20) unsigned DEFAULT NULL,
            created_at datetime NOT NULL,
            PRIMARY KEY  (id),
            KEY batch_id (batch_id),
            KEY product_id (product_id)
        ) $charset;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);

        update_option(self::OPTION, self::DB_VERSION);
    }

    public static function maybe_upgrade(): void
    {
        if (get_option(self::OPTION) !== self::DB_VERSION) {
            self::install();
        }
    }
}