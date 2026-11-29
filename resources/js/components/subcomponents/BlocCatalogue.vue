<template>
    <!-- Catalogues Calaméo (chargés par tarteaucitron après consentement) -->
    <section id="catalogue" class="section">
        <div class="conteneur">
            <SectionSubTitle :Title="$texte('catalogue.cahiers.titre')" :sur-titre="$texte('catalogue.cahiers.sur')" :chapeau="$texte('catalogue.cahiers.chapeau')"/>
            <div class="cahiers" v-revele:decale>
                <div v-for="id in cahiers" :key="id" class="cahier">
                    <div class="calameo-canvas" :data-id="id" width="auto" height="250"></div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
import SectionSubTitle from "../sections/SectionSubTitle.vue";

export default {
    name: "BlocCatalogue",
    components: {SectionSubTitle},
    data: () => ({
        cahiers: ['00727089627ab1fd76f25', '0072708960f21f64da085', '007270896b42fa781ccc8', '007270896e9e389ff296d'],
    }),
}
</script>

<style scoped>
.cahiers { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 240px), 1fr)); gap: var(--e-5); }
.cahier { min-width: 0; overflow: hidden; display: grid; place-items: center; min-height: 270px; padding: var(--e-3); background: var(--fond); border-radius: var(--r-moyen); border: 1px solid var(--trait); transition: box-shadow var(--d-moyen) var(--courbe-sortie), transform var(--d-moyen) var(--courbe-sortie); }
.cahier :deep(.calameo-canvas), .cahier :deep(iframe) { width: 100%; max-width: 100%; }
.cahier:hover { box-shadow: var(--o-3); transform: translateY(-4px); }
</style>
