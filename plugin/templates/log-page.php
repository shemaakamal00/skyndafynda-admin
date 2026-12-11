<?php

use SkyndaFynda\Logger;
use SkyndaFynda\LogPage;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @var object[] $entries
 * @var array $filters
 * @var int $paged
 * @var int $total
 * @var int $total_pages
 * @var int|null $lowered Antal plagg som fick nytt pris, när admin kommer direkt från en prissänkning
 */

?>

<div class="wrap">
    <h1>SkyndaFynda - historik </h1>
    <?php if ($lowered !== null) : ?>
        <div class="notice notice-success">
            <p>Prissänkningen är klar. <?php echo esc_html((string) $lowered); ?> plagg fick nytt pris.</p>
        </div>
    <?php endif; ?>

    <?php if ($filters['batch_id'] || $filters['prodcut_id']) : ?>
        <p>
            Visar <?php echo esc_html((string) $total); ?> händelser.
            <a href="<?php echo esc_url(LogPage::url()); ?>">Visa all historik</a>
        </p>
    <?php else : ?>
        <p><?php echo esc_html((string) $total); ?> händelser totalt.</p>
    <?php endif; ?>

    <table class="widefat striped">
        <thead>
            <tr>
                <th>Tid</th>
                <th>Händelser</th>
                <th>Plagg</th>
                <th>Från</th>
                <th>Till</th>
                <th>Resultat</th>
                <th>Kommentar</th>
                <th>Gjort av</th>
                <th>Prissänkning</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$entries) : ?>
                <tr>
                    <td colspan="9">Inget har hänt än.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($entries as $entry) :
                $product = $entry->product_id ? wc_get_product($entry->product_id) : null;
                $user = $entry->user_id ? get_userdata($entry->user_id) : null;
            ?>

                <tr>
                    <td><?php echo esc_html($entry->created_at); ?></td>
                    <td><?php echo esc_html(Logger::action_label($entry->action)); ?></td>
                    <td>
                        <?php if ($product) : ?>
                            <a href="<?php echo esc_url(LogPage::url(['product_id' => $entry->product_id])); ?>">
                                <?php echo esc_html($product->get_name()); ?>
                            </a>
                        <?php elseif ($entry->product_id) : ?>
                            Borttaget plagg (#<?php echo esc_html($entry->product_id); ?>)
                        <?php else : ?>
                            –
                        <?php endif; ?>
                    </td>
                    <td><?php echo esc_html($entry->old_value ?? '–'); ?></td>
                    <td><?php echo esc_html($entry->new_value ?? '–'); ?></td>
                    <td class="sf-status sf-status--<?php echo esc_attr($entry->status); ?>">
                        <?php echo esc_html(Logger::status_label($entry->status)); ?>
                    </td>
                    <td><?php echo esc_html($entry->message ?? ''); ?></td>
                    <td><?php echo $user ? esc_html($user->display_name) : '–'; ?></td>
                    <td>
                        <?php if ($entry->batch_id) : ?>
                            <a href="<?php echo esc_url(LogPage::url(['batch_id' => $entry->batch_id])); ?>">
                                Visa alla
                            </a>
                        <?php else : ?>
                            –
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php if ($total_pages > 1) : ?>
        <div class="tablenav">
            <div class="tablenav-pages">
                <?php
                echo paginate_links([
                    'base' => add_query_arg('paged', '%#%'),
                    'format' => '',
                    'current' => $paged,
                    'total' => $total_pages,
                ]);
                ?>
            </div>
        </div>
    <?php endif; ?>
</div>