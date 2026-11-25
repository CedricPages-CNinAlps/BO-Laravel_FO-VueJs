<template>
    <section class="section section--fond">
        <div class="conteneur">
            <SectionSubTitle Title="Un ancrage local pour un service durable" sur-titre="Sur le terrain"
                             chapeau="Nos magasins et les chantiers soutenus par nos équipes."/>
            <div v-revele>
                <BlocMap :agencies="agencesList" :chantiers="chantiersList"/>
            </div>
        </div>
    </section>
</template>

<script>
import store from "../../stores/app"
import BlocMap from "../subcomponents/BlocMap";
import SectionSubTitle from "./SectionSubTitle";

export default {
    name: "SectionMapAgency",
    components: {BlocMap, SectionSubTitle},
    computed: {
        agencesList() {
            return store.getters['content/agencesList']
        },
        chantiersList() {
            return store.getters['content/chantiersList']
        },
    },
}
</script>
