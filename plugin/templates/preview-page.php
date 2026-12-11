<?php

use SkyndaFynda\AdminPage;
use SkyndaFynda\PriceRule;
use SkyndaFynda\PriceLowering;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @var array $rows
 * @var PriceRule $rule
 * @var int $change_count
 * @var string $batch_id
 */
?>
<div class="wrap">
    <h1>Förhandsgranska prissänkning</h1>

    <p>
        Sänk med <strong><?php echo esc_html($rule->describe()); ?></strong>.
        <?php echo esc_html((string) $change_count); ?> av <?php echo esc_html((string) count($rows)); ?> plagg får nytt pris.
        Inget har ändrats än.
    </p>

    <table class="widefat striped">
        <thead>
            <tr>
                <th>Plagg</th>
                <th>Nuvarande pris</th>
                <th>Nytt pris</th>
                <th>Lägsta pris</th>
                <th>Vad händer</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row) : ?>
                <tr>
                    <td><?php echo esc_html($row['product']->get_name()); ?></td>
                    <td><?php echo wc_price($row['current']); ?></td>
                    <td><?php echo $row['new_price'] !== null ? wc_price($row['new_price']) : '–'; ?></td>
                    <td><?php echo $row['floor'] !== null ? wc_price($row['floor']) : '–'; ?></td>
                    <td class="sf-outcome sf-outcome--<?php echo esc_attr($row['result']); ?>">
                        <?php echo esc_html(PriceRule::result_label($row['result'])); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="sf-confirm">
        <?php wp_nonce_field(PriceLowering::ACTION); ?>
        <input type="hidden" name="action" value="<?php echo esc_attr(PriceLowering::ACTION); ?>">
        <input type="hidden" name="batch_id" value="<?php echo esc_attr($batch_id); ?>">
        <input type="hidden" name="type" value="<?php echo esc_attr($rule->type()); ?>">
        <input type="hidden" name="value" value="<?php echo esc_attr((string) $rule->value()); ?>">

        <?php foreach ($rows as $row) : ?>
            <input type="hidden" name="product_ids[]" value="<?php echo esc_attr((string) $row['product']->get_id()); ?>">
        <?php endforeach; ?>

        <button type="submit" class="button button-primary" <?php disabled($change_count, 0); ?>>
            Sänk pris på <?php echo esc_html((string) $change_count); ?> plagg
        </button>
        <a href="<?php echo esc_url(admin_url('admin.php?page=' . AdminPage::SLUG)); ?>" class="button">Avbryt</a>
    </form>
</div>