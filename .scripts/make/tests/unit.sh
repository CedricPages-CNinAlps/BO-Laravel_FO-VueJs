#!/bin/bash

cp .env .env.bak
cp .env.test .env
composer run-script renew-app
vendor/bin/phpunit --stderr --colors=never
cp .env.bak .env
rm -f .env.bak
composer run-script renew-app
