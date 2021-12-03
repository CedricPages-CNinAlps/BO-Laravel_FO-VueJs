#!/bin/bash

_RUN=$1

${_RUN} "php artisan config:cache"
${_RUN} "php artisan event:cache"
${_RUN} "php artisan route:cache"
${_RUN} "php artisan view:cache"
