<?php 
get_header();

if (!class_exists('WooCommerce')) {
    get_footer();
    return;
}

$shop_url   = wc_get_page_permalink('shop');
$newest_ids = skyndafynda_newest_intake_ids(4);
$on_sale    = wc_get_product_ids_on_sale();
?>

<section class="hero">
    <div class="container hero__inner">
        <div class="hero__text">
            <p class="eyebrow">Secondhand</p>
            <h1 class="hero__title">Unika plagg med nytt liv</h1>
            <p class="hero__lead">Handplockade secondhandfynd, inlämnade av folk som du. Ju längre ett plagg hänger kvar, desto lägre blir priset.</p>
            <a class="button-primary" href="<?php echo esc_url($shop_url); ?>">Shoppa nu <?php echo skyndafynda_icon('arrow'); ?></a>
        </div>

        <?php echo skyndafynda_theme_image('hero.jpg', 'Kläder på en klädställning i solljus', 'hero__image', false); ?>
    </div>
</section>

<section class="section">
    <div class="container categories">
        <?php
        echo skyndafynda_category_circle('ytterplagg', 'kategori-ytterplagg.jpg');
        echo skyndafynda_category_circle('stickat', 'kategori-stickat.jpg');
        echo skyndafynda_category_circle('byxor-jeans', 'kategori-jeans.jpg');
        echo skyndafynda_category_circle('accessoarer', 'kategori-accessoarer.jpg');
        ?>
    </div>
</section>

<?php if ($newest_ids) : ?>
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Senaste i butiken</p>
                    <h2 class="section-title">Nyinlämnat</h2>
                </div>
                <a class="section-link" href="<?php echo esc_url($shop_url); ?>">Se alla plagg <?php echo skyndafynda_icon('arrow'); ?></a>
            </div>
            <?php echo do_shortcode('[products ids="' . esc_attr(implode(',', $newest_ids)) . '" orderby="post__in" columns="4"]'); ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($on_sale) : ?>
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Priset har sänkts</p>
                    <h2 class="section-title">Nyss sänkt</h2>
                </div>
            </div>
            <?php echo do_shortcode('[products on_sale="true" limit="4" columns="4"]'); ?>
        </div>
    </section>
<?php endif; ?>

<section class="usps">
    <div class="container usps__inner">
        <div class="usp">
            <?php echo skyndafynda_icon('leaf'); ?>
            <div><p class="usp__title">Secondhand</p><p class="usp__text">För en mer hållbar garderob</p></div>
        </div>
        <div class="usp">
            <?php echo skyndafynda_icon('tag'); ?>
            <div><p class="usp__title">Priset har sänkts</p><p class="usp__text">Ju längre plagget hänger, desto billigare</p></div>
        </div>
        <div class="usp">
            <?php echo skyndafynda_icon('hanger'); ?>
            <div><p class="usp__title">Lämna in dina plagg</p><p class="usp__text">Vi säljer, du får din del</p></div>
        </div>
        <div class="usp">
            <?php echo skyndafynda_icon('heart'); ?>
            <div><p class="usp__title">Handplockat</p><p class="usp__text">Unika plagg i fint skick</p></div>
        </div>
    </div>
</section>

<section class="split">
    <?php echo skyndafynda_theme_image('hallbart-mode.jpg', 'Stickade tröjor på galgar', 'split__image'); ?>
    <div class="split__text">
        <p class="eyebrow">Hållbart mode</p>
        <h2 class="section-title">Ett mer hållbart sätt att shoppa</h2>
        <p>Varje plagg som får en ny ägare är ett plagg mindre som behöver tillverkas. Hos oss kan du både fynda och ge dina egna kläder ett nytt liv.</p>
        <a class="button-primary" href="<?php echo esc_url($shop_url); ?>">Se alla plagg <?php echo skyndafynda_icon('arrow'); ?></a>
    </div>
</section>

<?php get_footer(); ?>