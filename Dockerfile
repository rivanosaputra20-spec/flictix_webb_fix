# Gunakan base image PHP-FPM 8.2
FROM php:8.2-fpm

# Install dependencies untuk mysqli & PDO MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Set working directory
WORKDIR /var/www/myphpapp

# Copy seluruh file project ke container
COPY . /var/www/myphpapp

# Set permission yang benar untuk PHP-FPM
RUN chown -R www-data:www-data /var/www/myphpapp \
    && chmod -R 755 /var/www/myphpapp

# Expose port PHP-FPM
EXPOSE 9000
