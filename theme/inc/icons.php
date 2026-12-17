<?php
if (!defined('ABSPATH')) {
    exit;
}

function skyndafynda_icon(string $name): string
{
    $paths = [
        'hanger' => '<path d="M12 6.5a2 2 0 1 1 2-2"/><path d="M12 6.5v1.8L3 15.2a1.2 1.2 0 0 0 .7 2.2h16.6a1.2 1.2 0 0 0 .7-2.2L12 8.3"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'user'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
        'bag'    => '<path d="M5 8h14l-1 13H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
        'leaf'   => '<path d="M5 19c0-8 5-13 15-14-1 10-6 15-14 15"/><path d="M5 19 13 11"/>',
        'tag'    => '<path d="M3 12V4h8l10 10-8 8L3 12Z"/><circle cx="7.5" cy="8.5" r="1.5"/>',
        'heart'  => '<path d="M12 20s-8-4.6-8-10.2A4.3 4.3 0 0 1 12 7a4.3 4.3 0 0 1 8 2.8C20 15.4 12 20 12 20Z"/>',
        'arrow'  => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
    ];

    if (!isset($paths[$name])) {
        return '';
    }

    return '<svg class="sf-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
        . 'stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . $paths[$name] . '</svg>';
}
