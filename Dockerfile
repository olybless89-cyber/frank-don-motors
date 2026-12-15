FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev libjpeg62-turbo-dev libpng-dev libwebp-dev libfreetype6-dev ca-certificates ffmpeg \
 && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
 && docker-php-ext-install -j"$(nproc)" pdo_pgsql pgsql gd opcache \
 && a2enmod rewrite headers expires \
 && rm -rf /var/lib/apt/lists/*

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
 && printf "upload_max_filesize=210M\npost_max_size=220M\nmax_file_uploads=40\nmax_execution_time=900\nmax_input_time=900\nmemory_limit=256M\nexpose_php=Off\nopcache.validate_timestamps=0\n" > /usr/local/etc/php/conf.d/app.ini \
 && echo "ServerName localhost" >> /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . .
RUN php scripts/fetch_images.php || true \
 && mkdir -p data && chown -R www-data:www-data data public/uploads

# Render provides $PORT (default 10000)
CMD ["bash", "-c", "sed -i \"s/Listen 80$/Listen ${PORT:-10000}/\" /etc/apache2/ports.conf && sed -i \"s/:80>/:${PORT:-10000}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
