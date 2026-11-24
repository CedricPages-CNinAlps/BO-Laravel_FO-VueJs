<template>
    <div id="catalogue">
        <!--        <SectionSubTitle Title="Les cahiers du chantier durable"/>-->
        <SectionSubTitle Title="Les cahiers du Groupe Démo"/>
        <v-container>
            <div id="calameo-style">
                <!--                <iframe class="calameoCalatolgue" style="margin: 0 auto"-->
                <!--                        src="//v.calameo.com/?bkcode=007270896e9e389ff296d&amp;mode=mini&amp;showsharemenu=false&amp;clickto=embed"-->
                <!--                        frameborder="0" scrolling="no" allowfullscreen="allowfullscreen"></iframe>-->
                <!--                <iframe src="//v.calameo.com/library/?type=subscription&id=7337724&rows=1&sortBy=latestPublished&theme=any&bgColor=eef1f1&thumbSize=large&showTitle=false&showShadow=true&showGloss=true&showInfo=no&linkTo=view&linkTarget=_blank" width="60%" height="240" frameborder="0" allowfullscreen allowtransparency></iframe>-->
<!--                <p>Version iframe Calaméo library (OK)</p>-->
<!--                <p style="font-size: small;color: darkred">Début</p>-->
<!--                <iframe src="//v.calameo.com/library/?type=account&id=7270896&rows=1&sortBy=latestPublished&theme=any&bgColor=eef1f1&thumbSize=large&showTitle=false&showShadow=true&showGloss=true&showInfo=no&linkTo=view&linkTarget=_blank" width="60%" height="240" frameborder="0" allowfullscreen allowtransparency></iframe>-->
<!--                <p style="font-size: small;color: darkred">Fin</p>-->
<!--                <br>-->
<!--                <br>-->
<!--                <p>Version Tarteaucitron.io Calaméo library (Pas d'affichage)</p>-->
<!--                <p style="font-size: small;color: darkred">Début</p>-->
<!--                <div class="calameolibrary-canvas" data-id="7270896" width="60%" height="240"></div>-->
<!--                <p style="font-size: small;color: darkred">Fin</p>-->
<!--                <br>-->
<!--                <br>-->
<!--                <p>Version Tarteaucitron.io Calaméo classique (OK)</p>-->
<!--                <p style="font-size: small;color: darkred">Début</p>-->
                <div style="display: flex;flex-wrap: wrap;justify-content:center">
                    <div class="calameo-canvas" data-id="00727089627ab1fd76f25" width="auto" height="250"></div>
                    <div class="calameo-canvas" data-id="0072708960f21f64da085" width="auto" height="250"></div>
                    <div class="calameo-canvas" data-id="007270896b42fa781ccc8" width="auto" height="250"></div>
                    <div class="calameo-canvas" data-id="007270896e9e389ff296d" width="auto" height="250"></div>
                </div>
<!--                <p style="font-size: small;color: darkred">Fin</p>-->
<!--                <br>-->
<!--                <br>-->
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
#catalogue {
    background-color: rgb(238, 241, 241);
    padding-bottom: 50px;
    margin-bottom: 20px;
}

#calameo-style {
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
}

#calameo-style > div > iframe {
    border-style: unset !important;
    background-color: #eef1f1 !important;
}

/* #cahiers{
    width: 55%;
}
@media (max-width: 1200px) {
    #cahiers{
        width: 100% !important;
    }
} */
</style>
