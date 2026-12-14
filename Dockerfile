# Samma WordPress som lokalt, men med WooCommerce installerat och mitt plugin och tema inkluderat.
FROM wordpress:latest

# Ladda ner WooCommerce vid installation, så att det finns med i varje deploy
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