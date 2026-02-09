###############################################################################
# Academy LMS - Production Dockerfile
# Base: PHP 8.3 + Apache
# Designed for Railway / Coolify / any Docker host
###############################################################################

FROM php:8.3-apache AS base

# Suppress Apache ServerName warning
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Enable Apache mod_rewrite for Laravel pretty URLs
RUN a2enmod rewrite headers

# Set DocumentRoot to Laravel's public/ directory
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf

# Install system dependencies
RUN apt-get update && apt-get install -y --no-install-recommends \
    # For gd extension
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libwebp-dev \
    # For zip extension
    libzip-dev \
    unzip \
    # For intl extension
    libicu-dev \
    # For ffmpeg (laravel-ffmpeg)
    ffmpeg \
    # For MySQL health check in entrypoint
    default-mysql-client \
    # For composer
    git \
    curl \
    && docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
        --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        gd \
        bcmath \
        zip \
        intl \
        exif \
        opcache \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Configure OPcache for production
RUN { \
    echo 'opcache.memory_consumption=256'; \
    echo 'opcache.interned_strings_buffer=16'; \
    echo 'opcache.max_accelerated_files=20000'; \
    echo 'opcache.revalidate_freq=0'; \
    echo 'opcache.validate_timestamps=0'; \
    echo 'opcache.enable_cli=1'; \
    } > /usr/local/etc/php/conf.d/opcache-recommended.ini

# PHP production settings
RUN { \
    echo 'upload_max_filesize=100M'; \
    echo 'post_max_size=100M'; \
    echo 'memory_limit=512M'; \
    echo 'max_execution_time=300'; \
    echo 'max_input_vars=5000'; \
    } > /usr/local/etc/php/conf.d/app-production.ini

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

###############################################################################
# Build stage - install dependencies
###############################################################################
FROM base AS build

WORKDIR /var/www/html

# Copy composer files first for Docker layer caching
COPY composer.json composer.lock ./

# Install PHP dependencies (no dev packages)
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts --prefer-dist

# Copy the rest of the application
COPY . .

# Run post-install scripts now that code is present
RUN composer dump-autoload --optimize --no-dev

###############################################################################
# Production stage
###############################################################################
FROM base AS production

WORKDIR /var/www/html

# Copy application from build stage
COPY --from=build /var/www/html /var/www/html

# Copy the entrypoint script and make it executable
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Create required directories if they don't exist
RUN mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Set ownership and permissions for storage and cache
RUN chown -R www-data:www-data \
    storage \
    bootstrap/cache \
    && chmod -R 775 \
    storage \
    bootstrap/cache

# Allow Apache to read all project files
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

# Use the entrypoint script to start services
ENTRYPOINT ["docker-entrypoint.sh"]
