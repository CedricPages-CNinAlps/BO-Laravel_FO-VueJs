<template>
    <div class="jumbotron-brand" itemscope itemtype="https://schema.org/product">
        <v-row dense>
            <v-col>
                <v-img src="https://picsum.photos/id/284/2048/1365.jpg" alt="Tools on a workshop wall from Ariana Prestes" class="img white--text align-end"
                       gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.5)">
                    <v-container class="contentJumbotron">
                        <h1 class="text-h1 text-center title">
                            <span itemprop="brand">{{ brandName }}</span>
                        </h1>
                    </v-container>
                </v-img>
            </v-col>
        </v-row>
    </div>
</template>

<script>
export default {
    name: 'JumbotronBrand',
    props: {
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
        background-color: rgba(255, 255, 255, 0.6);
        border-radius: 10px;
        padding: 10px;
        margin-bottom: 25px;
        color: black;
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
