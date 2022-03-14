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
                <v-img contain :src="brand.src" :alt="brand.alt" style="width: 150px !important; max-height: 150px" ></v-img>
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

    @media only screen and (min-width: 800px) {
        .brand-bloc {
            max-width: 350px !important;
        }
    }
}
</style>
