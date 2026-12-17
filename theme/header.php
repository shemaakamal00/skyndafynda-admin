<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <div class="topbar">
        <p class="container topbar__inner">Secondhand på kommission – priset sjunker ju längre plaggen hänger.</p>
    </div>

    <header class="site-header">
        <div class="container site-header__inner">
            <a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>">Skynda<em>Fynda</em></a>
            <?php echo skyndafynda_icon('hanger'); ?>
            <span class="site-logo__name">SkyndaFynda</span>
            <span class="site-logo__tag">Secondhand</span>
            </a>

            <?php
            wp_nav_menu([
                'theme_location'  => 'main',
                'container'       => 'nav',
                'container_class' => 'site-nav',
                'fallback_cb'     => false,
            ]);
            ?>

            <div class="site-actions">
                <form class="site-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                    <label class="screen-reader-text" for="sf-search">Sök plagg</label>
                    <input id="sf-search" type="search" name="s" placeholder="Sök plagg" value="<?php echo esc_attr(get_search_query()); ?>">
                    <input type="hidden" name="post_type" value="product">
                    <button type="submit" aria-label="Sök"><?php echo skyndafynda_icon('search'); ?></button>
                </form>

                <?php if (function_exists('wc_get_cart_url')) : ?>
                    <a class="site-actions__link" href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" aria-label="Mitt konto">
                        <?php echo skyndafynda_icon('user'); ?>
                    </a>
                    <?php $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
                    <a class="site-actions__link site-cart" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="Varukorg, <?php echo esc_attr((string) $count); ?> plagg">
                        <?php echo skyndafynda_icon('bag'); ?>
                        <span class="site-cart__count"><?php echo esc_html((string) $count); ?></span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="site-main">