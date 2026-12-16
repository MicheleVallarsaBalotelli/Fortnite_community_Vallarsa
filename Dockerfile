FROM php:8.2-apache

# Driver per collegarsi a MySQL con PDO
RUN docker-php-ext-install pdo pdo_mysql

# php.ini di sviluppo: mostra gli errori a schermo
RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

COPY ./src /var/www/html