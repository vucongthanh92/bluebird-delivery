#!/bin/bash

if [ "$SERVICE_TYPE" == "http" ]; then

    # install split-sync
    set -eux; \
        curl -L -o install_linux.bin "https://downloads.split.io/synchronizer/install_split_sync_linux.bin"; \
        chmod 755 install_linux.bin; \
        ./install_linux.bin || true; \
        if [ ! -x /usr/local/bin/split-sync ] && [ ! -x /usr/local/bin/split_sync ]; then \
            (unzip -o Unpacked.zip || true); \
        if [ -f split_sync_linux ]; then install -m 755 ./split_sync_linux /usr/local/bin/split-sync; fi; \
        fi; \
        if [ -x /usr/local/bin/split_sync ] && [ ! -e /usr/local/bin/split-sync ]; then \
            ln -sf /usr/local/bin/split_sync /usr/local/bin/split-sync; \
        fi; \
    rm -f install_linux.bin Unpacked.zip || true

    # Setup database
    echo 'Setting up database'
    php artisan migrate

    # Setup Laravel Passport only if keys are missing
    if [ ! -f storage/oauth-private.key ] || [ ! -f storage/oauth-public.key ]; then
        php artisan passport:keys
    else
        echo 'Passport keys already exist, skipping key generation'
    fi

    # Setup cache folders
    echo 'Setting up cache folders'
    mkdir -p storage/framework
    mkdir -p storage/framework/cache
    mkdir -p storage/framework/sessions
    mkdir -p storage/framework/views

    chmod -R 775 storage

    php artisan cache:clear
    php artisan config:clear
    php artisan view:clear

    # chmod 775 .env

    # print info
    echo 'Application is ready'

    php artisan about
    php artisan env
    php artisan storage:link

    while true
    do
        php artisan schedule:run >> /dev/null 2>&1
        sleep 60
    done &

    # Start split-sync service in background
    echo 'Starting split-sync service'
    if [ -x /usr/local/bin/split-sync ]; then
        if [ -f .env ]; then
            export $(grep -v '^#' .env | grep -E '^(SPLIT_SDK_KEY|SPLIT_REDIS_HOST|SPLIT_REDIS_PORT|SPLIT_REDIS_PASSWORD)=' | xargs)
        fi

        /usr/local/bin/split-sync \
            -apikey      "${SPLIT_SDK_KEY}" \
            -redis-host  "${SPLIT_REDIS_HOST}" \
            -redis-port  "${SPLIT_REDIS_PORT}" \
            -redis-pass  "${SPLIT_REDIS_PASSWORD}" &

        echo 'Split-sync service started successfully'
    else
        echo 'Warning: split-sync binary not found, continuing without split synchronization'
    fi
    # end split-sync service

    # Start queue listener in background and Laravel serve as main process
    exec php artisan queue:listen --queue=high,default,low -v & php artisan serve --host=0.0.0.0 --port=8000

else
    exec php artisan reverb:start --port=8080
fi
