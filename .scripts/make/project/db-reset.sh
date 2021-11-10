#!/bin/bash

php artisan migrate:fresh --database=mysql --force --seed
