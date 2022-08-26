<template>
    <v-container
        style="display: flex;
    justify-content: center;">
        <v-icon x-large color="white">mdi-magnify</v-icon>
        <!--        <v-autocomplete style="max-width: 600px"-->
        <!--                        color="white"-->
        <!--                        auto-select-first-->
        <!--                        clearable-->
        <!--                        v-model="value"-->
        <!--                        :items="items"-->
        <!--    ></v-autocomplete>-->
            <v-autocomplete
            v-model="model"
            :items="items"
            :loading="isLoading"
            :search-input.sync="search"
            chips
            clearable
            hide-details
            hide-selected
            item-text="name"
            item-value="symbol"
            label="Recherche"
            solo
        >
            <template v-slot:no-data>
                <v-list-item>
                    <v-list-item-title>
                        Rechercher une marque ou un produit
                    </v-list-item-title>
                </v-list-item>
            </template>
            <template v-slot:selection="{ attr, on, item, selected }">
                <!--                <v-chip-->
                <!--                    v-bind="attr"-->
                <!--                    :input-value="selected"-->
                <!--                    color="blue-grey"-->
                <!--                    class="white&#45;&#45;text"-->
                <!--                    v-on="on"-->
                <!--                >-->
                <!--                    <v-icon left>-->
                <!--                        mdi-bitcoin-->
                <!--                    </v-icon>-->
                <span v-text="item.name"></span>
<!--                <span v-text="item.brand"></span>-->
                <!--                </v-chip>-->
            </template>
            <template v-slot:item="{ item }">
<!--                <v-list-item-avatar-->
<!--                    color="indigo"-->
<!--                    class="text-h5 font-weight-light white&#45;&#45;text"-->
<!--                >                -->
                <!--                    {{ item.name.charAt(0) }}-->
                <v-list-item-avatar>
                    <v-img contain :src="item.src1"></v-img>
                </v-list-item-avatar>
                <v-list-item-content>
<!--                    <a :href="'nos-produits/'+item.urlProduct" @click.native="$scrollToTop" style="text-decoration: none">-->
                    <router-link
                        onclick="clearAll"
                        itemprop="potentialAction"
                        @click.native="$scrollToTop"
                        class="detail"
                        :to="{name: 'produit',params: {urlProduct: item.urlProduct}}">
<!--                        :to="{name: 'produit',params: {id: item.id,urlProduct: item.urlProduct},}">-->
                        <v-list-item-title v-text="item.name"></v-list-item-title>
                        <v-list-item-subtitle v-text="item.brand"></v-list-item-subtitle>
                    </router-link>
<!--                    </a>-->
                </v-list-item-content>
                <v-list-item-avatar>
                    <v-img contain :src="item.src"></v-img>
                </v-list-item-avatar>
            </template>
        </v-autocomplete>
    </v-container>
</template>

<script>
import '@mdi/font/css/materialdesignicons.css'

export default {
    name: "SectionSearch",
    data: () => ({
        // items: ['foo', 'bar', 'fizz', 'buzz'],
        // value: null,
        isLoading: false,
        items: [],
        model: null,
        search: null,
        // route: null,
    }),
    methods: {
        clearAll(){
            this.model.reset()
            this.search.reset()
        }
    },
    created() {
        this.$watch(
            () => this.$route.params,
            (toParams, previousParams) => {
                // react to route changes...
            }
        )
    },
    watch: {
        search(val) {
            // Items have already been loaded
            if (this.items.length > 0) return

            this.isLoading = true

            // Lazily load input items
            fetch('/data/searchList')
                .then(res => res.clone().json())
                .then(res => {
                    this.items = res
                })
                .catch(err => {
                    console.log(err)
                })
                .finally(() => (this.isLoading = false))
        },
    }
}
</script>

<style scoped>

</style>
