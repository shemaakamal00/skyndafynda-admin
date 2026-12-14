<?php

namespace SkyndaFynda;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Loggsidan: Visar allt som pluginet har gjort.
 */

class LogPage
{
    public const SLUG = 'skyndafynda-log';
    public const PER_PAGE = 50;

    public function register(): void
    {
        add_action('admin_menu', [$this, 'add_menu']);
    }

    public function add_menu(): void
    {
        add_submenu_page(
            'woocommerce',
            'SkyndaFynda historik',
            'SkyndaFynda historik',
            'manage_woocommerce',
            self::SLUG,
            [$this, 'render']
        );
    }

    public function render(): void
    {
        $filters = [
            'batch_id' => isset($_GET['batch_id']) ? sanitize_text_field(wp_unslash($_GET['batch_id'])) : '',
            'product_id' => isset($_GET['product_id']) ? absint($_GET['product_id']) : 0,
        ];
        $paged = isset($_GET['paged']) ? max(1, absint($_GET['paged'])) : 1;

        // Antal plagg som fick nytt pris, när admin kommer direkt från en prissänkning
        $lowered = isset($_GET['lowered']) ? absint($_GET['lowered']) : null;
        $undone   = isset($_GET['undone']) ? absint($_GET['undone']) : null;
        $can_undo = $filters['batch_id'] !== '' && PriceUndo::can_undo($filters['batch_id']);

        $total = Logger::count_entries($filters);
        $total_pages = (int) ceil($total / self::PER_PAGE);
        $entries = Logger::get_entries($filters, self::PER_PAGE, ($paged - 1) * self::PER_PAGE);

        require SF_PLUGIN_DIR . 'templates/log-page.php';
    }

    public static function url(array $args = []): string
    {
        return add_query_arg(array_merge(['page' => self::SLUG], $args), admin_url('admin.php'));
    }
}
