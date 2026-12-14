<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container site-header__inner">
        <a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>">
            Skynda<span>Fynda</span>
        </a>

        <?php
        wp_nav_menu([
            'theme_location'  => 'main',
            'container'       => 'nav',
            'container_class' => 'site-nav',
            'fallback_cb'     => false,
        ]);
        ?>

        <?php if (function_exists('wc_get_cart_url')) : ?>
            <a class="site-cart" href="<?php echo esc_url(wc_get_cart_url()); ?>">
                Varukorg (<?php echo esc_html((string) (WC()->cart ? WC()->cart->get_cart_contents_count() : 0)); ?>)
            </a>
        <?php endif; ?>
    </div>
</header>

<main class="site-main container">