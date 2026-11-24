<template>
    <v-autocomplete
        id="searchModule"
        @keyup="onEnter"
        v-click-outside="onSelect"
        v-model="selectValueSearch"
        :items="searchOptions"
        v-model:search="searchInput"
        item-title="searchInformation"
        placeholder="Recherche"
        prepend-icon="mdi-magnify"
        @focusout="clearData"
        color="#079e39"
        clearable density="compact"
        rounded eager
    >
        <template v-slot:selection="data">
            <v-alert
                variant="outlined"
                density="compact"
                color="#079e39"
            >
                Redirection vers la page {{ data.item.raw.name }}&nbsp;&nbsp;
                <v-progress-circular
                    indeterminate
                    :size="20"
                    :width="3"
                    color="#079e39"
                >
                </v-progress-circular>
            </v-alert>
        </template>
        <template v-slot:no-data>
            <v-list-item>
                <v-list-item-title v-if="searchInput === null || searchInput === ''">
<!--                    Rechercher une marque ou un produit-->
                    Rechercher une marque
                </v-list-item-title>
                <v-list-item-title v-else>
<!--                    Pas de marques ou de produits correspondant à votre recherche-->
                    Pas de marques correspondant à votre recherche
                </v-list-item-title>
            </v-list-item>
        </template>
        <template v-slot:item="{ item, props }">
            <a
                class="detail difMozClass"
                style="display: block"
                :href="path+'/nos-marques/'+item.raw.urlBrand" target="_blank">
<!--                    :href="item.raw.urlProduct ? path+'/nos-produits/'+item.raw.urlProduct : path+'/nos-marques/'+item.raw.urlBrand" target="_blank">-->
                <v-list-item v-bind="props" :title="null">
                    <template #prepend>
                        <v-avatar rounded="0" size="60">
                            <v-img :src="item.raw.src ? item.raw.src : '/images/import/other/20220105161852.png'"
                                   :alt="item.raw.alt ? item.raw.alt : 'Pas de logo'"></v-img>
                        </v-avatar>
                    </template>
                    <v-list-item-title v-safe-html="item.raw.name"></v-list-item-title>
                    <v-list-item-subtitle v-safe-html="item.raw.brand"></v-list-item-subtitle>
                    <v-list-item-subtitle style="font-size: x-small; font-style: italic"
                                          v-safe-html="'Marque'"></v-list-item-subtitle>
<!--                                          v-safe-html="item.raw.urlProduct ? 'Produit' :  'Marque'"></v-list-item-subtitle>-->
                    <template #append>
                        <template v-for="(brand,index) in brandsReco" :key="index">
                            <v-avatar v-if="brand.name === item.raw.brand" id="avatarBrands" rounded="0" size="60">
                                <v-img :src="brand.src ? brand.src : '/images/import/other/20220105161852.png'"
                                       :alt="brand.alt ? brand.alt : 'Pas de logo'"></v-img>
                            </v-avatar>
                        </template>
                    </template>
                </v-list-item>
            </a>
        </template>
    </v-autocomplete>
    <!--    </v-container>-->
</template>

<script>
import store from "../../stores/app";
import '@mdi/font/css/materialdesignicons.css'

export default {
    name: "SearchModule",
    data: () => ({
        path: import.meta.env.MIX_APP_URL,
        selectValueSearch: null,
        searchOptions: [],
        filterSearch: [],
        searchInput: null,
        brandsReco: [],
    }),
    watch: {
        searchInput: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.optionsGenerateSearch()
            }
        },
    },
    methods: {
        clearData() {
            if (this.searchInput !== null && this.$data.selectValueSearch === null) {
                this.brandsReco = null
                this.searchInput = null
            }
        },
        onSelect() {
            this.$data.searchOptions.filter(info => {
                if (info.searchInformation.includes(this.$data.selectValueSearch)) {
                    document.getElementById('searchModule').style.display = 'none'
                    window.location.href = this.path;
                }
            })
        },
        onEnter(event) {
            let href = ''
            this.$data.searchOptions.filter(info => {
                if (event.code === "Enter" && info.searchInformation.includes(this.$data.selectValueSearch)) {
                    // href = info.urlProduct ? (this.path + '/nos-produits/' + info.urlProduct) : (this.path + '/nos-marques/' + info.urlBrand)
                    href = this.path + '/nos-marques/' + info.urlBrand
                    document.getElementById('searchModule').style.display = 'none'
                    // window.location.href = href


                    // Créez un nouvel élément d'ancre (lien) et définissez l'attribut target="_blank"
                    const newAnchor = document.createElement('a');
                    newAnchor.href = href;
                    newAnchor.target = '_blank';

                    // Ajoutez le lien à la page et cliquez dessus pour ouvrir dans un nouvel onglet
                    document.body.appendChild(newAnchor);
                    newAnchor.click();

                    // Supprimez le lien après l'avoir utilisé (facultatif)
                    document.body.removeChild(newAnchor);
                    window.location.href = this.path;
                }
            })
        },
        optionsGenerateSearch() {
            this.searchOptions = []
            let search = []
            let brands = []
            let research = this.accentFold(this.searchInput)
            this.searchInput = research
            if (this.searchInput === null || this.searchInput === '') {
                return this.searchOptions = search
            } else {
                this.valuesConcatSearch.filter(elements => {
                    if (
                        // elements.products.searchInformation.includes(research)
                        // ||
                        elements.brands.searchInformation.includes(research)
                    ) {
                        // search.push(elements.products)
                        brands.push(elements.brands)
                    }
                })
                this.brandsReco = [...new Map(brands.map(item => [item['name'], item])).values()];
                search.push(this.brandsReco)
                return this.searchOptions = search.flat()
            }
        },
        accentFold(inStr) {
            return inStr.replace(
                /([àáâãäå])|([çčć])|([èéêë])|([ìíîï])|([ñ])|([òóôõöø])|([ß])|([ùúûü])|([ÿ])|([æ])|([œ])|([®])/g,
                function (str, a, c, e, i, n, o, s, u, y, ae, oe, r) {
                    if (a) return 'a';
                    if (c) return 'c';
                    if (e) return 'e';
                    if (i) return 'i';
                    if (n) return 'n';
                    if (o) return 'o';
                    if (s) return 's';
                    if (u) return 'u';
                    if (y) return 'y';
                    if (ae) return 'ae';
                    if (oe) return 'oe';
                    if (r) return '';
                }
            )
                .replace(/<[^>]*>?/gm, '')
                .replace(/\-\-+/g, '-')
                .replace(/\n+/g, '')
                .replace(/(^-+|-+$)/g, '')
                .toLowerCase()
        }
    },
    computed: {

        listSearch() {
            return store.getters['general/searchList']
        },
        valuesConcatSearch() {
            let valuesSearched = []
            this.listSearch.products.filter(valuesProducts => {
                this.listSearch.brands.filter(valuesBrands => {
                    if (valuesBrands.name !== null && valuesProducts.brand === valuesBrands.name && this.listSearch !== null) {
                        let objSearchBrands = JSON.stringify({
                            // searchInformation: this.accentFold(([valuesBrands.name].toString()).concat(' ', valuesBrands.description,' ', valuesProducts.name, ' ' ,valuesProducts.description)) //Recherche large
                            searchInformation: this.accentFold(([valuesBrands.name].toString()).concat(' ', valuesProducts.name, ' ', valuesProducts.description)) //Recherche strict
                        })
                        // let objSearchProducts = JSON.stringify({
                        //     // searchInformation: this.accentFold(([valuesProducts.name].toString()).concat(' ', valuesProducts.description, ' ', valuesProducts.brand,' ', valuesBrands.description)) //Recherche large
                        //     searchInformation: this.accentFold(([valuesProducts.name].toString()).concat(' ', valuesProducts.description, ' ', valuesProducts.brand)) //Recherche strict
                        // })
                        const SearchBrands = JSON.parse(objSearchBrands)
                        // const SearchProducts = JSON.parse(objSearchProducts)
                        let objSearch = JSON.stringify({
                            // products: {...SearchProducts, ...valuesProducts},
                            brands: {...SearchBrands, ...valuesBrands},
                        })
                        return valuesSearched.push(JSON.parse(objSearch))
                    }
                    return valuesSearched
                })
                return valuesSearched
            })
            return valuesSearched
        },
    },
}
</script>

<style scoped>
a.difMozClass {
    width: -moz-available; /* Firefox/Gecko */
    width: -webkit-fill-available; /* Chrome */
}
</style>
