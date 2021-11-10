#!/bin/bash

rm -f .php_cs.cache || true
php-cs-fixer fix --config=.php-cs-fixer.php --using-cache=no
php-cs-fixer fix --config=.php-cs-fixer.php --using-cache=no .php-cs-fixer.php server.php
prettier --write 'resources/**/*.+(js|json|scss|sass|css|vue)' '.babelrc' 'composer.json' 'package.json' 'webpack.mix.js'
