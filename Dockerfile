FROM php:7.4-apache

# Bullseye is EOL, so use the Debian archive repositories
RUN sed -i 's/deb.debian.org/archive.debian.org/g' /etc/apt/sources.list \
    && sed -i 's/deb.debian.org/archive.debian.org/g' /etc/apt/sources.list.d/* 2>/dev/null || true \
    && sed -i '/bullseye-security/d' /etc/apt/sources.list \
    && echo 'Acquire::Check-Valid-Until "false";' > /etc/apt/apt.conf.d/99no-check-valid-until

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libxml2-dev \
    libonig-dev \
    libcurl4-openssl-dev \
    && rm -rf /var/lib/apt/lists/*

# Configure GD
RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg

# Install PHP extensions required by October CMS
RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    curl \
    zip \
    gd \
    xml \
    fileinfo

# Enable Apache rewrite
RUN a2enmod rewrite

# Allow .htaccess overrides
RUN sed -i 's/AllowOverride None/AllowOverride All/g' \
    /etc/apache2/apache2.conf

# Composer
COPY --from=composer:2.2 /usr/bin/composer /usr/bin/composer

# Allow the Composer plugin required by October CMS 1.1
RUN composer config --global allow-plugins.composer/installers true

WORKDIR /var/www/html

# Install October CMS 1.1
RUN composer create-project october/october:1.1.* /var/www/html \
    --no-interaction \
    --prefer-dist

COPY themes/indigoink /var/www/html/themes/indigoink
COPY plugins/ha5il/indigoink /var/www/html/plugins/ha5il/indigoink

# Permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage

EXPOSE 80

CMD ["apache2-foreground"]