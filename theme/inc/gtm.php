<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Google Tag Manager
 */
const SKYNDAFYNDA_GTM_ID = 'GTM-53C33LBR';

add_action('wp_head', function () {
?>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', '<?php echo esc_js(SKYNDAFYNDA_GTM_ID); ?>');
    </script>
    <!-- End Google Tag Manager -->
<?php
}, 1);

// Reserv för besökare som inte har javascript aktiverat
add_action('wp_body_open', function () {
?>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo esc_attr(SKYNDAFYNDA_GTM_ID); ?>"
            height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
<?php
});
