#!/bin/bash

cp .env .env.bak
cp .env.test .env

${_RUN} "composer run-script renew-app"
${_RUN} "vendor/bin/phpunit --stderr --colors=never"

cp .env.bak .env
rm -f .env.bak

${_RUN} "composer run-script renew-app"
