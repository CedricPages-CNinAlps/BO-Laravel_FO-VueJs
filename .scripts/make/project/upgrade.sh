#!/bin/bash

_RUN=$1

${_RUN} "composer update --no-progress --profile --no-interaction --prefer-dist --optimize-autoloader"
${_RUN} "yarn upgrade --ignore-engines --latest"
