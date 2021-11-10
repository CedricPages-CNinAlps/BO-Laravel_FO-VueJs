#!/bin/bash

if [ ! -f .env ]; then
    cp .env.example .env
fi

if [ ! -d node_modules ]; then
    yarn install --ignore-engines
else
    yarn install --ignore-engines --frozen-lockfile
fi
npx browserslist@latest --update-db
yarn development

composer install --no-progress --profile --no-interaction --prefer-dist --optimize-autoloader
composer run-script renew-app

php artisan ide-helper:generate
php artisan ide-helper:meta

# php artisan migrate:fresh --force --seed

if [ ! -d public/storage ]; then
    php artisan storage:link
fi

rm -Rf storage/logs/*
