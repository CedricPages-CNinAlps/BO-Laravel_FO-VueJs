<template>
    <v-card class="brand-bloc" height="180" width="200">
        <router-link
            @click.native="$scrollToTop"
            class="detail"
            :to="{
                name: 'marque',
                params: {
                    id: brand.id,
                    urlBrand: brand.urlBrand,
                    brand: brand,
                },
            }"
        >
            <v-img center contain :src="brand.src" :alt="brand.alt" style="width: 150px !important;"></v-img>
        </router-link>

<!--        <v-card-actions class="button-brand">-->
<!--            <router-link-->
<!--                @click.native="$scrollToTop"-->
<!--                class="detail"-->
<!--                :to="{-->
<!--                    name: 'marque',-->
<!--                    params: {-->
<!--                        id: brand.id,-->
<!--                        urlBrand: brand.urlBrand,-->
<!--                        brand: brand,-->
<!--                    },-->
<!--                }"-->
<!--            >-->
<!--                <v-btn class="btn-brand" color="#079e39" text> Plus d'information</v-btn>-->
<!--            </router-link>-->
<!--        </v-card-actions>-->
    </v-card>
</template>

<script>
export default {
    name: 'BlocMarque',
    props: {
        brand: Object,
    },
}
</script>

<style lang="scss" scoped>
.brand-bloc {
    margin-top: 20px;
    margin-bottom: 20px;
    display: grid;
    align-items: center;
    justify-items: center;
    align-content: center;
    justify-content: center;
    padding-top: 20px;

    .title-brand {
        height: 150px;
        justify-content: center;
        text-align: center;
    }

    .rating {
        justify-content: center;
    }

    .brand {
        justify-content: center;
        text-align: center;
    }

    .description {
        justify-content: center;
        text-align: justify;
        height: 155px;
        padding-right: 10px;
    }

    .button-brand {
        display: flex;
        justify-content: center;
        padding-bottom: 20px;
    }

    .btn-brand:hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11a84b;
        background-color: #00a12c2a;
    }

    .detail {
        text-decoration: none;
        color: #1a1e21;
        height: -webkit-fill-available;
    }

    @media only screen and (min-width: 800px) {
        .brand-bloc {
            max-width: 350px !important;
        }
    }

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
        background-color: #079e39;
    }
}
</style>
