<template>
    <footer class="pied">
        <div class="conteneur">
            <div class="pied__grille">
                <section v-for="item in footerItemsList" :key="item.id" class="pied__bloc"
                         :class="{'pied__bloc--large': item.id === premier}" :aria-label="item.item">
                    <router-link v-if="item.id === premier" to="/" class="pied__logo" aria-label="Groupe MO, accueil">
                        <span class="pied__pastille"><img src="/assets/logos/Groupe_MO-fond-sombre.svg" alt="" width="74" height="52"></span>
                        Groupe MO
                    </router-link>
                    <h3 v-else>{{ item.item }}</h3>

                    <!-- Textes saisis dans le BO : habillés par .pied__contenu (styles en ligne neutralisés) -->
                    <div v-if="item.content !== null" class="pied__contenu" v-safe-html="item.content"></div>
                    <template v-for="n in 12" :key="n">
                        <div v-if="item['champs_' + n]" class="pied__contenu" v-safe-html="item['champs_' + n]"></div>
                    </template>

                    <ul v-if="logosDe(item.id).length" class="pied__logos">
                        <li v-for="logo in logosDe(item.id)" :key="logo.id">
                            <a :href="logo.urlLogo" :title="logo.altLogo + ' ' + logo.nameLogo">
                                <span class="pied__logo-img"><img :src="logo.srcLogo" :alt="logo.altLogo" loading="lazy"></span>
                                <span v-if="item.item !== 'Récompense'">{{ logo.nameLogo }}</span>
                            </a>
                        </li>
                    </ul>

                    <div v-if="reseauxDe(item.id).length" class="pied__reseaux">
                        <a v-for="reseau in reseauxDe(item.id)" :key="reseau.nameNetwork" :href="reseau.urlNetwork"
                           :title="reseau.nameNetwork" target="_blank" rel="noopener">
                            <img :src="reseau.srcNetwork" :alt="reseau.altNetwork">
                        </a>
                    </div>
                </section>
            </div>
            <div class="pied__bas">
                <span>© {{ new Date().getFullYear() }} Groupe MO. Tous droits réservés.</span>
                <span>
                    <router-link to="/conditions-generales-utilisation">Mentions légales</router-link> ·
                    <router-link to="/conditions-generales-ventes-professionnels">CGV pros</router-link> ·
                    <router-link to="/conditions-generales-ventes-consommateurs">CGV particuliers</router-link> ·
                    <a href="#tarteaucitron">Cookies</a>
                </span>
            </div>
        </div>
    </footer>
</template>

<script>
import store from "../../stores/app";

export default {
    name: 'FooterNew',
    computed: {
        footerItemsList() {
            return store.getters['general/footerItemsList']
        },
        footerLogosList() {
            return store.getters['general/footerLogosList']
        },
        footerNetworksList() {
            return store.getters['general/footerNetworksList']
        },
        premier() {
            return this.footerItemsList[0]?.id
        },
    },
    methods: {
        logosDe(id) {
            return this.footerLogosList.filter(logo => logo.footers_id === id)
        },
        reseauxDe(id) {
            return this.footerNetworksList.filter(reseau => reseau.footers_id === id)
        },
    },
}
</script>

<style scoped>
.pied { position: relative; background: var(--encre); color: var(--texte-inverse-2); padding: var(--e-9) 0 var(--e-6); font-size: .9375rem; }
.pied::before { content: ""; position: absolute; inset: 0 0 auto; height: 4px; background: var(--degrade); }
.pied__grille { display: grid; gap: var(--e-7) var(--e-6); grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); }
.pied__bloc--large { grid-column: span 2; }
.pied h3 { color: var(--blanc); font-size: 1rem; margin-bottom: var(--e-4); }
.pied a { text-decoration: none; transition: color var(--d-rapide); }
.pied a:hover { color: var(--blanc); }
.pied__logo { display: inline-flex; align-items: center; gap: var(--e-3); color: var(--blanc); font-weight: 800; font-size: 1.15rem; margin-bottom: var(--e-4); }
.pied__pastille { display: grid; place-items: center; }
.pied__pastille img { height: 52px; width: auto; }
/* Textes du BO : tailles, alignements et polices en ligne de l'éditeur neutralisés */
.pied__contenu :deep(*) { font-size: inherit !important; font-family: inherit !important; text-align: left !important; color: inherit; line-height: 1.7; }
.pied__contenu :deep(p) { margin: 0 0 var(--e-2); }
.pied__contenu :deep(table) { width: auto !important; margin: 0 !important; border: 0 !important; }
.pied__contenu :deep(td) { padding: 0 var(--e-2) 0 0; border: 0 !important; }
.pied__contenu :deep(img) { width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,.9); padding: 6px; transition: transform var(--d-moyen) var(--courbe-sortie); }
.pied__contenu :deep(a:hover img) { transform: translateY(-3px); }
.pied__logos { list-style: none; margin: 0; padding: 0; display: grid; gap: var(--e-3); }
.pied__logos a { display: flex; align-items: center; gap: var(--e-3); }
.pied__logo-img { display: grid; place-items: center; width: 64px; height: 44px; border-radius: var(--r-petit); background: var(--blanc); padding: 4px; flex-shrink: 0; overflow: hidden; font-size: 0; } /* image absente : son texte de remplacement ne déborde pas */
.pied__logo-img img { max-width: 100%; max-height: 100%; object-fit: contain; }
.pied__reseaux { display: flex; gap: var(--e-2); margin-top: var(--e-4); }
.pied__reseaux a { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; background: rgba(255,255,255,.9); transition: transform var(--d-moyen) var(--courbe-sortie), background-color var(--d-rapide); }
.pied__reseaux a:hover { transform: translateY(-3px); background: var(--blanc); }
.pied__reseaux img { width: 26px; height: 26px; }
.pied__bas { display: flex; flex-wrap: wrap; justify-content: space-between; gap: var(--e-4); margin-top: var(--e-8); padding-top: var(--e-5); border-top: 1px solid rgba(255,255,255,.1); font-size: var(--t-petit); }
@media (max-width: 599px) { .pied__bloc--large { grid-column: auto; } }
</style>
