<template>
    <v-hover v-slot="{ hover }">
        <v-card class="my-5 brand-bloc" height="180" width="200" elevation="8" itemscope itemtype="https://schema.org/Brand">
            <div v-if="brand.src !== null">
            <v-img itemscope itemtype="https://schema.org/URL" itemprop="logo" contain :src="brand.src" :alt="brand.alt"
                   style="width: 150px !important; max-height: 130px !important;"></v-img>
            </div>
            <h3 v-else v-safe-html="brand.name"></h3>
            <span itemprop="name" v-safe-html="brand.name" hidden></span>
            <span itemprop="url" v-safe-html="base+'/nos-marques/'+brand.urlBrand" hidden></span>
            <v-fade-transition>
<!--                <router-link-->
<!--                    @click.native="$scrollToTop"-->
                <router-link
                    class="detail btn-brand"
                    :to="{
                name: 'marque',
                params: {
                    id: brand.id,
                    urlBrand: brand.urlBrand,
                },
            }">
                    <v-overlay
                        v-if="hover"
                        absolute
                        color="#036358"
                    >
                        <v-btn color="#079e39">Voir plus</v-btn>
<!--                        <v-btn small color="#079e39">Voir plus</v-btn>-->
                    </v-overlay>
                </router-link>
            </v-fade-transition>
        </v-card>
    </v-hover>
</template>

<script>

export default {
    name: 'BlocMarque',
    props: {
        brand: Object,
    },
    data: () => ({
        overlay: false,
        base: import.meta.env.MIX_APP_URL,
    }),
}
</script>

<style lang="scss" scoped>
.brand-bloc {
    display: grid;
    justify-items: center;
    align-content: center;
}
</style>
