#!/bin/bash

if [[ ! -f .env.local && ! -f .env.bak && -f .env ]]; then
    cp .env .env.local
fi

if [[ ! -f .env.bak && -f .env ]]; then
    cp .env .env.bak
fi

cp .env.preprod .env
php artisan config:cache
php artisan event:cache
php artisan route:cache
php artisan view:cache

${_RUN} "yarn build"
