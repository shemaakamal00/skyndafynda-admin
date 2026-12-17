</main>

<footer class="site-footer">
    <div class="container site-footer__grid">
        <div>
            <p class="site-footer__logo">SkyndaFynda</p>
            <p>Secondhand på kommission. Du lämnar in, vi säljer, du får din del.</p>
        </div>

        <div>
            <h2 class="site-footer__title">Handla</h2>
            <ul class="site-footer__list">
                <?php if (function_exists('wc_get_page_permalink')) : ?>
                    <li><a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">Alla plagg</a></li>
                    <li><a href="<?php echo esc_url(wc_get_cart_url()); ?>">Varukorg</a></li>
                    <li><a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>">Mitt konto</a></li>
                <?php endif; ?>
            </ul>
        </div>

        <div>
            <h2 class="site-footer__title">Så funkar det</h2>
            <ol class="site-footer__list">
                <li>Du lämnar in plagg du inte använder.</li>
                <li>Vi fotar, prissätter och hänger upp.</li>
                <li>Priset sjunker tills någon slår till, men aldrig under ditt lägsta pris.</li>
                <li>Du får din del när plagget säljs.</li>
            </ol>
        </div>
    </div>

    <div class="container site-footer__bottom">
        <p>&copy; <?php echo esc_html(date('Y')); ?> SkyndaFynda</p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>