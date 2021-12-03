#!/bin/bash

_RUN=$1

${_RUN} "php artisan migrate:fresh --force --seed"
