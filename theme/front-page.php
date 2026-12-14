<?php get_header(); ?>

<section class="hero">
    <h1>Kläder som förtjänar en ny ägare.</h1>
    <p>Allt är inlämnat av någon som du. Priset sjunker ju längre plagget hänger här, så skynda dig innan någon annan fyndar det.</p>

    <?php if (function_exists('wc_get_page_permalink')) : ?>
        <a class="button-primary" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">Se alla plagg</a>
    <?php endif; ?>
</section>

<section class="front-section">
    <h2>Nyss sänkt</h2>
    <?php echo do_shortcode('[products on_sale="true" limit="4" columns="4"]'); ?>
</section>

<section class="front-section">
    <h2>Senast inlämnat</h2>
    <?php echo do_shortcode('[products limit="8" columns="4" orderby="date" order="DESC"]'); ?>
</section>

<?php get_footer(); ?>