<template>
    <div class="jumbotron-product" itemscope itemtype="https://schema.org/Product">
        <v-row dense>
            <v-col>
<!--                <v-img src="https://picsum.photos/id/284/2048/1365.jpg" alt="Tools on a workshop wall from Ariana Prestes" class="img white&#45;&#45;text align-end"-->
<!--                       gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.5)">-->
                        <h1 style="text-align: center !important; justify-content: center !important;">
                            <span itemprop="name" v-html="productName"></span>
                        </h1>
<!--                </v-img>-->
            </v-col>
        </v-row>
    </div>
</template>

<script>
export default {
    name: 'JumbotronProduct',
    props: {
        productName: String,
    },
}
</script>

<style lang="scss" scoped>
.jumbotron-product {
    background-size: cover;
    background-position: top;

    .img {
        max-height: 250px;
    }

    @media (max-width: 768px) {
        .img {
            height: 200px;
        }
    }

}
</style>
