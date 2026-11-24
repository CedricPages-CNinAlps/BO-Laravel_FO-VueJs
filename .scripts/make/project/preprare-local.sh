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

${_RUN} "php artisan optimize:clear"

if grep -Fxq "APP_CACHE=true" .env; then
    ${_RUN} "php artisan config:cache"
    ${_RUN} "php artisan event:cache"
    ${_RUN} "php artisan route:cache"
    ${_RUN} "php artisan view:cache"
    ${_RUN} "php artisan package:discover"
    ${_RUN} "php artisan optimize"
fi;

${_RUN} "yarn build"
