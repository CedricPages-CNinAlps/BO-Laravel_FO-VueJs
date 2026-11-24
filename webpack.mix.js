const mix = require('laravel-mix')

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */

if (false === mix.inProduction() && true === process.env.MIX_LIVERELOAD) {
    let LiveReloadPlugin = require('webpack-livereload-plugin')

    mix.webpackConfig({
        devServer: {
            publicPath: '/',
            compress: true,
            hot: true,
            inline: true,
        },
        plugins: [new LiveReloadPlugin()],
    })
}

mix.disableNotifications()
    .options({
        processCssUrls: false,
        sassOptions: {
            includePaths: ['node_modules/compass-mixins-fixed'],
        },
        uglify: {
            parallel: true,
            uglifyOptions: {
                compress: true === mix.inProduction() || true === process.env.MIX_COMPRESS,
                mangle: true,
            },
        },
    })
    .sourceMaps(!(true === mix.inProduction() || true === process.env.MIX_VERSIONING), 'source-map')

if (true === mix.inProduction() || true === process.env.MIX_VERSIONING) {
    mix.version()
}

/**
 * Copy all files.
 */
mix.copy('resources/images', 'public/images')
    // .copy('node_modules/roboto-font/fonts/Roboto', 'public/fonts/Roboto')
    .copy('node_modules/@fontsource/fira-sans/files', 'public/fonts/Fira')
    .copy('node_modules/@mdi/font/fonts', 'public/fonts')
    .copy('resources/videos', 'public/videos')

// Front-end
// P4 : les pages chargées à la demande (import() dans front.js) vont dans public/js/chunks/.
mix.webpackConfig({output: {chunkFilename: 'js/chunks/[name].js?id=[chunkhash]'}})
// mix.vue({ version: 2 }).js('resources/js/app.js', 'public/js')
mix.vue({ version: 2 }).js('resources/js/front.js', 'public/js'); // site public (D3 : était admin.js)

// Back-end
mix.js('resources/js/backoffice.js', 'public/js').postCss('resources/css/app.css', 'public/css', [require('postcss-import'), require('tailwindcss'), require('autoprefixer')]);

// mix.postCss('resources/css/app.css', 'public/css', [require('postcss-import'), require('tailwindcss'), require('autoprefixer')])

