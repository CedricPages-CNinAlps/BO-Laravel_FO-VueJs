<template>
    <div id="home">
        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content"
        />

        <v-container>
            <Slider class="slider" :products="sliderProductsLimit"/>

            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />
        </v-container>

        <LightJumbotron sub-title="Nos derniers actualité"/>

        <v-container class="section-articles">
            <BlocArticleSynthese
                v-for="article in sliderArticlesLimit"
                :key="article.id"
                :title="article.name"
                :abstract="article.abstract"
                :content="article.content"
                :img="article.img"
                :alt="article.alt"
                :id="article.id"
                :url-s-e-o="article.urlSEO"
            />
        </v-container>

        <v-container>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'center'"
                :content="content.content"
                :title="content.titre_h2"
            />

            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'bottom'"
                :content="content.content"
                :title="content.titre_h2"
            />
        </v-container>
    </div>
</template>

<script>
import Jumbotron from './subcomponents/Jumbotron'
import LightJumbotron from './subcomponents/LightJumbotron'
import {mapState} from 'vuex'
import BlocContent from './subcomponents/BlocContent'
import Slider from './subcomponents/Slider'
import BlocArticleSynthese from './subcomponents/BlocArticleSynthese'

export default {
    name: 'Home',
    components: {Slider, BlocContent, Jumbotron, LightJumbotron, BlocArticleSynthese},
    data: () => ({
        idPage: 1,
        limitSlider: 6,
        limitArticle: 3,
    }),
    // created: async function () {
    //     await axios.get(this.api_uri + 'trans').then(response => this.store.dispatch('general/updateI18n', i18n))

    //     this.$store.dispatch('loadJumbotronsList');
    //     this.$store.dispatch('loadContentsList');
    //     this.$store.dispatch('loadArticlesList');
    //     this.$store.dispatch('loadProductsList');
    // },
    computed: {
        ...mapState(['jumbotronsList', 'contentsList', 'articlesList', 'productsList']),
        sliderProductsLimit() {
            return this.limitSlider ? this.productsList.slice(0, this.limitSlider) : this.productsList
        },
        sliderArticlesLimit() {
            return this.limitArticle ? this.articlesList.slice(0, this.limitArticle) : this.articlesList
        },
    },
    created() {
        document.title = 'Groupe MO - Accueil'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Accueil Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Bienvenue sur le site du Groupe MO, retouvez notre histoire, nos meilleurs produits et offres, notre actualité, nous agences sur la région Auvergne-Rhône-Aples et comment nous contacter pour prendre un café avec nous.')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Accueil, Groupe MO')
    }
}
</script>

<style lang="scss" scoped>
.section-articles {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-between;
}

.slider {
    padding-bottom: 40px;
}
</style>
