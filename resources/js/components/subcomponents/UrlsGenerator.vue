<template>
    <v-container>
        <p v-for="listUrlsBrands in brandsList" :key="listUrlsBrands.id" v-html="'<url><loc>'+api_uri+'nos-marques/'+listUrlsBrands.urlBrand+'</loc><lastmod>2022-06-16</lastmod></url>'"></p>
        <br>
        <p v-for="listUrlsProducts in productsList" :key="listUrlsProducts.id" v-html="'<url><loc>'+api_uri+'nos-produits/'+listUrlsProducts.urlProduct+'</loc><lastmod>2022-06-16</lastmod></url>'"></p>
        <br>
        <p v-for="listUrlsPosts in articlesList" :key="listUrlsPosts.id" v-html="'<url><loc>'+api_uri+'actualites/'+listUrlsPosts.urlSEO+'</loc><lastmod>2022-06-16</lastmod></url>'"></p>
    </v-container>
</template>

<script>
import store from "../../stores/app";

export default {
    name: "UrlsGenerator",
    data: () => ({
        api_uri: process.env.MIX_APP_URL + '/',
    }),
    computed: {
        brandsList() {
            return store.getters['content/brandsList']
        },
        productsList() {
            return store.getters['content/productsList']
        },
        articlesList() {
            return store.getters['content/articlesList']
        },
    },
}
</script>

<style scoped>

</style>
