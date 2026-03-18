#!/bin/sh
set -e

# In Cloud Run and containers, prefer runtime environment variables over .env.example defaults.
# Copying .env.example can force sqlite/session defaults unexpectedly.

# Ensure APP_KEY exists. If not provided at runtime, generate an ephemeral one.
if [ -z "${APP_KEY:-}" ]; then
    if [ -f /var/www/html/.env ] && grep -q '^APP_KEY=$' /var/www/html/.env; then
        php artisan key:generate --force --no-interaction || true
        export APP_KEY="$(grep '^APP_KEY=' /var/www/html/.env | cut -d '=' -f2-)"
    fi

    if [ -z "${APP_KEY:-}" ]; then
        export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
    fi
fi

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

if [ "${RUN_SEEDERS:-false}" = "true" ]; then
    php artisan db:seed --force --no-interaction
fi

if [ "${RUN_MIGRATE_SEED:-false}" = "true" ]; then
    php artisan migrate --seed --force --no-interaction
fi

if [ "${RUN_BOT:-false}" = "true" ]; then
    if [ -z "${TELEGRAM_BOT_TOKEN:-}" ]; then
        echo "RUN_BOT is true but TELEGRAM_BOT_TOKEN is empty; skipping bot startup."
    else
        export API_BASE_URL="${API_BASE_URL:-http://127.0.0.1}"
        export PRODUCT_TYPES_URL="${PRODUCT_TYPES_URL:-${API_BASE_URL}/api/telegram/product-types}"
        export BUY_ORDER_URL="${BUY_ORDER_URL:-${API_BASE_URL}/api/telegram/buy-orders}"
        export TELEGRAM_LOG_URL="${TELEGRAM_LOG_URL:-${API_BASE_URL}/api/telegram/log}"
        python3 /var/www/html/text.py &
        echo "Bot started in background (RUN_BOT=true)."
    fi
fi

exec "$@"
