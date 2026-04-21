# Use the official PHP image as the base image
# FROM php:8.3-cli //https://serverfault.com/questions/1134001/memcached-support-requires-libmemcached
FROM php:8.3-fpm-bullseye

ARG SERVICE_TYPE

ENV SERVICE_TYPE=${SERVICE_TYPE}

RUN echo "upload_max_filesize=5M" > /usr/local/etc/php/conf.d/uploads.ini \
    && echo "post_max_size=20M" >> /usr/local/etc/php/conf.d/uploads.ini

# Set the working directory
WORKDIR /var/www/html

# Copy the current directory contents into the container at /var/www/html
COPY . /var/www/html

# Install necessary PHP extensions and dependencies
RUN apt-get update && apt-get install -y \
    curl \
    ca-certificates \
    unzip \
    libmemcached-dev \
    zlib1g-dev \
    libz-dev \
    libzip-dev \
    libpng-dev \
    && pecl install memcached \
    && docker-php-ext-enable memcached \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && docker-php-ext-install zip gd pdo pdo_mysql mysqli pcntl \
    && docker-php-ext-configure pcntl --enable-pcntl

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install PHP dependencies
RUN composer install

# Expose ports
EXPOSE 8000 8080

# Setup container environment
ENTRYPOINT [ "/var/www/html/entrypoint.sh" ]
