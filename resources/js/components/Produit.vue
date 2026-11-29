<template>
    <!-- Fiche produit unique : /nos-produits/:urlProduct et /nos-marques/:urlBrand/:urlProduct (retour vers la marque) -->
    <div v-if="produit" class="product-pages" itemscope itemtype="https://schema.org/Product">
        <Jumbotron :title="produit.name" :sur-titre="produit.brand" :ariane="produit.name" :parent="parent"/>

        <section class="section">
            <span itemprop="name" hidden>{{ produit.name }}</span>
            <div itemprop="offers" itemtype="https://schema.org/AggregateOffer" itemscope hidden>
                <meta itemprop="priceCurrency" content="EUR"/>
            </div>
            <div class="conteneur fiche">

                <div class="galerie" v-revele>
                    <div class="galerie__principale">
                        <Transition name="fondu" mode="out-in">
                            <img :key="image.src" :src="image.src" :alt="image.alt || produit.name" itemprop="image">
                        </Transition>
                    </div>
                    <div v-if="images.length > 1" class="galerie__vignettes" role="tablist" aria-label="Images du produit">
                        <button v-for="(item, i) in images" :key="i" type="button" role="tab" :aria-selected="String(i === choisie)"
                                :aria-label="'Image ' + (i + 1)" @click="choisie = i">
                            <img :src="item.src" alt="" loading="lazy">
                        </button>
                    </div>
                    <p class="texte-2 mention"><sup>*</sup> Images non contractuelles</p>
                </div>

                <div class="infos" v-revele="1">
                    <router-link v-if="marque" class="infos__marque" :to="'/nos-marques/' + marque.urlBrand" itemprop="brand" itemscope itemtype="https://schema.org/Brand">
                        <img v-if="marque.src" itemprop="logo" :src="marque.src" :alt="'Logo marque ' + marque.alt">
                        <span v-else class="badge" itemprop="name">Marque {{ produit.brand }}</span>
                    </router-link>
                    <v-rating v-if="produit.rating !== null" itemprop="review" :model-value="produit.rating" active-color="var(--jaune)" color="var(--jaune)"
                              density="compact" half-increments readonly size="24"></v-rating>

                    <h2>Informations générales</h2>
                    <div v-if="produit.description !== null" class="prose" itemprop="description" v-safe-html="produit.description"></div>

                    <template v-if="produit.certification !== null">
                        <h2>Certifications, normes et agréments</h2>
                        <div class="prose" v-safe-html="produit.certification"></div>
                    </template>

                    <div class="actions">
                        <router-link class="bouton" v-aimant :to="devis" itemprop="potentialAction">Demande de devis <span class="fleche" aria-hidden="true">→</span></router-link>
                        <a v-if="produit.pdf !== null" class="bouton bouton--contour" :href="produit.pdf" target="_blank" rel="noopener" itemprop="potentialAction">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path :d="iconeDocument"/></svg> Fiche fournisseur
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section v-if="produit.detail !== null" class="section section--fond">
            <div class="conteneur">
                <SectionSubTitle :Title="$texte('produit.complement')"/>
                <div class="prose" itemprop="disambiguatingDescription" v-revele v-safe-html="produit.detail"></div>
                <div class="actions suite"><router-link class="bouton" :to="devis">Demande de devis <span class="fleche" aria-hidden="true">→</span></router-link></div>
            </div>
        </section>

        <div class="conteneur retour"><router-link class="lien-fleche" :to="parent.to">← {{ parent.label }}</router-link></div>
    </div>
</template>

<script>
import {mdiFileDocument} from '@mdi/js'
import Jumbotron from './subcomponents/Jumbotron'
import SectionSubTitle from './sections/SectionSubTitle'
import store from "../stores/app";

export default {
    name: 'Produit',
    components: {Jumbotron, SectionSubTitle},
    props: {
        urlProduct: String,
        urlBrand: {type: String, default: null}, // présent quand on vient d'une marque
    },
    data: () => ({
        choisie: 0,
        iconeDocument: mdiFileDocument,
        preprod: import.meta.env.MIX_APP_URL,
    }),
    computed: {
        productsList() {
            return store.getters['content/productsList']
        },
        brandsList() {
            return store.getters['content/brandsList']
        },
        produit() {
            return this.productsList.find(product => product.urlProduct === this.urlProduct)
        },
        marque() {
            return this.brandsList.find(brand => brand.name === this.produit?.brand)
        },
        images() {
            const p = this.produit
            return ['', '1', '2', '3', '4'].map(n => ({src: p['src' + n], alt: p['alt' + n]})).filter(item => item.src !== null && item.src !== undefined)
        },
        image() {
            return this.images[this.choisie] ?? this.images[0] ?? {}
        },
        parent() {
            return this.urlBrand
                ? {to: '/nos-marques/' + this.urlBrand, label: 'Retour à la marque ' + this.produit.brand}
                : {to: '/nos-produits', label: 'Retour au catalogue'}
        },
        devis() {
            const p = this.produit
            return {
                name: 'contact',
                state: {
                    serv: 'Commercial',
                    obj: ['Demande de devis pour le produit ' + p.name + ' de la marque ' + p.brand + '.'],
                    msg: 'Bonjour, \n\nje souhaiterais avoir un devis pour le produit ' + p.name + ' de la marque ' + p.brand + '. \n\nEn vous remerciant par avance de votre retour dans les meilleurs délais. \nCordialement',
                },
            }
        },
    },
    methods: {
        metas() {
            const p = this.produit
            if (!p) return
            document.title = (this.preprod !== 'https://www.preprod.groupe-mo.fr' ? 'Groupe MO - ' : 'Preprod Groupe MO - ') + p.name + ' de la marque ' + p.brand
            document.querySelector('meta[name="title"]').setAttribute('content', 'Produit ' + p.name + ' de la marque ' + p.brand)
            document.querySelector('meta[name="description"]').setAttribute('content', 'Produit ' + p.name + ' de la marque ' + p.brand + ' ,description : ' + (p.description || '').replace(/<[^>]*>?/gm, ''))
            document.querySelector('meta[name="keywords"]').setAttribute('content', 'Produit ' + p.name + ', Produit nom ' + p.name + ', marque ' + p.brand + ', Commercialisée à l\'agence CMO, Commercialisée à l\'agence DMO, Commercialisée par le Groupe MO, ' + p.name + ' commercialisée à l\'agence CMO,  Produit ' + p.name + ' commercialisée à l\'agence DMO, Produit ' + p.name + ' commercialisée par le Groupe MO,  Produit nom ' + p.name + ' agence CMO,  Produit nom ' + p.name + ' agence DMO,  Produit ' + p.name + ' commercialisée CMO,  Produit ' + p.name + ' commercialisée DMO,  Produit ' + p.name + ' Groupe MO Saint-Egrève 38120,  Produit ' + p.name + ' agence CMO Saint-Egrève 38120,  Produit ' + p.name + ' agence DMO Chambéry 73000, Produit ' + p.name + ' CMO Saint-Egrève 38120,  Produit ' + p.name + ' DMO Chambéry 73000')
        },
    },
    watch: {
        urlProduct() {
            this.choisie = 0
            this.metas()
        },
    },
    created() {
        this.metas()
    },
}
</script>

<style scoped>
.fiche { display: grid; grid-template-columns: 1fr 1fr; gap: var(--e-8); align-items: start; }
.galerie { position: sticky; top: 100px; display: grid; gap: var(--e-4); }
.galerie__principale { aspect-ratio: 1; display: grid; place-items: center; padding: var(--e-6); border-radius: var(--r-grand); background: var(--fond); }
.galerie__principale img { max-width: 100%; max-height: 100%; object-fit: contain; }
.galerie__vignettes { display: flex; gap: var(--e-3); flex-wrap: wrap; }
.galerie__vignettes button { width: 84px; height: 84px; padding: var(--e-2); border-radius: var(--r-petit); border: 2px solid transparent; background: var(--fond); cursor: pointer; transition: border-color var(--d-rapide), transform var(--d-moyen) var(--courbe-sortie); }
.galerie__vignettes button:hover { transform: translateY(-2px); }
.galerie__vignettes button[aria-selected="true"] { border-color: var(--vert); }
.galerie__vignettes img { width: 100%; height: 100%; object-fit: contain; }
.mention { font-size: var(--t-petit); }
.infos { display: grid; gap: var(--e-5); }
.infos__marque img { height: 64px; width: auto; max-width: 200px; object-fit: contain; }
.v-application .infos h2 { font-size: var(--t-h3); margin-top: var(--e-3); }
.suite { margin-top: var(--e-6); }
.retour { padding-block: var(--e-6); }
.fondu-enter-active, .fondu-leave-active { transition: opacity var(--d-moyen), transform var(--d-moyen) var(--courbe-sortie); }
.fondu-enter-from { opacity: 0; transform: scale(.96); }
.fondu-leave-to { opacity: 0; }
@media (max-width: 959px) { .fiche { grid-template-columns: 1fr; } .galerie { position: static; } }
</style>
