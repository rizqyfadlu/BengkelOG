FROM php:8.3-cli

# Install dependensi sistem & ekstensi PostgreSQL untuk Supabase
RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    libpq-dev \
    libzip-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql zip

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set direktori kerja
WORKDIR /var/www/html

# Salin semua file project Laravel
COPY . .

# Install library Laravel (tanpa dev dependencies)
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Beri izin tulis untuk folder storage & cache Laravel
RUN chmod -R 777 storage bootstrap/cache

# Jalankan server Laravel di port 10000 (port default Render)
EXPOSE 10000
CMD php artisan config:clear && php artisan view:clear && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}