#!/bin/bash

rm -Rf public/build/* public/css/* public/js/* storage/debugbar
composer run-script renew-app
php artisan debugbar:clear
php artisan event:clear
