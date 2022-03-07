<template>
    <div>
        <router-link
            @click.native="$scrollToTop"
            class="detail btn-brand"
            :to="{
                name: 'marque',
                params: {
                    id: brand.id,
                    urlBrand: brand.urlBrand,
                },
            }"
             >
            <v-card class="brand-bloc" height="180" width="200" elevation="8">
                <v-img contain :src="brand.src" :alt="brand.alt" style="width: 150px !important;"></v-img>
            </v-card>
        </router-link>
    </div>
</template>

<script>

export default {
    name: 'BlocMarque',
    props: {
        brand: Object,
    },
    data: () => ({
        name: ''
    }),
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

    .brand-bloc:hover {
        background-color: #079e39;
    }

    .title-brand {
        height: 150px;
        text-align: center;
        display: flex;
        justify-content: center;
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
