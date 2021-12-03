#!/bin/bash

_RUN=$1

rm -Rf public/build/* public/css/* public/js/* storage/debugbar

${_RUN} "composer run-script renew-app"
${_RUN} "php artisan debugbar:clear"
${_RUN} "php artisan event:clear"
