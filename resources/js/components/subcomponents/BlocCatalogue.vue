<template>
    <div id="catalogue">
        <SectionSubTitle Title="Les cahiers du chantier durable"/>
        <v-container>
            <div style="text-align: center;">
                <iframe class="calameoCalatolgue" style="margin: 0 auto"
                        src="//v.calameo.com/?bkcode=007270896e9e389ff296d&amp;mode=mini&amp;showsharemenu=false&amp;clickto=embed"
                        frameborder="0" scrolling="no" allowfullscreen="allowfullscreen"></iframe>
                <i style="font-size: small !important;">Cliquer pour en lire plus</i>
            </div>
        </v-container>
    </div>
</template>

<script>
import SectionSubTitle from "../sections/SectionSubTitle.vue";

export default {
    name: "BlocCatalogue",
    components: {SectionSubTitle}
}
</script>

<style scoped>

</style>
