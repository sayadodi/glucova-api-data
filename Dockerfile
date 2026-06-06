FROM serversideup/php:8.2-fpm-nginx

WORKDIR /var/www/html

USER root

COPY . .

RUN composer install --no-dev --optimize-autoloader

RUN php artisan config:clear \
    && php artisan route:clear \
    && php artisan view:clear

RUN chown -R www-data:www-data storage bootstrap/cache

USER www-data

EXPOSE 8080
