#!/bin/bash

_RUN=$1

${_RUN} "prettier --write 'resources/**/*.+(js|json|scss|sass|css|vue)' '.babelrc' 'composer.json' 'package.json' 'webpack.mix.js'"
