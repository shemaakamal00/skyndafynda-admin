<?php

use SkyndaFynda\ProductData;

if (!defined('ABSPATH')) {
    exit;
}

/** @var WC_Product[] $products */
?>
<div class="wrap">
    <h1>SkyndaFynda – plagg till salu</h1>

    <table class="widefat striped">
        <thead>
            <tr>
                <th>Plagg</th>
                <th>Pris</th>
                <th>Lägsta pris</th>
                <th>Inlämnad</th>
                <th>Dagar ute</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product) :
                $floor = ProductData::floor_price($product);
                $date  = ProductData::intake_date($product);
                $days  = ProductData::days_since_intake($product);
            ?>
                <tr>
                    <td>
                        <a href="<?php echo esc_url(get_edit_post_link($product->get_id())); ?>">
                            <?php echo esc_html($product->get_name()); ?>
                        </a>
                    </td>
                    <td><?php echo wc_price($product->get_price()); ?></td>
                    <td><?php echo $floor !== null ? wc_price($floor) : '–'; ?></td>
                    <td><?php echo esc_html($date ?? '–'); ?></td>
                    <td><?php echo $days !== null ? esc_html((string) $days) : '–'; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>