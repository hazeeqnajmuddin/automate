#!/usr/bin/env bash
set -e

cd /var/www/html

# Remove any .env file so Laravel reads cloud environment variables directly
rm -f .env

# Default environment settings for cloud container
export APP_NAME="${APP_NAME:-AutoMate}"
export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"
export SESSION_DRIVER="${SESSION_DRIVER:-cookie}"
export CACHE_STORE="${CACHE_STORE:-file}"
export AI_SERVICE_URL="${AI_SERVICE_URL:-http://127.0.0.1:8001}"

# Generate or normalize APP_KEY for Laravel AES-256-CBC (requires 32-byte key).
if [ -z "${APP_KEY}" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
elif [[ "${APP_KEY}" != base64:* ]]; then
    export APP_KEY="$(php -r '
        $k = getenv("APP_KEY");
        if (strlen($k) === 32) { echo $k; }
        elseif (($d = base64_decode($k, true)) !== false && strlen($d) === 32) { echo "base64:" . $k; }
        else { echo "base64:" . base64_encode(hash("sha256", $k, true)); }
    ')"
fi

# Zero-config SQLite fallback in a dedicated writable directory (so www-data can write WAL/journal files)
if [ -z "${DB_HOST}" ] && [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p /tmp/automate-db
    export DB_CONNECTION="sqlite"
    export DB_DATABASE="${DB_DATABASE:-/tmp/automate-db/automate.sqlite}"
    touch "${DB_DATABASE}"
    chmod -R 777 /tmp/automate-db
fi

php artisan config:clear
php artisan view:clear
php artisan storage:link || true

php artisan migrate --force
php artisan db:seed --force

# Cache resolved config & views and ensure www-data can read/write runtime dirs
php artisan config:cache
php artisan view:cache
chmod -R 777 storage bootstrap/cache
if [ -d /tmp/automate-db ]; then
    chmod -R 777 /tmp/automate-db
fi

echo "Starting AutoMate FastAPI Decision Tree microservice on 127.0.0.1:8001..."
/opt/ai-venv/bin/uvicorn main:app --app-dir /var/www/html/ai_service --host 127.0.0.1 --port 8001 --no-access-log &

for i in $(seq 1 20); do
    if curl -fsS http://127.0.0.1:8001/health >/dev/null 2>&1; then
        echo "FastAPI AI engine is healthy."
        break
    fi
    sleep 1
done

echo "Starting PHP-FPM (OPcache + JIT enabled) on 127.0.0.1:9000..."
php-fpm -D

LISTEN_PORT="${PORT:-7860}"
sed "s/__LISTEN_PORT__/${LISTEN_PORT}/g" /etc/nginx/nginx.conf.template > /tmp/nginx.conf
echo "Starting Nginx on 0.0.0.0:${LISTEN_PORT}..."
exec nginx -c /tmp/nginx.conf -g "daemon off;"
