FROM php:8.2-apache

# Install dependensi sistem & ekstensi SQLite
RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    unzip \
    git \
    && docker-php-ext-install pdo pdo_sqlite

# Atur Document Root Apache agar mengarah ke folder /public milik Laravel
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf

# Aktifkan mod_rewrite Apache untuk keamanan URL Laravel
RUN a2enmod rewrite

# Tentukan folder kerja di dalam server
WORKDIR /var/www/html
COPY . .

# Install Composer otomatis di dalam server
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer install --no-interaction --optimize-autoloader --no-dev

# Siapkan file database SQLite dan berikan hak akses penuh agar aplikasi tidak error saat menulis data
RUN touch database/database.sqlite
RUN chown -R www-data:www-data /var/www/html/database /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80

# Jalankan migrasi database otomatis secara paksa saat server dinyalakan, lalu hidupkan Apache
CMD php artisan migrate --force && apache2-foreground