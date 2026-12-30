FROM php:8.2-cli-bookworm

# Install system packages, PHP extensions, Node.js, and Python 3 for FastAPI ML service
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    curl \
    git \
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
    nodejs \
    npm \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql pdo_sqlite mbstring exif pcntl bcmath gd zip \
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

# 3. Install Node dependencies & build Vite assets (cached layer)
COPY package.json package-lock.json vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm ci && npm run build && rm -rf node_modules

# 4. Copy application source
COPY . .
RUN composer dump-autoload --optimize --no-dev

# Ensure writable directories for non-root containers (Render & Hugging Face Spaces)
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
