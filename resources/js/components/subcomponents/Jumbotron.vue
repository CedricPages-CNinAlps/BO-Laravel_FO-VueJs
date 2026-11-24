<template>
    <div class="jumbotron-style">
        <v-row dense elevation="8">
            <v-col>
                <v-img :src="img" :alt="alt" class="img text-white align-end"
                       gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.5)" cover>
                    <v-container class="contentJumbotron">
                        <h1 v-safe-html="title"></h1>
                        <!--                                                <p class="content scroller" id="style" v-safe-html="content"></p>-->
                        <!--                                                <p class="content" v-safe-html="content"></p>-->
                    </v-container>
                </v-img>
<!--                        <video v-if="preprod === 'https://www.preprod.groupe-demo.example'" autoplay="true" loop="true"-->
<!--                               height="280px" width="1920px" muted="" style="z-index: -1;">-->
<!--                            <source src="https://www.pfeifergroup.com/uploads/tx_bh/pfeifer_imst_drohnenflug_2022.mp4"-->
<!--                                    type="video/mp4">-->
<!--                            Your browser does not support the video tag.-->
<!--                        </video>-->
<!--                        <v-container v-if="preprod === 'https://www.preprod.groupe-demo.example'" class="contentJumbotronBis" style="z-index: 1; position: relative; top: -250px">-->
<!--                            <h1 v-safe-html="title"></h1>-->
<!--                        </v-container>-->
            </v-col>
        </v-row>
    </div>
</template>



<script>
export default {
    name: 'Jumbotron',
    data: () => ({
        preprod: import.meta.env.MIX_APP_URL
    }),
    props: {
        img: String,
        alt: String,
        title: String,
        content: String,
    },
}
</script>

<style lang="scss" scoped>
.jumbotron-style {
    background-size: cover;
    background-position: top;
    padding-bottom: 40px;
    //height: 980px;
    height: 280px;

    .img {
        //max-height: 450px;
        max-height: 280px;
    }

    .contentJumbotron {
        /*background-color: rgba(255, 255, 255, 0.6);
        border-radius: 10px;*/
        /* display: flex;
        justify-content: flex-end;
        margin-right: 60px;
        padding: 10px;*/
        //margin-bottom: 25px;
        color: white;
    }

    .content {
        padding-right: 10px;
        padding-top: 20px;
    }
}

@media (max-width: 1699px) {
    .jumbotron-style {
        height: 280px !important;
        background-size: 100%;
    }

    .img {
        height: 280px !important;
    }
}

@media (max-width: 960px) {
    .jumbotron-style {
        height: 180px !important;
        background-size: 100%;
    }

    .img {
        height: 180px !important;
    }
}

/*@media (max-width: 530px) {
    .jumbotron-style {
        height: 0 !important;
        padding-bottom: 0 !important

    }
}*/
/*
    .scroller {
        height: 100px;
        overflow-y: auto;
        scroll-behavior: auto;
    }

    #style::-webkit-scrollbar-track {
        -webkit-box-shadow: inset 0 0 3px rgba(0, 0, 0, 0.3);
        border-radius: 10px;
        background-color: #f5f5f5;
    }

    #style::-webkit-scrollbar {
        width: 3px;
        background-color: #f5f5f5;
    }

    #style::-webkit-scrollbar-thumb {
        border-radius: 10px;
        background-color: white;
    }
 */

</style>
