<template>
    <div id="catalogue">
<!--        <SectionSubTitle Title="Les cahiers du chantier durable"/>-->
        <SectionSubTitle Title="Les cahiers du Groupe MO"/>
        <v-container>
            <div id="calameo-style">
<!--                <iframe class="calameoCalatolgue" style="margin: 0 auto"-->
<!--                        src="//v.calameo.com/?bkcode=007270896e9e389ff296d&amp;mode=mini&amp;showsharemenu=false&amp;clickto=embed"-->
<!--                        frameborder="0" scrolling="no" allowfullscreen="allowfullscreen"></iframe>-->
                <iframe src="//v.calameo.com/library/?type=subscription&id=7337724&rows=1&sortBy=latestPublished&theme=any&bgColor=eef1f1&thumbSize=large&showTitle=false&showShadow=true&showGloss=true&showInfo=no&linkTo=view&linkTarget=_blank" width="60%" height="240" frameborder="0" allowfullscreen allowtransparency></iframe>
<!--                <iframe id="cahiers" src="//v.calameo.com/library/?type=subscription&id=7337724&rows=1&sortBy=latestPublished&theme=any&bgColor=eef1f1&thumbSize=large&showTitle=false&showShadow=true&showGloss=true&showInfo=no&linkTo=view&linkTarget=_blank" height="240" frameborder="0" allowfullscreen allowtransparency></iframe>-->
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
#catalogue{
    background-color: rgb(238, 241, 241);
    padding-bottom: 50px;
    margin-bottom: 20px;
}
#calameo-style{
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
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
