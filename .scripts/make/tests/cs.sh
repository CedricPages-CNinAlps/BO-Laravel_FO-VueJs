#!/bin/bash

rm -f .php_cs.cache || true
php-cs-fixer fix --config=.php-cs-fixer.php --using-cache=no --dry-run --diff
php-cs-fixer fix --config=.php-cs-fixer.php --using-cache=no --dry-run --diff .php-cs-fixer.php server.php
prettier --check 'resources/**/*.+(js|json|scss|sass|css|vue)' '.babelrc' 'composer.json' 'package.json' 'webpack.mix.js'
