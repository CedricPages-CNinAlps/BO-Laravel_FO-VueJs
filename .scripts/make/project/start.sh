#!/bin/bash

_COMPOSE=$1
_RUN=$2

${_COMPOSE} pull --ignore-pull-failures
${_COMPOSE} build --force-rm --pull --no-cache
${_COMPOSE} up -d --remove-orphans

if [ ! -f .env ]; then
    cp .env.example .env
fi

#${_RUN} "rm -Rf ./vendor/ composer.lock ./node_modules/ yarn.lock package.lock && yarn cache clean"
${_RUN} "chown -R 1000:www /var/www && chmod -R 0777 /var/www/storage /var/www/bootstrap /var/www/node_modules"

if [ ! -d node_modules ]; then
    ${_RUN} "yarn install --ignore-engines && yarn development"
else
    ${_RUN} "yarn install --ignore-engines --frozen-lockfile && yarn development"
fi

${_RUN} "composer install --no-progress --profile --no-interaction --prefer-dist --optimize-autoloader && composer run-script renew-app && php artisan ide-helper:generate && php artisan ide-helper:meta && php artisan migrate:fresh --force --seed"

if [ ! -d public/storage ]; then
    ${_RUN} "php artisan storage:link"
fi

${_RUN} "chown -R 1000:www /var/www && chmod -R 0777 /var/www/storage /var/www/bootstrap/cache /var/www/node_modules && rm -Rf storage/logs/*"

${_COMPOSE} up -d app
${_COMPOSE} up -d
