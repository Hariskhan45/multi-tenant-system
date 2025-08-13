# Dockerfile
FROM php:8.2-fpm-alpine as app

# Install dependencies
RUN apk update && apk add \
    postgresql-dev \
    git \
    curl \
    libpng-dev \
    oniguruma-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    autoconf \
    g++ \
    make \
    nodejs \
    npm

# Clear cache
RUN rm -rf /var/cache/apk/*

# Install extensions
RUN docker-php-ext-install pgsql pdo_pgsql mbstring exif pcntl bcmath gd zip

# Install Redis extension
RUN pecl install redis && docker-php-ext-enable redis

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy existing application directory contents
COPY . /var/www

# Set working directory
WORKDIR /var/www

# Change current user to www
RUN chown -R www-data:www-data /var/www && chmod -R 755 /var/www

# Change current user to www
USER www-data

# Initialize and update submodules
#RUN git submodule init && git submodule update

# Install Laravel dependencies
RUN composer install

# Frontend assets
#RUN npm install && npm run prod

# Change current user to www
RUN mkdir -p /var/www/bootstrap/cache

COPY docker/app/php.ini /usr/local/etc/php/php.ini

# Expose port 9000 and start php-fpm server
EXPOSE 9000
CMD ["php-fpm"]
