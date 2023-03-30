#!/bin/bash

if [[ ! -f structure-robots/.env.local && ! -f structure-robots/.env.bak && -f .env ]]; then
    cp .env structure-robots/.env.local
fi

if [[ ! -f structure-robots/.env.bak && -f .env ]]; then
    cp .env structure-robots/.env.bak
fi

cp structure-robots/.env.preprod .env
cp .env structure-robots/.env.save
#cp structure-robots/sitemapPreprod.xml public/sitemap.xml
cp structure-robots/robotsPreprod.txt public/robots.txt
cp structure-robots/webPreprod.php routes/web.php

php artisan optimize:clear

php artisan config:cache
php artisan event:cache
php artisan route:cache
php artisan view:cache

yarn prod
