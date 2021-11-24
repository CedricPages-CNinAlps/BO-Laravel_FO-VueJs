#!/bin/bash

_COMPOSE=$1
_RUN=$2

echo $_RUN

${_COMPOSE} pull --ignore-pull-failures
${_COMPOSE} build --force-rm --pull --no-cache
${_COMPOSE} up -d --remove-orphans

if [ ! -f .env ]; then
    cp .env.example .env
fi

${_RUN} """chown -R 1000:www /var/www"""
${_RUN} "chmod -R 0777 /var/www/storage /var/www/bootstrap"

if [ ! -d node_modules ]; then
    ${_RUN} "yarn install --ignore-engines"
else
    ${_RUN} "yarn install --ignore-engines --frozen-lockfile"
fi
${_RUN} "npx browserslist@latest --update-db"
${_RUN} "yarn development"

${_RUN} "composer install --no-progress --profile --no-interaction --prefer-dist --optimize-autoloader"
${_RUN} "composer run-script renew-app"

${_RUN} "php artisan ide-helper:generate"
${_RUN} "php artisan ide-helper:meta"

${_RUN} "php artisan migrate:fresh --force --seed"

if [ ! -d public/storage ]; then
    ${_RUN} "php artisan storage:link"
fi

${_RUN} "chown -R 1000:www /var/www"
${_RUN} "chmod -R 0777 /var/www/storage /var/www/bootstrap/cache"

${_RUN} "rm -Rf storage/logs/*"

${_COMPOSE} up -d app
${_COMPOSE} up -d
