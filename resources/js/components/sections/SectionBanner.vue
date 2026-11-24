<template>
    <div class="banner">
        <!--        <div class="line">-->
        <!--        <v-sparkline-->
        <!--        :value="value"-->
        <!--        :gradient="gradient"-->
        <!--        :smooth="radius || false"-->
        <!--        :padding="padding"-->
        <!--        :line-width="width"-->
        <!--        :stroke-linecap="lineCap"-->
        <!--        :gradient-direction="gradientDirection2"-->
        <!--        :fill="fill"-->
        <!--        :type="type"-->
        <!--        :auto-line-width="autoLineWidth"-->
        <!--        :height="height"-->
        <!--        auto-draw-->
        <!--        :auto-draw-duration="duration"-->
        <!--        ></v-sparkline></div>-->
        <!--        <h4 class="txt2"><i>Une nouvelle année pour continuer à bâtir ensemble notre patrimoine de demain !</i></h4>-->
        <!--        <h2 class="txt"><i>Toute l’équipe du Groupe Démo, vous souhaite ses meilleurs vœux pour l’année 2023 !-->
        <!--        </i></h2>-->
        <!--&lt;!&ndash;        <h2 class="txt"><i>{{ message }}</i></h2>&ndash;&gt;-->
        <!--        <div class="line">-->
        <!--            <v-sparkline-->
        <!--                :value="value"-->
        <!--                :gradient="gradient"-->
        <!--                :smooth="radius || false"-->
        <!--                :padding="padding"-->
        <!--                :line-width="width"-->
        <!--                :stroke-linecap="lineCap"-->
        <!--                :gradient-direction="gradientDirection1"-->
        <!--                :fill="fill"-->
        <!--                :type="type"-->
        <!--                :auto-line-width="autoLineWidth"-->
        <!--                :height="height"-->
        <!--                auto-draw-->
        <!--                :auto-draw-duration="duration"-->
        <!--            ></v-sparkline></div>-->

        <h2 v-if="preprod === 'https://www.preprod.groupe-demo.example'" class="pb-2">Catalogue du moment</h2>
        <v-container>
            <iframe v-if="preprod === 'https://www.preprod.groupe-demo.example'"
                    src="//v.calameo.com/library/?type=account&id=7270896&rows=1&sortBy=latestPublished&theme=any&bgColor=EEF1F1&thumbSize=large&showTitle=true&showShadow=true&showGloss=true&showInfo=no&linkTo=view&linkTarget=_blank"
                    width="100%" height="240" frameborder="0" allowfullscreen allowtransparency></iframe>
        </v-container>
    </div>
</template>

<script>
const gradients = ['#dc9f2a', '#ffd51a', '#079e39']

export default {
    name: "SectionBanner",
    data: () => ({
        preprod: import.meta.env.MIX_APP_URL,
        height: '1 px',
        width: 0.5,
        radius: 10,
        padding: 0,
        lineCap: 'round',
        gradient: gradients,
        value: [0, 0.1],
        // value: [0, 1, 2.5, 1.5, 2.5, 4, 3.5, 4.5, 5, 6, 7.5, 9, 10, 12.5, 14],
        gradientDirection1: 'top',
        gradientDirection2: 'bottom',
        gradients,
        fill: false,
        type: 'trend',
        autoLineWidth: true,
        duration: 6000,
        // message:'Le Groupe Démo, ses agences AMN et AMS, vous souhaitent tous leurs voeux pour 2023 !'
    }),
}
</script>

<style scoped>

.banner {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    flex-wrap: wrap;
}

.line {
    display: contents;
    /*position: relative;*/
    /*z-index: 1;*/
}

.txt {
    line-height: unset !important;
    text-transform: unset !important;
    padding-top: unset !important;
    font-size: 2rem !important;
    /*position: absolute;*/
    /*z-index: 10;*/
    color: #9e9e9e;
    /*-webkit-text-stroke: 0.5px black;*/
}

.txt2 {
    color: #9e9e9e;
}

@media (max-width: 1500px) {
    .txt {
        line-height: inherit;
        /*position: unset;*/
    }

    .banner {
        flex-direction: column-reverse;
        flex-wrap: wrap;
    }
}

/*@media (max-width: 500px) {*/
/*    .line{*/
/*        display: unset;*/
/*    }*/
/*}*/
</style>
