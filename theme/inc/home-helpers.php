<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Hjälpfunktioner för startsidan.
 */

// ID:n för de plagg som lämnades in senast och fortfarande finns kvar
function skyndafynda_newest_intake_ids(int $limit = 4): array
{
    $query = new WP_Query([
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'fields' => 'ids',
        'no_found_rows' => true,
        'meta_key' => '_sf_intake_date',
        'orderby' => 'meta_value',
        'order' => 'DESC',
        'meta_query' => [
            ['key' => '_stock_status', 'value' => 'instock'],
        ],
    ]);

    return $query->posts;
}

// En bild från temats egen mapp, assets/images
function skyndafynda_theme_image(string $file, string $alt, string $class = '', bool $lazy = true): string
{
    return sprintf(
        '<img src="%s" alt="%s" class="%s"%s>',
        esc_url(get_template_directory_uri() . '/assets/images/' . $file),
        esc_attr($alt),
        esc_attr($class),
        $lazy ? ' loading="lazy"' : ''
    );
}

// En kategori som rund bild med namn under
function skyndafynda_category_circle(string $slug, string $image): string
{
    $term = get_term_by('slug', $slug, 'product_cat');

    if (!$term) {
        return '';
    }

    return sprintf(
        '<a class="category-circle" href="%s">%s<span>%s</span></a>',
        esc_url(get_term_link($term)),
        skyndafynda_theme_image($image, '', 'category-circle__image'),
        esc_html(html_entity_decode($term->name))
    );
}
