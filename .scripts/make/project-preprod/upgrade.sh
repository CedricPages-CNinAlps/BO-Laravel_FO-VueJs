#!/bin/bash

composer update --no-progress --profile --no-interaction --prefer-dist --optimize-autoloader
yarn upgrade --ignore-engines --latest
