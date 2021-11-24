#!/bin/bash

_RUN=$1

${_RUN} "vendor/bin/phpstan analyse --memory-limit=2G"
