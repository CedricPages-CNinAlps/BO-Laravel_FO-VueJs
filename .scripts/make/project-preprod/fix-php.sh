#!/bin/bash

rm -f .php_cs.cache || true
php-cs-fixer fix --config=.php-cs-fixer.php --using-cache=no
php-cs-fixer fix --config=.php-cs-fixer.php --using-cache=no .php-cs-fixer.php server.php
