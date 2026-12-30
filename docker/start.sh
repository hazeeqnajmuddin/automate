#!/usr/bin/env bash
set -e

cd /var/www/html

if [ ! -f .env ]; then
    cp .env.example .env
fi

# Default environment settings for cloud container
export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"
export SESSION_DRIVER="${SESSION_DRIVER:-cookie}"
export CACHE_STORE="${CACHE_STORE:-file}"
export AI_SERVICE_URL="${AI_SERVICE_URL:-http://127.0.0.1:8001}"

# Generate APP_KEY dynamically if not provided via cloud env vars
if [ -z "${APP_KEY}" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

# Zero-config SQLite fallback when no external MySQL (e.g. TiDB Cloud) is configured
if [ -z "${DB_HOST}" ] && [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    export DB_CONNECTION="sqlite"
    export DB_DATABASE="${DB_DATABASE:-/tmp/automate.sqlite}"
    touch "${DB_DATABASE}"
fi

php artisan config:clear
php artisan view:clear
php artisan storage:link || true

php artisan migrate --force
php artisan db:seed --force

echo "Starting AutoMate FastAPI Decision Tree microservice on 127.0.0.1:8001..."
/opt/ai-venv/bin/uvicorn main:app --app-dir /var/www/html/ai_service --host 127.0.0.1 --port 8001 &

# Wait briefly for FastAPI models to finish loading
for i in $(seq 1 15); do
    if curl -fsS http://127.0.0.1:8001/health >/dev/null 2>&1; then
        echo "FastAPI AI engine is healthy."
        break
    fi
    sleep 1
done

LISTEN_PORT="${PORT:-7860}"
export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-4}"
echo "Starting AutoMate Laravel web server on 0.0.0.0:${LISTEN_PORT}..."
exec php artisan serve --host=0.0.0.0 --port="${LISTEN_PORT}"
