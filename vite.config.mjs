import {defineConfig} from 'vite'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'
import vuetify from 'vite-plugin-vuetify'

// Remplace Laravel Mix (Refonte-Vite). Sortie : public/build/ + manifest, lus par @vite() dans les vues Blade.
export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/front.js', 'resources/js/backoffice.js', 'resources/js/qr-totp.js'],
            refresh: true,
        }),
        // Les chemins absolus (/assets/…, /images/…) sont servis par public/ : ne pas les transformer en imports.
        vue({template: {transformAssetUrls: {base: null, includeAbsolute: false}}}),
        vuetify({autoImport: true}), // composants Vuetify importés à la demande
    ],
    // Les variables MIX_* du .env restent lues telles quelles (import.meta.env.MIX_…) : rien à renommer sur les serveurs.
    envPrefix: ['VITE_', 'MIX_'],
    // Babel (Mix) visait IE11 et Safari 10 ; par défaut Vite 7 exige Safari 16. Compromis : navigateurs de 2020-2021 (iOS 14+).
    // shortcut: pas de polyfills (plugin-legacy), à ajouter si Matomo montre des visites sur de plus vieux navigateurs.
    build: {
        target: ['es2020', 'chrome87', 'edge88', 'firefox78', 'safari14'],
    },
    resolve: {
        // Les composants s'importent sans l'extension .vue, comme sous webpack.
        extensions: ['.mjs', '.js', '.json', '.vue'],
    },
})
