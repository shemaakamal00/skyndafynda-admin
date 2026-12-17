<?php
namespace SkyndaFynda;

use Exception;
use InvalidArgumentException;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Tar emot "Sänk pris" formuläret och sänker priserna i WooCommerce.
 * Det nya priset sparas som reapris, så att ordinarie pris finns kvar.
 */
class PriceLowering
{
    public const ACTION = 'sf_lower_prices';

    public function register(): void
    {
        add_action('admin_post_' . self::ACTION, [$this, 'handle']);
    }

    public function handle(): void
    {
        // 1. Behörighet och nonce
        if (!current_user_can('manage_woocommerce')) {
            wp_die('Du har inte behörighet att sänka priser.');
        }

        check_admin_referer(self::ACTION);

        // 2. Prissänkningens ID, skapat i förhandsvisningen
        $batch_id = sanitize_text_field(wp_unslash($_POST['batch_id'] ?? ''));

        if (!wp_is_uuid($batch_id)) {
            wp_die('Prissänkningen saknar ett giltigt ID. Gå tillbaka och försök igen.');
        }

        // 3. Redan gjord? Visa resultatet i stället för att köra igen
        if (Logger::count_entries(['batch_id' => $batch_id]) > 0) {
            wp_safe_redirect(LogPage::url(['batch_id' => $batch_id]));
            exit;
        }

        $product_ids = isset($_POST['product_ids'])
            ? array_map('absint', (array) wp_unslash($_POST['product_ids']))
            : [];

        try {
            $rule = new PriceRule(
                sanitize_key(wp_unslash($_POST['type'] ?? '')),
                (float) wp_unslash($_POST['value'] ?? 0)
            );
        } catch (InvalidArgumentException $e) {
            wp_die(esc_html($e->getMessage()));
        }

        $changed = $this->run($rule, $product_ids, $batch_id);

        // 4. Skicka admin till historiken för just den här prissänkningen
        wp_safe_redirect(LogPage::url(['batch_id' => $batch_id, 'lowered' => $changed]));
        exit;
    }

    /**
     * Sänker priset på varje plagg och loggar resultatet.
     * Returnerar hur många plagg som fick nytt pris.
     */
    private function run(PriceRule $rule, array $product_ids, string $batch_id): int
    {
        $changed = 0;

        foreach ($product_ids as $id) {
            $product = wc_get_product($id);

            if (!$product) {
                Logger::log(Logger::ACTION_PRICE_LOWERED, Logger::STATUS_ERROR, [
                    'batch_id' => $batch_id,
                    'product_id' => $id,
                    'message' => 'Plagget finns inte längre.',
                ]);
                continue;
            }

            if (!$product->is_in_stock()) {
                Logger::log(Logger::ACTION_PRICE_LOWERED, Logger::STATUS_SKIPPED, [
                    'batch_id' => $batch_id,
                    'product_id' => $id,
                    'message' => 'Plagget har sålts.',
                ]);
                continue;
            }

            // Räkna om priset kan ha ändrats sedan förhandsvisningen
            $current = (float) $product->get_price();
            $outcome = $rule->apply($current, ProductData::floor_price($product));

            if ($outcome['new_price'] === null) {
                Logger::log(Logger::ACTION_PRICE_LOWERED, Logger::STATUS_SKIPPED, [
                    'batch_id' => $batch_id,
                    'product_id' => $id,
                    'old_value' => wc_format_decimal($current),
                    'message' => PriceRule::result_label($outcome['result']),
                ]);
                continue;
            }

            try {
                $product->set_sale_price(wc_format_decimal($outcome['new_price']));
                $product->save();

                Logger::log(Logger::ACTION_PRICE_LOWERED, Logger::STATUS_SUCCESS, [
                    'batch_id' => $batch_id,
                    'product_id' => $id,
                    'old_value' => wc_format_decimal($current),
                    'new_value' => wc_format_decimal($outcome['new_price']),
                    'message' => $outcome['result'] === PriceRule::RESULT_CLAMPED
                        ? 'Sänkt till lägsta pris'
                        : 'Sänkt med ' . $rule->describe(),
                ]);

                $changed++;
            } catch (Exception $e) {
                Logger::log(Logger::ACTION_PRICE_LOWERED, Logger::STATUS_ERROR, [
                    'batch_id' => $batch_id,
                    'product_id' => $id,
                    'old_value' => wc_format_decimal($current),
                    'message' => 'Kunde inte spara: ' . $e->getMessage(),
                ]);
            }
        }

        return $changed;
    }
}
