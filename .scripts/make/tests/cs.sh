#!/bin/bash

_RUN=$1

${_RUN} "rm -f .php_cs.cache || true"
${_RUN} "php-cs-fixer fix --config=.php-cs-fixer.php --using-cache=no --dry-run --diff"
${_RUN} "php-cs-fixer fix --config=.php-cs-fixer.php --using-cache=no --dry-run --diff .php-cs-fixer.php server.php"
${_RUN} "prettier --check 'resources/**/*.+(js|json|scss|sass|css|vue)' '.babelrc' 'composer.json' 'package.json' 'webpack.mix.js'"
