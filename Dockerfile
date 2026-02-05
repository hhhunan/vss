FROM php:8.4-fpm

ARG USER=www-data
ARG UID=1000
ARG GID=1000

RUN apt-get update && apt-get install -y \
    git \
    ffmpeg \
    curl \
    unzip \
    zip \
    netcat-openbsd \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    supervisor \
    nodejs \
    npm \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo \
        pdo_mysql \
        gd \
        mbstring \
        zip \
        exif \
        pcntl \
        bcmath \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*



RUN groupmod -g ${GID} ${USER} \
 && usermod -u ${UID} -g ${GID} ${USER}

RUN mkdir -p /var/www/storage/logs && \
    chown -R ${USER}:${USER} /var/www/storage/logs && \
    chmod -R 755 /var/www/storage/logs

WORKDIR /var/www

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY . .

RUN chown -R ${USER}:${USER} /var/www && \
    chmod -R 755 /var/www/storage && \
    chmod -R 755 /var/www/bootstrap/cache

COPY docker/supervisor/supervisord.conf /etc/supervisor/supervisord.conf
COPY docker/supervisor/horizon.conf /etc/supervisor/conf.d/horizon.conf

USER ${USER}

EXPOSE 9000

CMD ["php-fpm"]
