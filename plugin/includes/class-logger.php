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
    public const ACTION_FLOOR_UPDATED = 'floor_price_updated';
    public const ACTION_PRICE_LOWERED = 'price_lowered';
    public const ACTION_UNDONE = 'batch_undone';

    public static function table_name(): string
    {
        global $wpdb;
        return $wpdb->prefix . 'sf_log';
    }

    public static function log(string $action, string $status, array $data = []): void
    {
        global $wpdb;

        $wpdb->insert(self::table_name(), [
            'batch_id' => $data['batch_id'] ?? null,
            'product_id' => $data['product_id'] ?? null,
            'action' => $action,
            'status' => $status,
            'old_value' => $data['old_value'] ?? null,
            'new_value' => $data['new_value'] ?? null,
            'message' => $data['message'] ?? null,
            'user_id' => get_current_user_id() ?: null,
            'created_at' => current_time('mysql'),
        ]);
    }

    /**
     * Hämtar loggrader, nyast först. $filters kan innehålla batch och product_id
     */
    public static function get_entries(array $filters = [], int $limit = 50, int $offset = 0): array
    {
        global $wpdb;

        [$where, $params] = self::build_where($filters);
        $table = self::table_name();

        $sql = "SELECT * FROM $table $where ORDER BY created_at DESC, id DESC LIMIT %d OFFSET %d";
        $params[] = $limit;
        $params[] = $offset;

        return $wpdb->get_results($wpdb->prepare($sql, ...$params));
    }

    public static function count_entries(array $filters = []): int
    {
        global $wpdb;

        [$where, $params] = self::build_where($filters);
        $table = self::table_name();
        $sql = "SELECT COUNT(*) FROM $table $where";

        $count = $params ? $wpdb->get_var($wpdb->prepare($sql, ...$params)) : $wpdb->get_var($sql);

        return (int) $count;
    }

    // Bygger WHERE delen av SQL frågan utifrån filtren
    private static function build_where(array $filters): array
    {
        $conditions = [];
        $params = [];

        if (!empty($filters['batch_id'])) {
            $conditions[] = 'batch_id = %s';
            $params[] = $filters['batch_id'];
        }

        if (!empty($filters['product_id'])) {
            $conditions[] = 'product_id = %d';
            $params[] = (int) $filters['product_id'];
        }

        if (!empty($filters['action'])) {
            $conditions[] = 'action = %s';
            $params[]     = $filters['action'];
        }

        if (!empty($filters['status'])) {
            $conditions[] = 'status = %s';
            $params[]     = $filters['status'];
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        return [$where, $params];
    }

    public static function action_label(string $action): string
    {
        $labels = [
            self::ACTION_FLOOR_UPDATED => 'Lägsta pris ändrat',
            self::ACTION_PRICE_LOWERED => 'Pris sänkt',
            self::ACTION_UNDONE        => 'Prissänkning ångrad',
        ];

        return $labels[$action] ?? $action;
    }

    public static function status_label(string $status): string
    {
        $labels = [
            self::STATUS_SUCCESS => 'Klart',
            self::STATUS_SKIPPED => 'Hoppades över',
            self::STATUS_ERROR => 'Fel',
        ];

        return $labels[$status] ?? $status;
    }
}
