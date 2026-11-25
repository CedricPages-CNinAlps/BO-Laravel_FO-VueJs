<template>
    <!-- Blocs de texte saisis dans le BO pour la page idPage, à la position donnée -->
    <section v-if="blocs.length" class="section section--serree">
        <div class="conteneur">
            <BlocContent v-for="content in blocs" :key="content.id" :content="content.content" :title="content.titre_h2"/>
        </div>
    </section>
</template>

<script>
import BlocContent from './../subcomponents/BlocContent'
import store from "../../stores/app";

export default {
    name: "SectionContent",
    components: {BlocContent},
    props: {
        idPage: {type: Number, default: null},
        position: {type: String, default: null},
    },
    computed: {
        contentsList() {
            return store.getters['content/contentsList']
        },
        blocs() {
            return this.contentsList.filter(content =>
                content.visibility === 'on' && content.header_onglets_id === this.idPage && content.position === this.position)
        },
    }
}
</script>
