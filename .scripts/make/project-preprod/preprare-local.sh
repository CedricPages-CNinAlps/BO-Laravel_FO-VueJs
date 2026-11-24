#!/bin/bash

if [[ ! -f .env.preprod && ! -f .env.bak && -f .env ]]; then
    cp .env .env.preprod
fi

if [[ -f .env.bak ]]; then
    cp .env.bak .env && rm -f .env.bak
fi

if [ ! -f .env ]; then
    cp .env.local .env
fi

php artisan optimize:clear

php artisan config:cache
php artisan event:cache
php artisan route:cache
php artisan view:cache

yarn build
