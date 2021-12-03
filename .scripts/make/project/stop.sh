#!/bin/bash

_RUN=$1

if [ -f .env.bak ]; then
    cp .env.bak .env && rm -f .env.bak
fi

if [ -d vendor ]; then
    ${_RUN} "php artisan view:clear && php artisan route:clear && php artisan config:clear && php artisan db:wipe" # remove all table in DB
fi

docker-compose down -v
