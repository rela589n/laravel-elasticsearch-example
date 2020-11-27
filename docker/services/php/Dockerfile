FROM php:7.4-fpm

# Arguments defined in docker-compose.yml
ARG uname
ARG gid
ARG uid

# Install system dependencies
RUN apt-get update \
    && apt-get install -y \
        build-essential \
        dpkg-dev \
        libpng-dev \
        libpq-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libjpeg-dev \
        libonig-dev \
        libxml2-dev \
        libzip-dev \
        locales \
        zip \
        unzip \
        jpegoptim \
        optipng \
        pngquant \
        gifsicle \
        vim \
        curl \
        cron \
        openssl

# Clear cache
RUN apt-get clean \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/* /var/cache/*

# Install Xdebug
RUN pecl install xdebug
RUN docker-php-ext-enable xdebug

RUN docker-php-ext-configure gd \
  --enable-gd \
  --with-jpeg

# Install PHP extensions
RUN docker-php-ext-install pdo mbstring exif pcntl bcmath gd sockets

# Install PostgreSQL PDO
RUN docker-php-ext-install pdo_pgsql pgsql

# Install MYSQL PDO
RUN docker-php-ext-install pdo_mysql

ADD ./php.ini /usr/local/etc/php/php.ini

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Create system user to run Composer and Artisan Commands
RUN groupadd --gid $gid $uname
RUN useradd -G www-data,root -s /bin/bash --uid $uid --gid $gid $uname

RUN mkdir -p /home/$uname/.composer && \
    chown -R $uname:$uname /home/$uname

# Set working directory
WORKDIR /var/www

USER $uname
