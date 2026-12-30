#!/usr/bin/env bash
set -e

cd /var/www/html

# Remove any .env file so Laravel reads cloud environment variables directly
# (when .env exists without --no-reload, Laravel's ServeCommand strips $_ENV)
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
# Render's generateValue: true creates a raw secret/base64 string without "base64:" prefix.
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

# Cache resolved config & views so HTTP workers serve requests fast with exact env values
php artisan config:cache
php artisan view:cache

echo "Starting AutoMate FastAPI Decision Tree microservice on 127.0.0.1:8001..."
/opt/ai-venv/bin/uvicorn main:app --app-dir /var/www/html/ai_service --host 127.0.0.1 --port 8001 &

# Wait briefly for FastAPI models to finish loading
for i in $(seq 1 20); do
    if curl -fsS http://127.0.0.1:8001/health >/dev/null 2>&1; then
        echo "FastAPI AI engine is healthy."
        break
    fi
    sleep 1
done

LISTEN_PORT="${PORT:-7860}"
export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-4}"
echo "Starting AutoMate Laravel web server on 0.0.0.0:${LISTEN_PORT}..."
exec php artisan serve --no-reload --host=0.0.0.0 --port="${LISTEN_PORT}"
