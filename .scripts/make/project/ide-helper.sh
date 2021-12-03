#!/bin/bash

_RUN=$1

${_RUN} "php artisan ide-helper:generate"
${_RUN} "php artisan ide-helper:meta"
