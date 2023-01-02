<template>
    <div class="banner">
        <div class="line">
        <v-sparkline
        :value="value"
        :gradient="gradient"
        :smooth="radius || false"
        :padding="padding"
        :line-width="width"
        :stroke-linecap="lineCap"
        :gradient-direction="gradientDirection2"
        :fill="fill"
        :type="type"
        :auto-line-width="autoLineWidth"
        :height="height"
        auto-draw
        :auto-draw-duration="duration"
        ></v-sparkline></div>
        <h2 class="txt"><i>{{ message }}</i></h2>
        <div class="line">
            <v-sparkline
                :value="value"
                :gradient="gradient"
                :smooth="radius || false"
                :padding="padding"
                :line-width="width"
                :stroke-linecap="lineCap"
                :gradient-direction="gradientDirection1"
                :fill="fill"
                :type="type"
                :auto-line-width="autoLineWidth"
                :height="height"
                auto-draw
                :auto-draw-duration="duration"
            ></v-sparkline></div>
    </div>
</template>

<script>
const gradients = ['#dc9f2a', '#ffd51a', '#079e39']

export default {
    name: "SectionBanner",
    data: () => ({
        height: '5 px',
        width: 0.5,
        radius: 10,
        padding: 0,
        lineCap: 'round',
        gradient: gradients,
        value: [0, 1, 2.5, 1.5, 2.5, 4, 3.5, 4.5, 5, 6, 7.5, 9, 10, 12.5, 14],
        gradientDirection1: 'top',
        gradientDirection2: 'bottom',
        gradients,
        fill: false,
        type: 'trend',
        autoLineWidth: true,
        duration: 6000,
        message:'Le Groupe MO, ses agences CMO et DMO, vous souhaitent tous leurs voeux pour 2023 !'
    }),
}
</script>

<style scoped>
.banner{
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column-reverse;
    flex-wrap: wrap;
}
.line{
    display: contents;
    /*position: relative;*/
    /*z-index: 1;*/
}
.txt{
    line-height: unset !important;
    text-transform: unset !important;
    padding-top: unset !important;
    /*position: absolute;*/
    /*z-index: 10;*/
    color: #079e39;
    /*-webkit-text-stroke: 0.5px #e63b11;*/
}

@media (max-width: 1500px) {
    .txt{
        line-height: inherit;
        /*position: unset;*/
    }
    .banner{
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
