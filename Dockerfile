# Stage 1: Build Vite 7 frontend assets with Node 22
FROM node:22-bookworm-slim AS frontend

WORKDIR /app
COPY package.json package-lock.json vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm ci && npm run build

# Stage 2: Nginx + PHP 8.2-FPM (OPcache + JIT) + Python 3 FastAPI runtime
FROM php:8.2-fpm-bookworm

RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    curl \
    git \
    nginx \
    unzip \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libsqlite3-dev \
    python3 \
    python3-venv \
    python3-pip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql pdo_sqlite mbstring exif pcntl bcmath gd zip opcache \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# 1. Install Python ML dependencies in an isolated virtualenv (cached layer)
COPY ai_service/requirements.txt /tmp/ai-requirements.txt
RUN python3 -m venv /opt/ai-venv \
    && /opt/ai-venv/bin/pip install --no-cache-dir --upgrade pip \
    && /opt/ai-venv/bin/pip install --no-cache-dir -r /tmp/ai-requirements.txt

# 2. Install PHP Composer dependencies (cached layer)
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# 3. Copy application source & compiled Vite assets
COPY . .
COPY --from=frontend /app/public/build ./public/build
RUN composer dump-autoload --optimize --no-dev

# 4. Configure PHP OPcache, PHP-FPM, and Nginx template
COPY docker/opcache.ini /usr/local/etc/php/conf.d/opcache-prod.ini
COPY docker/php-fpm.conf /usr/local/etc/php-fpm.d/zzz-automate.conf
COPY docker/nginx.conf.template /etc/nginx/nginx.conf.template
RUN sed -i 's/\r$//' /usr/local/etc/php/conf.d/opcache-prod.ini \
    /usr/local/etc/php-fpm.d/zzz-automate.conf \
    /etc/nginx/nginx.conf.template \
    && chmod -R a+rX /var/www/html/public

# Ensure writable directories for both PHP-FPM (www-data) and non-root containers
RUN mkdir -p storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    storage/app/public \
    bootstrap/cache \
    && chmod -R 777 storage bootstrap/cache

COPY docker/start.sh /usr/local/bin/start.sh
RUN sed -i 's/\r$//' /usr/local/bin/start.sh && chmod +x /usr/local/bin/start.sh

EXPOSE 7860

CMD ["/usr/local/bin/start.sh"]
