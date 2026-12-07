<?php

namespace SkyndaFynda;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Sparar allt som pluginet gör i tabellen wp_sf_log.
 */
class Logger
{
    public const STATUS_SUCCESS = 'success';
    public const STATUS_SKIPPED = 'skipped';
    public const STATUS_ERROR = 'error';

    public static function table_name(): string
    {
        global $wpdb;
        return $wpdb->prefix . 'sf_log';
    }

    public static function log(string $action, string $status, array $data = []): void
    {
        global $wpdb;

        $wpdb->insert(self::table_name(), [
            'batch_id'   => $data['batch_id'] ?? null,
            'product_id' => $data['product_id'] ?? null,
            'action'     => $action,
            'status'     => $status,
            'old_value'  => $data['old_value'] ?? null,
            'new_value'  => $data['new_value'] ?? null,
            'message'    => $data['message'] ?? null,
            'user_id'    => get_current_user_id() ?: null,
            'created_at' => current_time('mysql'),
        ]);
    }
}
