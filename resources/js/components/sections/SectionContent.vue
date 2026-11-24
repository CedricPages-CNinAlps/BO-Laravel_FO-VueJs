<template>
    <v-container class="section-content">
        <BlocContent
            v-for="content in activateContentsList.filter(content => content.header_onglets_id === idPage && content.position === position)"
            :key="content.titre_h2"
            :content="content.content"
            :title="content.titre_h2"
        />
    </v-container>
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
        activateContentsList() {
            return this.contentsList.filter(contents => {
                if (contents.visibility === 'on') {
                    return contents
                }
            })
        }
    }
}
</script>

<style scoped>
.section-content{
    margin-bottom: 10px !important
}
</style>
