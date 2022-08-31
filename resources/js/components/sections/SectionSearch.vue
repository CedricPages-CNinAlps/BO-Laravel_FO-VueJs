<template>
    <v-container
        style="display: flex;
    justify-content: center;">
        <v-icon x-large color="white">mdi-magnify</v-icon>
        <!--VERSION SITE-->
        <!--            <v-autocomplete-->
        <!--            v-model="model"-->
        <!--            :items="items"-->
        <!--            :loading="isLoading"-->
        <!--            :search-input.sync="search"-->
        <!--            chips-->
        <!--            clearable-->
        <!--            hide-details-->
        <!--            hide-selected-->
        <!--            item-text="name"-->
        <!--            item-value="symbol"-->
        <!--            label="Recherche"-->
        <!--            solo-->
        <!--        >-->
        <!--            <template v-slot:no-data>-->
        <!--                <v-list-item>-->
        <!--                    <v-list-item-title>-->
        <!--                        Rechercher une marque ou un produit-->
        <!--                    </v-list-item-title>-->
        <!--                </v-list-item>-->
        <!--            </template>-->
        <!--            <template v-slot:selection="{ attr, on, item, selected }">-->
        <!--                &lt;!&ndash;                <v-chip&ndash;&gt;-->
        <!--                &lt;!&ndash;                    v-bind="attr"&ndash;&gt;-->
        <!--                &lt;!&ndash;                    :input-value="selected"&ndash;&gt;-->
        <!--                &lt;!&ndash;                    color="blue-grey"&ndash;&gt;-->
        <!--                &lt;!&ndash;                    class="white&#45;&#45;text"&ndash;&gt;-->
        <!--                &lt;!&ndash;                    v-on="on"&ndash;&gt;-->
        <!--                &lt;!&ndash;                >&ndash;&gt;-->
        <!--                &lt;!&ndash;                    <v-icon left>&ndash;&gt;-->
        <!--                &lt;!&ndash;                        mdi-bitcoin&ndash;&gt;-->
        <!--                &lt;!&ndash;                    </v-icon>&ndash;&gt;-->
        <!--                <span v-text="item.name"></span>-->
        <!--&lt;!&ndash;                <span v-text="item.brand"></span>&ndash;&gt;-->
        <!--                &lt;!&ndash;                </v-chip>&ndash;&gt;-->
        <!--            </template>-->
        <!--            <template v-slot:item="{ item }">-->
        <!--&lt;!&ndash;                <v-list-item-avatar&ndash;&gt;-->
        <!--&lt;!&ndash;                    color="indigo"&ndash;&gt;-->
        <!--&lt;!&ndash;                    class="text-h5 font-weight-light white&#45;&#45;text"&ndash;&gt;-->
        <!--&lt;!&ndash;                >                &ndash;&gt;-->
        <!--                &lt;!&ndash;                    {{ item.name.charAt(0) }}&ndash;&gt;-->
        <!--                <v-list-item-avatar>-->
        <!--                    <v-img contain :src="item.src1"></v-img>-->
        <!--                </v-list-item-avatar>-->
        <!--                <v-list-item-content>-->
        <!--&lt;!&ndash;                    <a :href="'nos-produits/'+item.urlProduct" @click.native="$scrollToTop" style="text-decoration: none">&ndash;&gt;-->
        <!--                    <router-link-->
        <!--                        onclick="clearAll"-->
        <!--                        itemprop="potentialAction"-->
        <!--                        @click.native="$scrollToTop"-->
        <!--                        class="detail"-->
        <!--                        :to="{name: 'produit',params: {urlProduct: item.urlProduct}}">-->
        <!--&lt;!&ndash;                        :to="{name: 'produit',params: {id: item.id,urlProduct: item.urlProduct},}">&ndash;&gt;-->
        <!--                        <v-list-item-title v-text="item.name"></v-list-item-title>-->
        <!--                        <v-list-item-subtitle v-text="item.brand"></v-list-item-subtitle>-->
        <!--                    </router-link>-->
        <!--&lt;!&ndash;                    </a>&ndash;&gt;-->
        <!--                </v-list-item-content>-->
        <!--                <v-list-item-avatar>-->
        <!--                    <v-img contain :src="item.src"></v-img>-->
        <!--                </v-list-item-avatar>-->
        <!--            </template>-->
        <!--        </v-autocomplete>-->

        <!--        Test -->
        <v-autocomplete
            v-model="friends"
            :disabled="isUpdating"
            :items="people"
            label="Select"
            item-text="group"
            return-object
        >
            <template
                slot="selection"
                slot-scope="data"
            >
                <v-chip
                    :selected="data.selected"
                    close
                    class="chip--select-multi"
                    @input="data.parent.selectItem(data.item)"
                >
                    <v-avatar>
                        <img :src="data.item.avatar">
                    </v-avatar>
                    {{ data.item.name }}
                </v-chip>
            </template>
            <template
                slot="item"
                slot-scope="data"
            >
                <template v-if="typeof data.item !== 'object'">
                    <v-list-tile-content v-text="data.item"></v-list-tile-content>
                </template>
                <template v-else>
                    <v-list-tile-avatar>
                        <img :src="data.item.avatar">
                    </v-list-tile-avatar>
                    <v-list-tile-content>
                        <v-list-tile-title v-html="data.item.name"></v-list-tile-title>
                        <v-list-tile-sub-title v-html="data.item.group"></v-list-tile-sub-title>
                    </v-list-tile-content>
                </template>
            </template>
        </v-autocomplete>


    </v-container>
</template>

<script>
import '@mdi/font/css/materialdesignicons.css'

export default {
    name: "SectionSearch",
    data() {
        let srcs = {
            1: 'https://cdn.vuetifyjs.com/images/lists/1.jpg',
            2: 'https://cdn.vuetifyjs.com/images/lists/2.jpg',
            3: 'https://cdn.vuetifyjs.com/images/lists/3.jpg',
            4: 'https://cdn.vuetifyjs.com/images/lists/4.jpg',
            5: 'https://cdn.vuetifyjs.com/images/lists/5.jpg'
        }

        return {
            concatenation: [],
            autoUpdate: true,
            friends: [],
            isUpdating: false,
            name: 'Midnight Crew',
            people: [
                {name: 'Sandra Adams', group: 'Group 1', avatar: srcs[1]},
                {name: 'Ali Connors', group: 'Group2', avatar: srcs[2]},
                {name: 'Trevor Hansen', group: 'Group 3', avatar: srcs[3]},
                {name: 'Tucker Smith', group: 'Group 4', avatar: srcs[2]},
                {name: 'Britta Holt', group: 'Group 5', avatar: srcs[4]},
                {name: 'Jane Smith ', group: 'Group 2', avatar: srcs[5]},
                {name: 'John Smith', group: 'Group 6', avatar: srcs[1]},
                {name: 'Sandra Williams', group: 'Group 1', avatar: srcs[3]}
            ],
            jobs: [
                {name: 'Sandra Adams', job: 'Dev web'},
                {name: 'Ali Connors', job: 'Dev appli'},
                {name: 'Trevor Hansen', job: 'Scrum master'},
                {name: 'Tucker Smith', job: 'Business dev'},
                {name: 'Britta Holt', job: 'Sprint master'},
                {name: 'Jane Smith ', job: 'Dev appli'},
                {name: 'John Smith', job: 'Junior dev'},
                {name: 'Sandra Williams', job: 'Dev web'}
            ],
            title: 'The summer breeze'
        }
    },
    computed: {
        concatValues() {
            this.concatenation = []
            let values = []
            this.people.filter(peop => {
                this.jobs.filter(job => {
                    if (peop.name !== null && peop.name === job.name) {
                        let obj = JSON.stringify({
                                searchInformation:
                                    ([peop.name].toString()).concat(' ', [peop.group].toString(), ' ', [job.job].toString()),
                            })
                        return values.push(obj,peop,job)
                    }
                })
            })
            return this.concatenation = values
        }
    },
    watch: {
        isUpdating(val) {
            if (val) {
                setTimeout(() => (this.isUpdating = false), 3000)
            }
        }
    }
    // data: () => ({
    //     // items: ['foo', 'bar', 'fizz', 'buzz'],
    //     // value: null,
    //     isLoading: false,
    //     items: [
    //             {
    //                 "name": "Gants nitrile mousse enduit 3\/4",
    //                 "brand": "Singer-Safety",
    //                 "urlProduct": "singer-safety-gants-nitrile-mousse-enduit-3-4",
    //                 "description": "<h3 style=\"text-align: center;\"><span lang=\"fr\">Gant de protection<br>OEKO-TEX\u00ae<br><\/span><\/h3>\r\n<p>\u00a0<\/p>\r\n<p><span lang=\"fr\">GANT NITRILE MOUSSE ENDUIT 3\/4. PICOTS.DOS A\u00c9R\u00c9. JAUGE 15<\/span><\/p>\r\n<ul>\r\n<li><span lang=\"fr\">Montage tricot\u00e9 une pi\u00e8ce (sans couture).<\/span><\/li>\r\n<li><span lang=\"fr\">Jauge 15.<\/span><\/li>\r\n<li><span lang=\"fr\">Support en polyamide et \u00e9lasthanne.<\/span><\/li>\r\n<li><span lang=\"fr\">Enduction: nitrile, finition mousse. (New Foam Technology -2NFT).<\/span><\/li>\r\n<li><span lang=\"fr\">Version 3\/4 enduit (= paume et moiti\u00e9 du dos) et avec picots nitrile sur la paume.<\/span><\/li>\r\n<li><span lang=\"fr\">Poignet \u00e9lastique. Surjet de couleur.<\/span><\/li>\r\n<li><span lang=\"fr\">Certifi\u00e9 OEKO-TEX\u00aeStandard 100.<\/span><\/li>\r\n<\/ul>",
    //                 "category": "EPI,Equipement de protection individuelle,Protection main,S\u00e9curit\u00e9",
    //                 "trade": null,
    //             },
    //             {
    //                 "name": "Echafaudages roulants aluminium gamme ALUXIS",
    //                 "brand": "Altrad Saint Denis",
    //                 "urlProduct": "altrad-saint-denis-echafaudages-roulants-aluminium-aluxis-junior",
    //                 "description": "<h3 style=\"text-align: center;\">Echafaudages roulants<\/h3>\r\n<p>\u00a0<\/p>\r\n<p>Hauteur de travail jusqu'\u00e0 4,80 m<\/p>\r\n<ul>\r\n<li>Dimensions base : 0,65 x 1,60 m.<\/li>\r\n<li>Plancher alu bois : 0,65 x 1,60 m, charge 200 kg\/m2, plateau contre-plaqu\u00e9 antid\u00e9rapant, trappe rabattable, plinthes bois amovibles.<\/li>\r\n<li>Roues \u00d8 120 mm avec frein.<\/li>\r\n<li>Barreaux antid\u00e9rapants.<\/li>\r\n<li>Jusqu\u02bc\u00e0 2,80 m de hauteur de plancher.<\/li>\r\n<li>Montage simple et rapide gr\u00e2ce au basculeur.<\/li>\r\n<li>Stabilisateurs \u00e0 2,80 m de plancher.<\/li>\r\n<\/ul>",
    //                 "category": "Echelle \u00e9chafaudage,S\u00e9curit\u00e9",
    //                 "trade": null,
    //             },
    //     ],
    //     model: null,
    //     search: null,
    //     // route: null,
    // }),
    // methods: {
    //     clearAll(){
    //         this.model.reset()
    //         this.search.reset()
    //     }
    // },
    // created() {
    //     this.$watch(
    //         () => this.$route.params,
    //         (toParams, previousParams) => {
    //             // react to route changes...
    //         }
    //     )
    // },
    // watch: {
    //     search(val) {
    //         // Items have already been loaded
    //         if (this.items.length > 0) return
    //
    //         this.isLoading = true
    //
    //         // Lazily load input items
    //         fetch('/data/searchList')
    //             .then(res => res.clone().json())
    //             .then(res => {
    //                 this.items = res
    //             })
    //             .catch(err => {
    //                 console.log(err)
    //             })
    //             .finally(() => (this.isLoading = false))
    //     },
    // }
}
</script>

<style scoped>

</style>
