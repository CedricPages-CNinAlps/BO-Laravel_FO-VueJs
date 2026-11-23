<template>
    <div class="jumbotron-brand">
        <!--        <v-row dense>-->
        <v-row>
            <v-col>
                <!--                <v-img src="https://picsum.photos/id/284/2048/1365.jpg"-->
                <!--                       alt="Tools on a workshop wall from Ariana Prestes" class="img align-center"-->
                <!--                       gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.5)">-->
                <!--                <v-divider></v-divider>-->
                <v-container class="contentJumbotron">
                        <v-img v-if="brandSrc !== null" contain :src="brandSrc" :alt="brandAlt"
                               style="max-width: 400px; max-height: 250px !important;">
                        </v-img>
                    <h1 v-else v-safe-html="'Marque '+brandName" style="padding-bottom: 0px !important;"></h1>
                </v-container>
                <!--                <v-divider></v-divider>-->
                <!--                </v-img>-->
            </v-col>
        </v-row>
    </div>
</template>

<script>
export default {
    name: 'JumbotronBrand',
    props: {
        brandSrc: String,
        brandAlt: String,
        brandName: String,
    },
}
</script>

<style lang="scss" scoped>
.jumbotron-brand {
    background-size: cover;
    background-position: top;

    .title {
        padding-bottom: 20px;
        font-size: 4rem;
        line-height: 5rem;
    }

    .img {
        max-height: 250px;
    }

    .contentJumbotron {
        /*background-color: rgba(255, 255, 255, 0.6);
        border-radius: 10px;
        padding: 10px;
        margin-bottom: 25px;*/
        margin-top: 20px;
        display: grid;
        justify-content: center;
        align-content: center;
    }

    @media (max-width: 768px) {
        h1 {
            font-size: 2rem !important;
            line-height: 2.5rem !important;
        }

        .img {
            height: 200px;
        }
    }

}
</style>
