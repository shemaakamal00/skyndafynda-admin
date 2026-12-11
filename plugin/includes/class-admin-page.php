<?php

namespace SkyndaFynda;

use InvalidArgumentException;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Översikten över plagg till salu och förhandsvisningen av prissänkningen.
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

    // Visar förhandsvisningen om formuläret skickats, annars översikten
    public function render(): void
    {
        if (isset($_POST['sf_view']) && $_POST['sf_view'] === 'preview') {
            $this->render_preview();
            return;
        }

        $this->render_overview();
    }

    private function render_overview(?string $error = null): void
    {
        $filters = $this->read_filters();
        $products = $this->find_products($filters);
        $categories = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true]);

        if (is_wp_error($categories)) {
            $categories = [];
        }

        require SF_PLUGIN_DIR . 'templates/overview-page.php';
    }

    private function read_filters(): array
    {
        return [
            'category' => isset($_GET['category']) ? sanitize_title(wp_unslash($_GET['category'])) : '',
            'min_days' => isset($_GET['min_days']) ? absint($_GET['min_days']) : 0,
        ];
    }

    private function find_products(array $filters): array
    {
        $args = [
            'status' => 'publish',
            'stock_status' => 'instock',
            'limit' => -1,
        ];

        if ($filters['category'] !== '') {
            $args['category'] = [$filters['category']];
        }

        $products = wc_get_products($args);

        // Endast plagg som legat ute i minst X dagar
        if ($filters['min_days'] > 0) {
            $products = array_filter($products, function ($product) use ($filters) {
                return (ProductData::days_since_intake($product) ?? -1) >= $filters['min_days'];
            });
        }

        // Plaggen som har legat längst först
        usort($products, function ($a, $b) {
            return (ProductData::days_since_intake($b) ?? -1)
                <=> (ProductData::days_since_intake($a) ?? -1);
        });
        return $products;
    }

    private function render_preview(): void
    {
        check_admin_referer('sf_preview');

        $product_ids = isset($_POST['product_ids'])
            ? array_map('absint', (array) wp_unslash($_POST['product_ids']))
            : [];

        if (!$product_ids) {
            $this->render_overview('Välj minst ett plagg.');
            return;
        }

        try {
            $rule = new PriceRule(
                sanitize_key(wp_unslash($_POST['type'] ?? '')),
                (float) wp_unslash($_POST['value'] ?? 0)
            );
        } catch (InvalidArgumentException $e) {
            $this->render_overview($e->getMessage());
            return;
        }

        $rows = [];
        $change_count = 0;

        foreach ($product_ids as $id) {
            $product = wc_get_product($id);

            if (!$product) {
                continue;
            }

            $current = (float) $product->get_price();
            $floor = ProductData::floor_price($product);
            $outcome = $rule->apply($current, $floor);

            if ($outcome['new_price'] !== null) {
                $change_count++;
            }

            $rows[] = [
                'product' => $product,
                'current' => $current,
                'floor' => $floor,
                'result' => $outcome['result'],
                'new_price' => $outcome['new_price'],
            ];
        }
        
        // Unikt ID för den här prissänkningen, så att den inte kan köras två gånger
        $batch_id = wp_generate_uuid4();
        require SF_PLUGIN_DIR . 'templates/preview-page.php';
    }
}
