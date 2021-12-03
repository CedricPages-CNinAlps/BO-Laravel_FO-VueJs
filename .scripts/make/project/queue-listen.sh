#!/bin/bash

_RUN=$1

${_RUN} "php artisan queue:listen"
