#!/bin/bash

_RUN=$1

${_RUN} "rm -f .php_cs.cache || true"
${_RUN} "php-cs-fixer fix --config=.php-cs-fixer.php --using-cache=no"
${_RUN} "php-cs-fixer fix --config=.php-cs-fixer.php --using-cache=no .php-cs-fixer.php server.php"
