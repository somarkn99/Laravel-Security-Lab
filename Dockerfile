# ============================================================
# SECURITY TRAINING LAB - LOCAL USE ONLY
# This Dockerfile is intentionally simplified for training.
# NEVER use this in production without hardening.
# ============================================================

FROM php:8.4-apache

# Install dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    nodejs \
    npm \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# TRAINING NOTE: Running as root inside container is a bad practice
# Production containers should run as non-root user

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# INTENTIONALLY INSECURE FOR TRAINING: This Apache config does NOT protect .env
# In production, you must block access to .env, .git, and other sensitive files
COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf

# Set working directory
WORKDIR /var/www/html

# Copy application
COPY . .

# Install PHP dependencies
RUN composer install --no-interaction --prefer-dist --no-scripts || composer update --no-interaction --prefer-dist --no-scripts

# Set permissions
# TRAINING NOTE: chmod 777 is dangerously permissive
RUN chmod -R 775 storage bootstrap/cache
RUN chown -R www-data:www-data storage bootstrap/cache

# Run migrations and seeders on startup
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]
