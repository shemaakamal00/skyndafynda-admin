<?php

use SkyndaFynda\AdminPage;
use SkyndaFynda\ProductData;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @var WC_Product[] $products
 * @var WP_Term[] $categories
 * @var array $filters
 * @var string|null $error
 */
?>
<div class="wrap">
    <h1>SkyndaFynda – plagg till salu</h1>

    <?php if ($error) : ?>
        <div class="notice notice-error">
            <p><?php echo esc_html($error); ?></p>
        </div>
    <?php endif; ?>

    <form method="get" class="sf-filters">
        <input type="hidden" name="page" value="<?php echo esc_attr(AdminPage::SLUG); ?>">

        <label>
            Kategori
            <select name="category">
                <option value="">Alla</option>
                <?php foreach ($categories as $category) : ?>
                    <option value="<?php echo esc_attr($category->slug); ?>" <?php selected($filters['category'], $category->slug); ?>>
                        <?php echo esc_html($category->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Minst
            <input type="number" name="min_days" min="0" class="small-text"
                value="<?php echo esc_attr($filters['min_days'] ?: ''); ?>">
            dagar ute
        </label>

        <button type="submit" class="button">Filtrera</button>
        <a href="<?php echo esc_url(admin_url('admin.php?page=' . AdminPage::SLUG)); ?>">Rensa</a>
    </form>

    <form method="post">
        <?php wp_nonce_field('sf_preview'); ?>
        <input type="hidden" name="sf_view" value="preview">

        <table class="widefat striped">
            <thead>
                <tr>
                    <td class="check-column"><input type="checkbox" id="sf-select-all"></td>
                    <th>Plagg</th>
                    <th>Pris</th>
                    <th>Lägsta pris</th>
                    <th>Inlämnad</th>
                    <th>Dagar ute</th>
                </tr>
            </thead>
            
            <tbody>
                <?php if (!$products) : ?>
                    <tr>
                        <td colspan="6">Inga plagg matchar filtret.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($products as $product) :
                    $floor = ProductData::floor_price($product);
                    $date  = ProductData::intake_date($product);
                    $days  = ProductData::days_since_intake($product);
                ?>
                    <tr>
                        <th class="check-column">
                            <input type="checkbox" class="sf-product-checkbox"
                                name="product_ids[]" value="<?php echo esc_attr((string) $product->get_id()); ?>">
                        </th>
                        <td>
                            <a href="<?php echo esc_url(get_edit_post_link($product->get_id())); ?>">
                                <?php echo esc_html($product->get_name()); ?>
                            </a>
                        </td>
                        <td><?php echo wp_kses_post($product->get_price_html()); ?></td>
                        <td><?php echo $floor !== null ? wc_price($floor) : '–'; ?></td>
                        <td><?php echo esc_html($date ?? '–'); ?></td>
                        <td><?php echo $days !== null ? esc_html((string) $days) : '–'; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="sf-rule">
            <h2>Sänk pris på valda plagg</h2>

            <label>
                Sänk med
                <input type="number" name="value" min="1" step="1" class="small-text" required>
            </label>

            <select name="type">
                <option value="percent">procent (%)</option>
                <option value="amount">kronor</option>
            </select>

            <button type="submit" class="button button-primary">Förhandsgranska</button>

            <p class="description">
                Inget ändras förrän du har godkänt förhandsvisningen. Priset går aldrig under säljarens lägsta pris.
            </p>
        </div>
    </form>
</div>