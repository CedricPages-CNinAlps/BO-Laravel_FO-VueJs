#!/bin/bash

prettier --write 'resources/**/*.+(js|json|scss|sass|css|vue)' '.babelrc' 'composer.json' 'package.json' 'webpack.mix.js'
