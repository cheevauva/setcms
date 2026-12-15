FROM dunglas/frankenphp:1-php8.6-bookworm

RUN install-php-extensions pdo 
RUN install-php-extensions pdo_sqlite 
RUN install-php-extensions gd 
RUN install-php-extensions zip 
RUN install-php-extensions mbstring

RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" \
    && php composer-setup.php --install-dir=/usr/local/bin --filename=composer \
    && php -r "unlink('composer-setup.php');"

WORKDIR /var/www/html

EXPOSE 80

CMD ["frankenphp", "php-server",  "--root", "/var/www/html/public"]