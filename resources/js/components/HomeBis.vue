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
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />

            <SectionSubTitle Title="3 agences à votre service"></SectionSubTitle>

            <div class="section-agency">
                <BlocAgence
                    v-for="agence in agencesList"
                    :key="agence.id"
                    :agencyName="agence.name"
                    :agencyLocalisation="agence.localisation"
                    :agencyImg="agence.logo"
                    :agencyAlt="agence.alt"
                />
            </div>

            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'center'"
                :content="content.content"
                :title="content.titre_h2"
            />

            <LightJumbotronGreen sub-title="Les produits du moment"/>

            <Slider class="slider" :products="sliderProductsLimit"/>

            <LightJumbotronBlue sub-title="Le groupe MO"/>

            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'bottom'"
                :content="content.content"
                :title="content.titre_h2"
            />

            <LightJumbotron sub-title="Nos derniers actualité"/>

            <div class="section-articles">
                <BlocArticleSynthese
                    v-for="article in sliderArticlesLimit"
                    :key="article.id"
                    :article="article"
                />
            </div>

        </v-container>
    </div>
</template>

<script>
import Jumbotron from './subcomponents/Jumbotron'
import LightJumbotron from './subcomponents/LightJumbotron'
import BlocContent from './subcomponents/BlocContent'
import Slider from './subcomponents/Slider'
import BlocArticleSynthese from './subcomponents/BlocArticleSynthese'
import BlocAgence from './subcomponents/BlocAgence'
import store from "../stores/app";
import SectionSubTitle from "./sections/SectionSubTitle";
import LightJumbotronGreen from './subcomponents/LightJumbotronGreen'
import LightJumbotronBlue from './subcomponents/LightJumbotronBlue'

export default {
    name: 'Home',
    components: {SectionSubTitle, Slider, BlocContent, Jumbotron, LightJumbotron, LightJumbotronGreen, LightJumbotronBlue, BlocArticleSynthese, BlocAgence},
    data: () => ({
        idPage: 1,
        limitSlider: 6,
        limitArticle: 3,
    }),
    computed: {
        jumbotronsList() {
            return store.getters['general/jumbotronsList']
        },
        productsList() {
            return store.getters['content/productsList']
        },
        brandsList() {
            return store.getters['content/brandsList']
        },
        contentsList() {
            return store.getters['content/contentsList']
        },
        articlesList() {
            return store.getters['content/articlesList']
        },
        sliderProductsLimit() {
            return this.limitSlider ? this.productsList.slice(0, this.limitSlider) : this.productsList
        },
        sliderArticlesLimit() {
            return this.limitArticle ? this.articlesList.slice(0, this.limitArticle) : this.articlesList
        },
        agencesList() {
            return store.getters['content/agencesList']
        }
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

.section-agency {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-around;
}

.slider {
    padding-bottom: 40px;
}
</style>
