FROM php:8.2-apache

# Install required packages
RUN apt-get update && apt-get install -y \
    ca-certificates curl unzip \
    && docker-php-ext-install mysqli pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install GlobalSign certificate
COPY gsgccr3evtlsca2025.crt /usr/local/share/ca-certificates/gsgccr3evtlsca2025.crt

RUN update-ca-certificates

# Configure Render port
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/:80>/:10000>/' /etc/apache2/sites-available/000-default.conf

ENV PORT=10000

# Copy project
COPY . /var/www/html/

WORKDIR /var/www/html

# Install Telebirr RSA signing library
RUN composer require phpseclib/phpseclib:^1.0 \
    --no-interaction --prefer-dist --no-progress

RUN chown -R www-data:www-data /var/www/html/

EXPOSE 10000

CMD ["apache2-foreground"]
