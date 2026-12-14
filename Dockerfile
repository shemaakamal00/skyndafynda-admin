# Samma WordPress som lokalt
FROM wordpress:latest

# Ladda ner WooCommerce vid bygget, så att det finns med i varje deploy
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && curl -fsSL -o /tmp/woocommerce.zip https://downloads.wordpress.org/plugin/woocommerce.latest-stable.zip \
    && unzip -q /tmp/woocommerce.zip -d /usr/src/wordpress/wp-content/plugins/ \
    && rm /tmp/woocommerce.zip

# Mitt plugin
COPY plugin/ /usr/src/wordpress/wp-content/plugins/skyndafynda-admin/    

# Mitt tema
#COPY theme/ /usr/src/wordpress/wp-content/themes/skyndafynda/

# Stänger av de extra modulerna vid varje start och startar sedan WP som vanligt.
CMD ["bash", "-c", "a2dismod mpm_event mpm_worker || true; a2enmod mpm_prefork; chown -R www-data:www-data /var/www/html/wp-content/uploads; exec docker-entrypoint.sh apache2-foreground"]