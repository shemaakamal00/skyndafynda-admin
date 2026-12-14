<?php

namespace SkyndaFynda;

use Exception;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Ångrar en hel prissänkning: återställer priset på varje plagg som sänktes.
 */
class PriceUndo
{
    public const ACTION = 'sf_undo_price_lowering';

    public function register(): void
    {
        add_action('admin_post_' . self::ACTION, [$this, 'handle']);
    }

    // Kan prissänkningen ångras? Den måste ha sänkt något och inte redan vara ångrad.
    public static function can_undo(string $batch_id): bool
    {
        $lowered = Logger::count_entries([
            'batch_id' => $batch_id,
            'action' => Logger::ACTION_PRICE_LOWERED,
            'status' => Logger::STATUS_SUCCESS,
        ]);

        $undone = Logger::count_entries([
            'batch_id' => $batch_id,
            'action' => Logger::ACTION_UNDONE,
        ]);

        return $lowered > 0 && $undone === 0;
    }

    public function handle(): void
    {
        if (!current_user_can('manage_woocommerce')) {
            wp_die('Du har inte behörighet att ångra prissänkningar.');
        }

        $batch_id = sanitize_text_field(wp_unslash($_POST['batch_id'] ?? ''));

        if (!wp_is_uuid($batch_id)) {
            wp_die('Prissänkningen saknar ett giltigt ID.');
        }

        check_admin_referer(self::ACTION . '_' . $batch_id);

        if (!self::can_undo($batch_id)) {
            wp_safe_redirect(LogPage::url(['batch_id' => $batch_id]));
            exit;
        }

        $restored = $this->run($batch_id);

        wp_safe_redirect(LogPage::url(['batch_id' => $batch_id, 'undone' => $restored]));
        exit;
    }

    /**
     * Återställer varje plagg som sänktes i prissänkningen.
     * Returnerar hur många plagg som fick tillbaka sitt pris.
     */
    private function run(string $batch_id): int
    {
        $entries = Logger::get_entries([
            'batch_id' => $batch_id,
            'action' => Logger::ACTION_PRICE_LOWERED,
            'status' => Logger::STATUS_SUCCESS,
        ], 1000);

        $restored = 0;

        foreach ($entries as $entry) {
            $product  = wc_get_product($entry->product_id);
            $log_data = [
                'batch_id' => $batch_id,
                'product_id' => $entry->product_id,
                'old_value' => $entry->new_value,
                'new_value' => $entry->old_value,
            ];

            if (!$product) {
                Logger::log(Logger::ACTION_UNDONE, Logger::STATUS_ERROR, $log_data + [
                    'message' => 'Plagget finns inte längre.',
                ]);
                continue;
            }

            if (!$product->is_in_stock()) {
                Logger::log(Logger::ACTION_UNDONE, Logger::STATUS_SKIPPED, $log_data + [
                    'message' => 'Plagget har sålts.',
                ]);
                continue;
            }

            if (abs((float) $product->get_price() - (float) $entry->new_value) > 0.001) {
                Logger::log(Logger::ACTION_UNDONE, Logger::STATUS_SKIPPED, $log_data + [
                    'message' => 'Priset har ändrats efter prissänkningen och återställs inte.',
                ]);
                continue;
            }

            try {
                // Var det gamla priset ordinarie pris? Då tar vi bort reapriset helt.
                $was_regular = abs((float) $entry->old_value - (float) $product->get_regular_price()) < 0.001;

                $product->set_sale_price($was_regular ? '' : $entry->old_value);
                $product->save();

                Logger::log(Logger::ACTION_UNDONE, Logger::STATUS_SUCCESS, $log_data + [
                    'message' => 'Priset återställt',
                ]);

                $restored++;
            } catch (Exception $e) {
                Logger::log(Logger::ACTION_UNDONE, Logger::STATUS_ERROR, $log_data + [
                    'message' => 'Kunde inte spara: ' . $e->getMessage(),
                ]);
            }
        }

        return $restored;
    }
}
