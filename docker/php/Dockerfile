FROM php:8.1-fpm

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libjpeg62-turbo-dev \
        libpng-dev \
        libfreetype6-dev \
        libzip-dev \
        libonig-dev \
        libcurl4-openssl-dev \
        unzip \
        git \
        msmtp \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        gd \
        pdo_mysql \
        mbstring \
        curl \
        zip \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

RUN printf "defaults\naccount default\nhost mailhog\nport 1025\nauto_from on\nfrom no-reply@example.test\n" > /etc/msmtprc \
    && chmod 600 /etc/msmtprc

RUN echo "sendmail_path = /usr/bin/msmtp -t" > /usr/local/etc/php/conf.d/sendmail.ini
