<template>
    <section class="section section--fond">
        <div class="conteneur">
            <SectionSubTitle :Title="$texte('accueil.carte.titre')" :sur-titre="$texte('accueil.carte.sur')"
                             :chapeau="$texte('accueil.carte.chapeau')"/>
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
