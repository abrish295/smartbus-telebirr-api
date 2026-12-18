FROM php:8.2-apache

RUN apt-get update && apt-get install -y ca-certificates curl \
    && docker-php-ext-install mysqli pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Install GlobalSign intermediate certificate
COPY gsgccr3evtlsca2025.crt /usr/local/share/ca-certificates/gsgccr3evtlsca2025.crt

RUN update-ca-certificates

# Configure Render port
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/:80>/:10000>/' /etc/apache2/sites-available/000-default.conf

ENV PORT=10000

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html/

EXPOSE 10000

CMD ["apache2-foreground"]
