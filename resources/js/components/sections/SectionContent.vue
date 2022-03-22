<template>
    <div class="section-content">
        <v-container>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === position"
                :content="content.content"
                :title="content.titre_h2"
            />
        </v-container>
    </div>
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
    }
}
</script>

<style scoped>

</style>
