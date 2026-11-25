<template>
    <!-- Fiche marque : logo, description saisie dans le BO, demande d'information, lien vers la boutique -->
    <div class="brand-pages" v-if="selectBrand[0]" itemscope itemtype="https://schema.org/Brand">
        <Jumbotron :title="'Marque ' + selectBrand[0].name" :logo="selectBrand[0].src" :logo-alt="selectBrand[0].alt"
                   :ariane="selectBrand[0].name" :parent="{to: '/nos-marques', label: 'Nos marques'}">
            <router-link class="bouton" v-aimant :to="demandeInfo">Demande d'information <span class="fleche" aria-hidden="true">→</span></router-link>
            <a v-if="selectBrand[0].linkshop !== null" class="bouton bouton--fantome" :href="selectBrand[0].linkshop" target="_blank" rel="noopener">Voir les produits ↗</a>
        </Jumbotron>

        <section class="section">
            <div class="conteneur fiche">
                <span itemprop="name" v-safe-html="selectBrand[0].name" hidden></span>
                <div v-if="selectBrand[0].description !== null" class="prose" itemprop="description" v-revele v-safe-html="selectBrand[0].description"></div>
                <aside class="fiche__infos" v-revele="1">
                    <div v-if="selectBrand[0].category !== null">
                        <h2>Catégories de produits</h2>
                        <ul class="etiquettes"><li v-for="c in liste(selectBrand[0].category)" :key="c" class="badge">{{ c }}</li></ul>
                    </div>
                    <div v-if="selectBrand[0].trade !== null">
                        <h2>Métiers qui l'utilisent beaucoup</h2>
                        <ul class="etiquettes"><li v-for="t in liste(selectBrand[0].trade)" :key="t" class="badge badge--vert">{{ t }}</li></ul>
                    </div>
                    <router-link class="lien-fleche" to="/nos-marques">← Retour aux marques</router-link>
                </aside>
            </div>
        </section>
    </div>
</template>

<script>
import Jumbotron from './subcomponents/Jumbotron'
import store from "../stores/app";

export default {
    name: 'Marque',
    components: {Jumbotron},
    data() {
        return {
            brandUrl: this.$attrs.urlBrand,
            categorySelectValue: null,
            tradeSelectValue: null,
            brandParamSelectValue: null,
            optionsCategories: [],
            defaultCategories: 'Pas de catégories disponible',
            optionsTrades: [],
            defaultTrades: 'Pas de métiers disponible',
            filterProducts: [],
            preprod: import.meta.env.MIX_APP_URL,
        }
    },
    props: {
        serv: String,
        obj: Array,
        msg: String,
    },
    watch: {
        categorySelectValue: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateTradesOptions()
                this.hydrateProductsFilter()
            }
        },
        tradeSelectValue: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateCategoriesOptions()
                this.hydrateProductsFilter()
            }
        },
        productsList: function (newVal, oldVal) {
            this.generateCategoriesOptions()
            this.generateTradesOptions()
            this.hydrateProductsFilter()
        }
    },
    methods: {
        liste(texte) {
            return texte.split(',').map(t => t.trim()).filter(Boolean)
        },
        generateCategoriesOptions() {
            this.optionsCategories = []
            let categories = []
            this.productsList.filter(product => {
                if (product.category !== null && ([product.trade].toString().includes(this.tradeSelectValue) || this.tradeSelectValue === this.defaultTrades) && product.brand === this.selectBrand[0].name) {
                    return categories.push([product.category].toString().split(','))
                } else if (product.category !== null && this.tradeSelectValue === null && product.brand === this.selectBrand[0].name) {
                    return categories.push([product.category].toString().split(','))
                }
            })
            if (categories.length > 0) {
                this.optionsCategories = categories.flat()
            } else this.optionsCategories = [this.defaultCategories]
        },
        generateTradesOptions() {
            this.optionsTrades = []
            let trades = []
            this.productsList.filter(product => {
                if (product.trade !== null && ([product.category].toString().includes(this.categorySelectValue) || this.categorySelectValue === this.defaultCategories) && product.brand === this.selectBrand[0].name) {
                    return trades.push([product.trade].toString().split(','))
                } else if (product.trade !== null && this.categorySelectValue === null && product.brand === this.selectBrand[0].name) {
                    return trades.push([product.trade].toString().split(','))
                }
            })
            if (trades.length > 0) {
                this.optionsTrades = trades.flat()
            } else this.optionsTrades = [this.defaultTrades]
        },
        hydrateProductsFilter() {
            this.filterProducts = []
            if (this.categorySelectValue === null || this.categorySelectValue === this.defaultCategories) {  // this.categorySelectValue === 'Toutes'
                if (this.tradeSelectValue === null || this.tradeSelectValue === this.defaultTrades) { // this.tradeSelectValue === 'Tous'
                    this.filterProducts = this.productsList
                } else this.filterProducts = this.productsList
                    .filter(product => [product.trade].toString().includes(this.tradeSelectValue))
            } else {
                if (this.tradeSelectValue === null || this.tradeSelectValue === this.defaultTrades) { // this.tradeSelectValue === 'Tous'
                    this.filterProducts = this.productsList
                        .filter(product => [product.category].toString().includes(this.categorySelectValue))
                } else this.filterProducts = this.productsList
                    .filter(product => [product.category].toString().includes(this.categorySelectValue))
                    .filter(product => [product.trade].toString().includes(this.tradeSelectValue))
            }
        },
    },
    created() {
        // document.title = 'Groupe MO - Marque ' + this.selectBrand[0].name;
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Marque ' + this.selectBrand[0].name;
        } else {
            document.title = 'Preprod Groupe MO - Marque ' + this.selectBrand[0].name;
        }
        document.querySelector('meta[name="title"]').setAttribute('content', 'Marque ' + this.selectBrand[0].name)
        document.querySelector('meta[name="description"]').setAttribute('content', 'Présentation de la marque '+ this.selectBrand[0].name+' commercialisée dans les agences CMO DMO du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Marque '+ this.selectBrand[0].name+', '+ this.selectBrand[0].name+', Commercialisée à l\'agence CMO, Commercialisée à l\'agence DMO, Commercialisée par le Groupe MO,  '+ this.selectBrand[0].name+' commercialisée à l\'agence CMO,  '+ this.selectBrand[0].name+' commercialisée à l\'agence DMO, '+ this.selectBrand[0].name+' commercialisée par le Groupe MO, Marque '+ this.selectBrand[0].name+' agence CMO, Marque '+ this.selectBrand[0].name+' agence DMO, Marque '+ this.selectBrand[0].name+' commercialisée CMO, Marque '+ this.selectBrand[0].name+' commercialisée DMO, Marque '+ this.selectBrand[0].name+' Groupe MO Saint-Egrève 38120, Marque '+ this.selectBrand[0].name+' agence CMO Saint-Egrève 38120, Marque '+ this.selectBrand[0].name+' agence DMO Chambéry 73000, Marque '+ this.selectBrand[0].name+' CMO Saint-Egrève 38120, Marque '+ this.selectBrand[0].name+' DMO Chambéry 73000')
        window.scrollTo(0, document.getElementById('#title-brand'))
        this.$goTop()
    },
    beforeUpdate() {
        // document.title = 'Groupe MO - Marque ' + this.selectBrand[0].name;
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Le Groupe MO'
        } else {
            document.title = 'Preprod Groupe MO - Le Groupe MO'
        }
        document.querySelector('meta[name="title"]').setAttribute('content', 'Marque ' + this.selectBrand[0].name)
        document.querySelector('meta[name="description"]').setAttribute('content', 'Présentation de la marque '+ this.selectBrand[0].name+' commercialisée dans les agences CMO DMO du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Marque '+ this.selectBrand[0].name+', '+ this.selectBrand[0].name+', Commercialisée à l\'agence CMO, Commercialisée à l\'agence DMO, Commercialisée par le Groupe MO,  '+ this.selectBrand[0].name+' commercialisée à l\'agence CMO,  '+ this.selectBrand[0].name+' commercialisée à l\'agence DMO, '+ this.selectBrand[0].name+' commercialisée par le Groupe MO, Marque '+ this.selectBrand[0].name+' agence CMO, Marque '+ this.selectBrand[0].name+' agence DMO, Marque '+ this.selectBrand[0].name+' commercialisée CMO, Marque '+ this.selectBrand[0].name+' commercialisée DMO, Marque '+ this.selectBrand[0].name+' Groupe MO Saint-Egrève 38120, Marque '+ this.selectBrand[0].name+' agence CMO Saint-Egrève 38120, Marque '+ this.selectBrand[0].name+' agence DMO Chambéry 73000, Marque '+ this.selectBrand[0].name+' CMO Saint-Egrève 38120, Marque '+ this.selectBrand[0].name+' DMO Chambéry 73000')
        window.scrollTo(0, document.getElementById('#title-brand'))
        this.$goTop()
    },
    computed: {
        productsList() {
            return store.getters['content/productsList']
        },
        brandsList() {
            return store.getters['content/brandsList']
        },
        demandeInfo() {
            const nom = this.selectBrand[0].name
            return {
                name: 'contact',
                state: {
                    serv: 'Commercial',
                    obj: ['Demande d\'information pour la marque ' + nom + '.'],
                    msg: 'Bonjour, \n\nje souhaiterais avoir des informations sur les produits de la marque ' + nom + '. \n\nEn vous remerciant par avance de votre retour dans les meilleurs délais. \nCordialement',
                },
            }
        },
        selectBrand() {
            return this.brandsList.filter(brand => this.brandUrl === brand.urlBrand)
        },
        brandCategories() {
            return this.selectBrand[0].category !== null ? this.selectBrand[0].category.replaceAll(',', ', ') : null
        },
        brandTrades() {
            return this.selectBrand[0].trade !== null ? this.selectBrand[0].trade.replaceAll(',', ', ') : null
        }
        // selectCategory() {
        //     let categoryFiltre = ['Toutes']
        //     this.productsList.filter(product => {
        //         if (product.brand === this.selectBrand[0].name && product.category !== null) {
        //             return categoryFiltre.push([product.category].toString().split(','))
        //         }
        //     })
        //     return categoryFiltre.flat()
        // },
        // selectTrade() {
        //     let tradeFiltre = ['Tous']
        //     this.productsList.filter(product => {
        //         if (product.brand === this.selectBrand[0].name && product.trade !== null) {
        //             tradeFiltre.push([product.trade].toString().split(','))
        //         }
        //     })
        //     return tradeFiltre.flat()
        // },
        // productsFilter() {
        //     if (this.selectedCategory !== 'Toutes') {
        //
        //         if (this.selectedTrade !== 'Tous') {
        //             return this.productsList
        //                 .filter(
        //                     productCategory => [productCategory.category].toString().split(',').includes(this.selectedCategory))
        //                 .filter(
        //                     productTrade => [productTrade.trade].toString().split(',').includes(this.selectedTrade)
        //                 )
        //         }
        //
        //         return this.productsList.filter(
        //             productCategory => [productCategory.category].toString().split(',').includes(this.selectedCategory)
        //         )
        //     } else if (this.selectedTrade !== 'Tous') {
        //         return this.productsList.filter(
        //             productTrade => [productTrade.trade].toString().split(',').includes(this.selectedTrade)
        //         )
        //     } else return this.productsList
        // },
    },
    mounted() {
        if (0 !== this.productsList.length) {
            this.generateCategoriesOptions()
            this.generateTradesOptions()
            this.hydrateProductsFilter()
        }
    },
}
</script>

<style scoped>
.fiche { display: grid; grid-template-columns: 1fr 340px; gap: var(--e-8); align-items: start; }
.fiche__infos { display: grid; gap: var(--e-6); padding: var(--e-6); border-radius: var(--r-moyen); background: var(--fond); position: sticky; top: 100px; }
.v-application .fiche__infos h2 { font-size: 1rem; margin-bottom: var(--e-3); }
.etiquettes { display: flex; flex-wrap: wrap; gap: var(--e-2); margin: 0; padding: 0; list-style: none; }
@media (max-width: 959px) { .fiche { grid-template-columns: 1fr; } .fiche__infos { position: static; } }
</style>
