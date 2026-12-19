FROM php:8.2-apache

# Install required system packages
RUN apt-get update && apt-get install -y \
    ca-certificates \
    curl \
    unzip \
    && docker-php-ext-install mysqli pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install GlobalSign certificate
COPY gsgccr3evtlsca2025.crt /usr/local/share/ca-certificates/gsgccr3evtlsca2025.crt

# Update trusted SSL certificates
RUN update-ca-certificates

# Configure Apache to listen on Render port
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/:80>/:10000>/' /etc/apache2/sites-available/000-default.conf

# Render port
ENV PORT=10000

# Copy Smartbus9g project
COPY . /var/www/html/

WORKDIR /var/www/html

# Install PHP RSA signing library
RUN composer require phpseclib/phpseclib:^3.0 \
    --no-interaction \
    --prefer-dist \
    --no-progress

# Set permissions
RUN chown -R www-data:www-data /var/www/html/

# Expose Render port
EXPOSE 10000

# Start Apache
CMD ["apache2-foreground"]
