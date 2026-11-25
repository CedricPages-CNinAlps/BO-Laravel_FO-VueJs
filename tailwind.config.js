const defaultTheme = require('tailwindcss/defaultTheme');

module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    // Bootstrap utilise .collapse pour le menu : la version Tailwind (visibility: collapse) le rendait invisible.
    blocklist: ['collapse'],

    theme: {
        extend: {
            // Refonte-Design : même police et mêmes couleurs que le site public (resources/css/tokens.css).
            // Tailwind a besoin de vraies couleurs (opacités) : valeurs recopiées des jetons, à garder identiques.
            fontFamily: {
                sans: ['"Plus Jakarta Sans Variable"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                encre: '#15132e',
                vert: {50: '#e3f4ec', 100: '#c6e9d9', 200: '#a6dcc4', 300: '#66c29d', 400: '#26a877', 500: '#00b36c', 600: '#00875a', 700: '#006b47', 800: '#00533a'},
            },
        },
    },

    variants: {
        extend: {
            opacity: ['disabled'],
        },
    },

    plugins: [require('@tailwindcss/forms')],
};
