FROM php:8.2-fpm

# Install dependencies and extensions for MariaDB/MySQL connection
RUN apt-get update && apt-get install -y \
    libmariadb-dev \
    && docker-php-ext-install pdo pdo_mysql mysqli \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*
