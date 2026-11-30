import {defineConfig} from 'vite'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'
import vuetify from 'vite-plugin-vuetify'
import {cpSync} from 'node:fs'

// F2 : TinyMCE (BO) et tarteaucitron (site) servis par le site lui-même et non plus par un CDN : versions figées par
// yarn.lock, aucun script tiers. Ils chargent leurs modules (plugins, langues, services) à côté de leur fichier
// principal : on copie donc le paquet entier, au build et au démarrage du serveur de développement.
const VENDOR = {tinymce: 'tinymce', tarteaucitron: 'tarteaucitronjs'}
const copierVendor = () => {
    for (const [dossier, paquet] of Object.entries(VENDOR)) {
        // TinyMCE chargé en .min.js charge aussi ses modules en .min.js : les sources et les types ne sont pas servis
        const utile = f => dossier !== 'tinymce' || !/(?<!\.min)\.js$|\.d\.ts$|\.md$/.test(f)
        cpSync(`node_modules/${paquet}`, `public/build/vendor/${dossier}`, {recursive: true, filter: utile})
    }
}

// Remplace Laravel Mix (Refonte-Vite). Sortie : public/build/ + manifest, lus par @vite() dans les vues Blade.
export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/front.js', 'resources/js/backoffice.js', 'resources/js/qr-totp.js'],
            refresh: true,
        }),
        // Les chemins absolus (/assets/…, /images/…) sont servis par public/ : ne pas les transformer en imports.
        vue({template: {transformAssetUrls: {base: null, includeAbsolute: false}}}),
        vuetify({autoImport: true, styles: {configFile: 'resources/css/vuetify-settings.scss'}}), // composants à la demande, styles réduits (F6)
        {name: 'copier-vendor', configureServer: copierVendor, closeBundle: copierVendor},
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
