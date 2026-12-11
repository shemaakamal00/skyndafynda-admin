<?php

namespace SkyndaFynda;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Laddar pluginets CSS
 */

class Assets
{
    public function register(): void
    {
        add_action('admin_enqueue_scripts', [$this, 'enqueue']);
    }

    public function enqueue(): void
    {
        $page = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';

        if (!in_array($page, [AdminPage::SLUG, LogPage::SLUG], true)) {
            return;
        }

        wp_enqueue_style(
            'skyndafynda-admin',
            SF_PLUGIN_URL . 'assets/css/admin.css',
            [],
            SF_VERSION
        );
        wp_enqueue_script(
            'skyndafynda-admin',
            SF_PLUGIN_URL . 'assets/js/admin.js',
            [],
            SF_VERSION,
            true
        );
    }
}
