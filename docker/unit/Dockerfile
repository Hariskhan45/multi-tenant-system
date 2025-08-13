# multistaged Docker build process
#
# build stage:
# builds the app component
FROM --platform=linux/amd64 php:8.1.0-fpm AS build
COPY composer.lock composer.json /var/www/
RUN apt-get update && apt-get install -y \
    ca-certificates \
    build-essential \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    locales \
    zip \
    unzip \
    jpegoptim optipng pngquant gifsicle \
    git \
    curl \
    libmemcached-dev
ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN chmod +x /usr/local/bin/install-php-extensions && sync && \
    install-php-extensions pdo_pgsql zip exif pcntl gd memcached redis mongodb
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN curl -sL https://deb.nodesource.com/setup_16.x | bash - \
    && apt-get install -y nodejs \
    && npm install -g npm \
    && curl -sS https://dl.yarnpkg.com/debian/pubkey.gpg | apt-key add - \
    && echo "deb https://dl.yarnpkg.com/debian/ stable main" > /etc/apt/sources.list.d/yarn.list \
    && apt-get update \
    && apt-get install -y yarn \
    && apt-get install -y postgresql-client \
    && apt-get -y autoremove
RUN apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*
COPY . /var/www

WORKDIR /var/www
RUN composer install --optimize-autoloader --no-dev
RUN mkdir -p /var/www/bootstrap/cache
RUN chown -R www-data:www-data /var/www
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" && \
    sed -i 's/display_errors = Off/display_errors = On/' /usr/local/etc/php/php.ini && \
    sed -i 's/post_max_size = 8M/post_max_size = 512M/' /usr/local/etc/php/php.ini && \
    sed -i 's/upload_max_filesize = 2M/upload_max_filesize = 512M/' /usr/local/etc/php/php.ini && \
    sed -i 's/display_startup_errors = Off/display_startup_errors = On/' /usr/local/etc/php/php.ini && \
    sed -i 's/;error_log = syslog/error_log = \/var\/log\/php\/errors.log/' /usr/local/etc/php/php.ini && \
    sed -i 's/;emergency_restart_threshold = 0/emergency_restart_threshold = 10/' /usr/local/etc/php-fpm.conf && \
    sed -i 's/;emergency_restart_interval = 0/emergency_restart_interval = 1m/' /usr/local/etc/php-fpm.conf && \
    sed -i 's/;process_control_timeout = 0/process_control_timeout = 10s/' /usr/local/etc/php-fpm.conf && \
    sed -i 's/pm.max_children = 5/pm.max_children = 30/' /usr/local/etc/php-fpm.d/www.conf && \
    sed -i 's/pm.start_servers = 2/pm.start_servers = 8/' /usr/local/etc/php-fpm.d/www.conf && \
    sed -i 's/pm.max_spare_servers = 3/pm.max_spare_servers = 8/' /usr/local/etc/php-fpm.d/www.conf && \
    sed -i 's/pm.min_spare_servers = 1/pm.min_spare_servers = 4/' /usr/local/etc/php-fpm.d/www.conf

# production stage:
# 1. installs nginx unit.
# 2. apply nginx-unit config.json to unit process
# 3. copy and start the app
# https://unit.nginx.org/howto/docker/ for more info
# FROM --platform=linux/amd64 nginx/unit:1.27.0-php8.1 AS production
# FROM --platform=linux/amd64 php:8.1-alpine AS production
FROM --platform=linux/amd64 php:8.1.10-fpm-alpine3.16 AS production
# FROM --platform=linux/amd64 nginx/unit:1.27.0-php8.1 AS production
LABEL maintainer="AJ <aobaidy@creativeadvtech.com>"
LABEL application="ic-cms-be"

RUN apk update && apk upgrade && apk add --no-cache \
    php81-common \
    php81-fpm \
    php81-pdo \
    php81-opcache \
    php81-zip \
    php81-phar \
    php81-iconv \
    php81-cli \
    php81-curl \
    php81-openssl \
    php81-mbstring \
    php81-tokenizer \
    php81-fileinfo \
    php81-json \
    php81-xml \
    php81-xmlwriter \
    php81-xmlreader \
    php81-simplexml \
    php81-dom \
    php81-pdo_mysql \
    php81-pdo_pgsql \
    php81-pdo_sqlite \
    php81-tokenizer \
    php81-pecl-redis \
    php81-session \
    php81-gd \
    php81-xml \
    php81-mongodb \
    php81-redis php81-gd php81-exif php81-zip \
    php81-xmlreader \
    php81-xmlwriter \
    curl && \
    apk --update add --virtual build-dependencies build-base openssl-dev autoconf

COPY docker/unit/php.unit.so /usr/lib/unit/modules/php8.unit.so

ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN chmod +x /usr/local/bin/install-php-extensions && sync && \
    install-php-extensions pdo_pgsql zip exif pcntl gd memcached redis xml mongodb

WORKDIR /var/www
COPY --from=build --chown=www-data:www-data /var/www ./

COPY docker/unit/php.ini /usr/local/etc/php/php.ini
RUN sed -i 's/display_errors = Off/display_errors = On/' /usr/local/etc/php/php.ini && \
    sed -i 's/post_max_size = 8M/post_max_size = 512M/' /usr/local/etc/php/php.ini && \
    sed -i 's/upload_max_filesize = 2M/upload_max_filesize = 512M/' /usr/local/etc/php/php.ini && \
    sed -i 's/display_startup_errors = Off/display_startup_errors = On/' /usr/local/etc/php/php.ini && \
    sed -i 's/;error_log = syslog/error_log = \/var\/log\/php\/errors.log/' /usr/local/etc/php/php.ini && \
    sed -i 's/;emergency_restart_threshold = 0/emergency_restart_threshold = 10/' /usr/local/etc/php-fpm.conf && \
    sed -i 's/;emergency_restart_interval = 0/emergency_restart_interval = 1m/' /usr/local/etc/php-fpm.conf && \
    sed -i 's/;process_control_timeout = 0/process_control_timeout = 10s/' /usr/local/etc/php-fpm.conf && \
    sed -i 's/pm.max_children = 5/pm.max_children = 30/' /usr/local/etc/php-fpm.d/www.conf && \
    sed -i 's/pm.start_servers = 2/pm.start_servers = 8/' /usr/local/etc/php-fpm.d/www.conf && \
    sed -i 's/pm.max_spare_servers = 3/pm.max_spare_servers = 8/' /usr/local/etc/php-fpm.d/www.conf && \
    sed -i 's/pm.min_spare_servers = 1/pm.min_spare_servers = 2/' /usr/local/etc/php-fpm.d/www.conf

EXPOSE 9000
CMD ["php-fpm"]
