<template>
    <v-card itemscope itemtype="https://schema.org/LocalBusiness" class="agency-bloc-detail" elevation="8"
            :id="agencyName">
        <span v-if="agencyAddress !== ''">
        <router-link class="detail" :to="{name: 'contact',state: {agenc: agencyName}}" itemprop="contactPoint">
            <v-img class="text-white align-end" max-height="190px" :src="agencyImg" :alt="agencyAlt"
                   itemprop="logo" cover></v-img>
        </router-link>
            </span>
        <span v-else>
        <a class="detail" itemprop="contactPoint" href="https://boutique.groupe-demo.example" target="_blank">
            <v-img class="text-white align-end" max-height="190px" :src="agencyImg" :alt="agencyAlt"
                   itemprop="logo" cover></v-img>
        </a>
            </span>

        <v-card-title class="name-agency-detail">
            <h3><span itemprop="name">Agence {{ agencyName }}</span></h3>
        </v-card-title>
        <!--        <v-card-text class="body-1 grey&#45;&#45;text text&#45;&#45;darken-1 agency-detail" itemprop="address" itemscope-->
        <!--                     itemtype="https://schema.org/PostalAddress" v-show="agencyAddress !== ''">-->
        <!--            <span itemprop="streetAddress">{{ agencyAddress }}</span>-->
        <!--            <span itemprop="postalCode">{{ agencyZip }}</span>-->
        <!--            <span itemprop="addressLocality">{{ agencyCity }}</span>-->
        <!--            <span>{{ agencyCountry }}</span>-->
        <!--            <br/>-->
        <!--            <address>-->
        <!--                Tél. <a :href="'tel:' + agencyTel"><span itemprop="telephone">{{ agencyTel }}</span></a>-->
        <!--            </address>-->
        <!--        </v-card-text>-->

        <!--        <v-divider></v-divider>-->

        <div class="hors-shop" v-if="agencyAddress !== ''">
            <v-card-text class="text-body-1 text-grey-darken-1 agency-detail" itemprop="address" itemscope
                         itemtype="https://schema.org/PostalAddress">
                <span itemprop="streetAddress">{{ agencyAddress }}</span>
                <span itemprop="postalCode">{{ agencyZip }}</span>
                <span itemprop="addressLocality">{{ agencyCity }}</span>
                <span>{{ agencyCountry }}</span>
                <br/>
                <address>
                    Tél. <a :href="'tel:' + agencyTel"><span itemprop="telephone">{{ agencyTel }}</span></a>
                </address>
            </v-card-text>

            <v-divider></v-divider>

            <v-card-text class="text-body-1 text-grey-darken-1">
                <h4 class="agency-hours">Horaires d'ouverture :</h4>
                <time itemprop="openingHours" :datetime="'Mo-Th '+agencyHoursWeek">Lundi au jeudi : {{
                        agencyHoursWeek
                    }}
                </time>
                <br>
                <time itemprop="openingHours" :datetime="'Fr '+agencyHourEndWeek">Vendredi : {{
                        agencyHourEndWeek
                    }}
                </time>
                <br>
                <time itemprop="openingHours" :datetime="'Sa '+agencyHourWeekEnd">Samedi : {{
                        agencyHourWeekEnd
                    }}
                </time>
                <br>
                <time itemprop="openingHours" datetime="Su close">Dimanche : Fermé</time>
            </v-card-text>

            <v-card-actions class="button-contact" itemprop="contactPoint">
                <router-link class="detail" :to="{name: 'contact',state: {agenc: agencyName}}"
                             @click="$scrollToTop">
                    <v-btn class="btn-contact" color="#079e39"
                           variant="text" rounded elevation="1"
                    >Nous contacter
                    </v-btn>
                </router-link>
            </v-card-actions>

            <div class="likeSocialsMedias">
                <a class="likeLinkedIn" href="https://www.linkedin.com/company/groupe-demo-exemple" target="_blank">
                    <v-img height="50" width="50" src="/images/import/networks/20220309080136.svg"
                           :alt="'Aimez '+ agencyName +' sur LinkedIn'" cover></v-img>
                </a>
                <a class="likeInstagram" href="https://www.instagram.com/groupe_demo_exemple" target="_blank">
                    <v-img height="50" width="50" src="/images/import/networks/20220309112252.svg"
                           :alt="'Aimez '+ agencyName +' sur Instagram'" cover></v-img>
                </a>

                <div v-if="agencyName === 'AMN'">
                    <a class="likeFaceBook" href="https://www.facebook.com/exemple-agence-nord" target="_blank">
                        <v-img height="50" width="50" src="/images/import/networks/20220620153256.svg"
                               :alt="'Aimez '+ agencyName +' sur Facebook'" cover></v-img>
                    </a>
                </div>

                <div v-if="agencyName === 'AMS'">
                    <a class="likeFaceBook" href="https://www.facebook.com/exemple-agence-sud"
                       target="_blank">
                        <v-img height="50" width="50" src="/images/import/networks/20220620153318.svg"
                               :alt="'Aimez '+ agencyName +' sur Facebook'" cover></v-img>
                    </a>
                </div>
            </div>
        </div>

        <div class="shop" v-else>
            <a class="mo-shop e-commerce groupe-mo" href="https://boutique.groupe-demo.example" target="_blank">
                <div title="Vue et lien vers le e-commerce Démo-Shop propulsé par le Groupe Démo"
                     style="height:265px; background-image: url('/images/import/apercu-boutique-demo.jpg'); background-size: cover; background-position: top;">
                </div>
            </a>

            <v-divider></v-divider>

            <v-card-text class="text-body-1 text-grey-darken-1">
                <h4 class="agency-hours">Horaires d'ouverture :</h4>
                <time itemprop="openingHours" datetime="Mo-Su">Lundi au dimanche : 24H/24, 7J/7</time>
            </v-card-text>

            <v-card-actions class="button-contact button-shop">
                <a class="mo-shop e-commerce groupe-mo" href="https://boutique.groupe-demo.example">
                    <v-btn class="btn-contact" color="#079e39"
                           variant="text" rounded elevation="1" target="_blank"
                    >Commander sur le Démo Shop
                    </v-btn>
                </a>
            </v-card-actions>

            <div class="likeSocialsMedias">
                <a class="likeLinkedIn" href="https://www.linkedin.com/company/groupe-demo-exemple" target="_blank">
                    <v-img height="50" width="50" src="/images/import/networks/20220309080136.svg"
                           :alt="'Aimez '+ agencyName +' sur LinkedIn'" cover></v-img>
                </a>
                <a class="likeInstagram" href="https://www.instagram.com/groupe_demo_exemple" target="_blank">
                    <v-img height="50" width="50" src="/images/import/networks/20220309112252.svg"
                           :alt="'Aimez '+ agencyName +' sur Instagram'" cover></v-img>
                </a>
            </div>
        </div>
    </v-card>
</template>

<script>
export default {
    name: 'BlocAgenceDetail',
    props: {
        agencyName: String,
        agencyAlt: String,
        agencyImg: String,
        agencyAddress: String,
        agencyZip: Number,
        agencyCity: String,
        agencyCountry: String,
        agencyHoursWeek: String,
        agencyHourEndWeek: String,
        agencyHourWeekEnd: String,
        agencyTel: String,
        agencyMail: String,
        agenc: String,
    },
}
</script>

<style lang="scss" scoped>
.agency-bloc-detail {
    width: 360px;
    margin-top: 20px;
    margin-bottom: 20px;

    .name-agency-detail {
        display: flex;
        justify-content: center;
        padding-bottom: 10px;
        padding-top: 10px;
    }

    .agency-detail {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .agency-hours {
        padding-bottom: 10px;
    }

    .button-contact {
        display: flex;
        justify-content: center;
        padding-top: 20px;
        padding-bottom: 20px;
    }

    .likeSocialsMedias {
        text-decoration: none;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-evenly;
        padding-bottom: 20px;
    }

    @media only screen and (min-width: 800px) {
        .agency-bloc-detail {
            max-width: 450px !important;
        }
    }
}
</style>
