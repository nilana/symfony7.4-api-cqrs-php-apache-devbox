FROM nilanprasanna/php-apache-devbox:8.5
WORKDIR "/app"

CMD ["sh", "-c", "composer install && \
php bin/console doctrine:database:create | true && \
php bin/console doctrine:schema:drop --force && \
php bin/console doctrine:schema:update --force --complete && \
php bin/console lexik:jwt:generate-keypair --overwrite && \
apache2ctl -D FOREGROUND"]
