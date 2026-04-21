#!/bin/bash
set -euo pipefail
echo "Starting InDrive-bluebird-delivery test environment..."


######################################
# Java / Node detection
######################################
source ./argo-test/command/detect-java-node.sh


######################################
# Init Mysql server and Redis server
######################################
source ./argo-test/command/init-mysql.sh
source ./argo-test/command/init-redis.sh


######################################
# Locate app root + ensure Composer vendor
######################################
# Default app path baked in image
APP_ROOT="${APP_ROOT:-/var/www/html}"

# If Argo mounts repo into /work and sets -w /work, detect artisan there
if [ -d /work ]; then
    CANDIDATE="$(find /work -maxdepth 2 -type f -name artisan 2>/dev/null | head -n1 || true)"
    if [ -n "$CANDIDATE" ]; then
        APP_ROOT="$(dirname "$CANDIDATE")"
    fi
fi

echo ">>> Using APP_ROOT: $APP_ROOT"
cd "$APP_ROOT"

# Ensure composer is available
if ! command -v composer >/dev/null 2>&1; then
    echo "ERROR: composer not found in PATH"; exit 1
fi

# If vendor missing (common when mounting /work), install it now
if [ ! -f vendor/autoload.php ]; then
    echo ">>> vendor/ not found -> running composer install in $APP_ROOT ..."
    COMPOSER_ALLOW_SUPERUSER=1 COMPOSER_MEMORY_LIMIT=-1 \
    composer install --no-interaction --no-progress --prefer-dist --optimize-autoloader || {
        echo "ERROR: composer install failed"; exit 1;
    }
else
    echo ">>> vendor/autoload.php found"
fi


######################################
# Laravel prep (cache, keys, migrate)
######################################
echo "All services are running"
echo ">>> Preparing Laravel directories & permissions..."

mkdir -p storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/framework/testing \
        storage/logs \
        bootstrap/cache \
        storage/clockwork

# Set proper permissions for Laravel directories
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R 775 storage bootstrap/cache
chmod 775 storage/framework/views

# Laravel configuration
echo "Configuring Laravel environment..."
php artisan config:clear --env=testing
php artisan cache:clear --env=testing
# php artisan view:clear --env=testing

# Only clear views if directory exists and has files
if [ -d "storage/framework/views" ] && [ "$(ls -A storage/framework/views 2>/dev/null)" ]; then
    echo "Clearing view cache..."
    php artisan view:clear --env=testing || echo "View clear failed, continuing..."
fi

# Generate Passport keys for API authentication
echo "Generating Passport keys..."
php artisan passport:keys --force

# Set proper permissions for Passport keys
if [ -f storage/oauth-private.key ] && [ -f storage/oauth-public.key ]; then
    chmod 644 storage/oauth-private.key storage/oauth-public.key
    export PASSPORT_PRIVATE_KEY="$(cat storage/oauth-private.key)"
    export PASSPORT_PUBLIC_KEY="$(cat storage/oauth-public.key)"
    export PASSPORT_PERSONAL_ACCESS_CLIENT_ID=
    export PASSPORT_PERSONAL_ACCESS_CLIENT_SECRET=
    echo "Passport keys configured"
else
    echo "Passport keys not found, continuing without API auth"
fi

echo

# Database migration and seeding
echo "Setting up test database..."
php artisan migrate:fresh --seed --env=testing --force


######################################
# Run all testcases with coverage
######################################
echo "Running PHPUnit tests..."

export SPLIT_SDK_KEY=
export SPLIT_REDIS_HOST=127.0.0.1
export SPLIT_REDIS_PORT=6379
export SPLIT_REDIS_PASSWORD=
export SPLIT_REDIS_TIMEOUT=881
export SPLIT_REDIS_PREFIX=
export SPLIT_BLOCK_UNTIL_READY_SEC=3
export SPLIT_LOG_LEVEL=info

echo "Environment variables:"
echo "  PASSPORT_PRIVATE_KEY: ${PASSPORT_PRIVATE_KEY}"
echo "  PASSPORT_PUBLIC_KEY: ${PASSPORT_PUBLIC_KEY}"
echo "  PASSPORT_PERSONAL_ACCESS_CLIENT_ID: ${PASSPORT_PERSONAL_ACCESS_CLIENT_ID}"
echo "  PASSPORT_PERSONAL_ACCESS_CLIENT_SECRET: ${PASSPORT_PERSONAL_ACCESS_CLIENT_SECRET}"
echo "  SPLIT_SDK_KEY: ${SPLIT_SDK_KEY}"
echo "  SPLIT_REDIS_HOST: ${SPLIT_REDIS_HOST}"
echo "  SPLIT_REDIS_PORT: ${SPLIT_REDIS_PORT}"
echo "=================================================="

# Use Laravel's custom test command with coverage
php artisan run:test --format=xml
echo "=================================================="


######################################
# Calculate the result after running the unit test successfully
######################################
# source ./argo-test/command/init-sonar-scanner.sh
source ./argo-test/command/init-codecov.sh



######################################
# 8) Cleanup
######################################
# echo "Cleaning up services..."
# service redis-server stop
# service mysql stop
# Report final status
echo "Test execution completed. Container will now exit."
exit
