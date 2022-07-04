<template>
    <v-card itemscope itemtype="https://schema.org/LocalBusiness" class="agency-bloc-detail" elevation="8"
            :id="agencyName">
        <router-link class="detail" :to="{name: 'contact',params: {agenc: agencyName}}" itemprop="contactPoint">
            <v-img class="white--text align-end" max-height="190px" :src="agencyImg" :alt="agencyAlt"
                   itemprop="logo"></v-img>
        </router-link>

        <v-card-title class="name-agency-detail">
            <h3><span itemprop="name">Agence {{ agencyName }}</span></h3>
        </v-card-title>
        <v-card-text class="body-1 grey--text text--darken-1 agency-detail" itemprop="address" itemscope
                     itemtype="https://schema.org/PostalAddress">
            <span itemprop="streetAddress">{{ agencyAddress }}</span>
            <span itemprop="postalCode">{{ agencyZip }}</span>
            <span itemprop="addressLocality">{{ agencyCity }}</span>
            <span>{{ agencyCountry }}</span>
            <br/>
            <address>
                Tél. <a :href="'tel:' + agencyTel"><span itemprop="telephone">{{ agencyTel }}</span></a>
                <!--                <br>Mail. <a :href="'mailto:' + agencyMail"><span itemprop="email">{{ agencyMail }}</span></a>-->
            </address>
        </v-card-text>

        <v-divider></v-divider>

        <v-card-text class="body-1 grey--text text--darken-1">
            <h4 class="agency-hours">Horaires d'ouverture :</h4>
            <time itemprop="openingHours" :datetime="'Mo-Th '+agencyHoursWeek">Lundi au jeudi : {{
                    agencyHoursWeek
                }}
            </time>
            <br>
            <time itemprop="openingHours" :datetime="'Fr '+agencyHourEndWeek">Vendredi : {{ agencyHourEndWeek }}</time>
            <br>
            <time itemprop="openingHours" :datetime="'Sa '+agencyHourWeekEnd">Samedi : {{ agencyHourWeekEnd }}</time>
            <br>
            <time itemprop="openingHours" datetime="Su close">Dimanche : Fermé</time>
        </v-card-text>

        <v-card-actions class="button-contact" itemprop="contactPoint">
            <router-link class="detail" :to="{name: 'contact',params: {agenc: agencyName}}"
                         @click.native="$scrollToTop">
                <v-btn class="btn-contact" color="#079e39"
                       text rounded elevation="1"
                >Nous contacter
                </v-btn>
            </router-link>
        </v-card-actions>

        <div class="likeSocialsMedias">
            <a class="likeLinkedIn" href="https://www.linkedin.com/company/groupe-mo" target="_blank">
                <v-img height="50" width="50" src="/images/import/networks/20220309080136.svg"
                       :alt="'Aimez '+ agencyName +' sur LinkedIn'"></v-img>
            </a>
            <a class="likeInstagram" href="https://www.instagram.com/groupe_mo" target="_blank">
                <v-img height="50" width="50" src="/images/import/networks/20220309112252.svg"
                       :alt="'Aimez '+ agencyName +' sur Instagram'"></v-img>
            </a>

            <div v-if="agencyName === 'CMO'">
                <a class="likeFaceBook" href="https://www.facebook.com/cmo38" target="_blank">
<!--                    <v-img height="50" width="50" src="/images/import/networks/20220309080107.svg"-->
<!--                           :alt="'Aimez '+ agencyName +' sur Facebook'"></v-img>-->
                    <v-img height="50" width="50" src="/images/import/networks/20220620153256.svg"
                           :alt="'Aimez '+ agencyName +' sur Facebook'"></v-img>
                </a>
            </div>

            <div v-if="agencyName === 'DMO'">
                <a class="likeFaceBook" href="https://www.facebook.com/DistributionMaterielOutillage73" target="_blank">
<!--                    <v-img height="50" width="50" src="/images/import/networks/20220309080107.svg"-->
<!--                           :alt="'Aimez '+ agencyName +' sur Facebook'"></v-img>-->
                    <v-img height="50" width="50" src="/images/import/networks/20220620153318.svg"
                           :alt="'Aimez '+ agencyName +' sur Facebook'"></v-img>
                </a>
            </div>

            <div v-if="agencyName === 'EMO'">
                <a class="likeFaceBook" href="https://www.facebook.com/EquipementMaterielOutillage38" target="_blank">
<!--                    <v-img height="50" width="50" src="/images/import/networks/20220309080107.svg"-->
<!--                           :alt="'Aimez '+ agencyName +' sur Facebook'"></v-img>-->
                    <v-img height="50" width="50" src="/images/import/networks/20220620153337.svg"
                           :alt="'Aimez '+ agencyName +' sur Facebook'"></v-img>
                </a>
            </div>
        </div>

        <!--        <a v-if="agencyName === 'CMO'" class="likeFB" href="https://www.facebook.com/cmo38" target="_blank">-->
        <!--            <v-btn class="btn-contact" text rounded elevation="1" color="#5e91ff">-->
        <!--                &lt;!&ndash; CODE HISTORIQUE => elevation="2" large dark outlined rounded &ndash;&gt;-->
        <!--                <svg id="Layer_1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1501.7 1504.4" width="30"-->
        <!--                     height="30">-->
        <!--                    <title>Like CMO</title>-->
        <!--                    <ellipse class="st0" cx="750.8" cy="752.2" rx="750.8" ry="752.2" style="fill: #5e91ff"/>-->
        <!--                    <path class="st1" style="fill: #fff"-->
        <!--                          d="M378.3 667.5h165.1c13 0 23.6 10.5 23.6 23.6v379.1c0 13-10.5 23.6-23.6 23.6H378.3c-13 0-23.6-10.5-23.6-23.6V691c.1-13 10.6-23.5 23.6-23.5zM624.7 1004.7V733.1c.1-66.9 18.8-132.4 54.1-189.2 21.5-34.4 69.7-89.5 96.7-118 6-6.4 27.8-25.2 27.8-35.5 0-13.2 1.5-34.5 2-74.2.3-25.2 20.8-45.9 46-45.7h1.1c44.1.8 58.2 41.6 58.2 41.6s37.7 74.4 2.5 165.4c-29.7 76.9-35.8 83.1-35.8 83.1s-9.6 13.9 20.8 13.3c0 0 185.6-.8 192-.8 13.7 0 57.4 12.5 54.9 68.2-1.8 41.2-27.4 55.6-40.5 60.3-1.7.6-2.6 2.5-1.9 4.2.3.7.8 1.3 1.5 1.7 13.4 7.8 40.8 27.5 40.2 57.7-.8 36.6-15.5 50.1-46.1 58.5-1.7.4-2.8 2.2-2.3 3.9.2.9.8 1.6 1.5 2 11.6 6.6 31.5 22.7 30.3 55.3-1.2 33.2-25.2 44.9-38.3 48.9-1.7.5-2.7 2.3-2.2 4 .2.7.7 1.4 1.3 1.8 8.3 5.7 20.6 18.6 20 45.1-.3 14-5 24.2-10.9 31.5-9.3 11.5-23.9 17.5-38.7 17.6l-411.8.8c-.1-.1-22.4 0-22.4-29.9z"/>-->
        <!--                </svg>-->
        <!--                 Aimez {{ agencyName }} sur Facebook-->
        <!--            </v-btn>-->
        <!--        </a>-->
        <!--        <a v-else-if="agencyName === 'DMO'" class="likeFB"-->
        <!--           href="https://www.facebook.com/DistributionMaterielOutillage73" target="_blank">-->
        <!--            <v-btn class="btn-contact" text rounded elevation="1" color="#5e91ff">-->
        <!--                <svg id="Layer_1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1501.7 1504.4" width="30"-->
        <!--                     height="30">-->
        <!--                    <title>Like CMO</title>-->
        <!--                    <ellipse class="st0" cx="750.8" cy="752.2" rx="750.8" ry="752.2" style="fill: #5e91ff"/>-->
        <!--                    <path class="st1" style="fill: #fff"-->
        <!--                          d="M378.3 667.5h165.1c13 0 23.6 10.5 23.6 23.6v379.1c0 13-10.5 23.6-23.6 23.6H378.3c-13 0-23.6-10.5-23.6-23.6V691c.1-13 10.6-23.5 23.6-23.5zM624.7 1004.7V733.1c.1-66.9 18.8-132.4 54.1-189.2 21.5-34.4 69.7-89.5 96.7-118 6-6.4 27.8-25.2 27.8-35.5 0-13.2 1.5-34.5 2-74.2.3-25.2 20.8-45.9 46-45.7h1.1c44.1.8 58.2 41.6 58.2 41.6s37.7 74.4 2.5 165.4c-29.7 76.9-35.8 83.1-35.8 83.1s-9.6 13.9 20.8 13.3c0 0 185.6-.8 192-.8 13.7 0 57.4 12.5 54.9 68.2-1.8 41.2-27.4 55.6-40.5 60.3-1.7.6-2.6 2.5-1.9 4.2.3.7.8 1.3 1.5 1.7 13.4 7.8 40.8 27.5 40.2 57.7-.8 36.6-15.5 50.1-46.1 58.5-1.7.4-2.8 2.2-2.3 3.9.2.9.8 1.6 1.5 2 11.6 6.6 31.5 22.7 30.3 55.3-1.2 33.2-25.2 44.9-38.3 48.9-1.7.5-2.7 2.3-2.2 4 .2.7.7 1.4 1.3 1.8 8.3 5.7 20.6 18.6 20 45.1-.3 14-5 24.2-10.9 31.5-9.3 11.5-23.9 17.5-38.7 17.6l-411.8.8c-.1-.1-22.4 0-22.4-29.9z"/>-->
        <!--                </svg>-->
        <!--                 Aimez {{ agencyName }} sur Facebook-->
        <!--            </v-btn>-->
        <!--        </a>-->
        <!--        <a v-else class="likeFB" href="https://www.facebook.com/EquipementMaterielOutillage38" target="_blank">-->
        <!--            <v-btn class="btn-contact" text rounded elevation="1" color="#5e91ff">-->
        <!--                <svg id="Layer_1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1501.7 1504.4" width="30"-->
        <!--                     height="30">-->
        <!--                    <title>Like CMO</title>-->
        <!--                    <ellipse class="st0" cx="750.8" cy="752.2" rx="750.8" ry="752.2" style="fill: #5e91ff"/>-->
        <!--                    <path class="st1" style="fill: #fff"-->
        <!--                          d="M378.3 667.5h165.1c13 0 23.6 10.5 23.6 23.6v379.1c0 13-10.5 23.6-23.6 23.6H378.3c-13 0-23.6-10.5-23.6-23.6V691c.1-13 10.6-23.5 23.6-23.5zM624.7 1004.7V733.1c.1-66.9 18.8-132.4 54.1-189.2 21.5-34.4 69.7-89.5 96.7-118 6-6.4 27.8-25.2 27.8-35.5 0-13.2 1.5-34.5 2-74.2.3-25.2 20.8-45.9 46-45.7h1.1c44.1.8 58.2 41.6 58.2 41.6s37.7 74.4 2.5 165.4c-29.7 76.9-35.8 83.1-35.8 83.1s-9.6 13.9 20.8 13.3c0 0 185.6-.8 192-.8 13.7 0 57.4 12.5 54.9 68.2-1.8 41.2-27.4 55.6-40.5 60.3-1.7.6-2.6 2.5-1.9 4.2.3.7.8 1.3 1.5 1.7 13.4 7.8 40.8 27.5 40.2 57.7-.8 36.6-15.5 50.1-46.1 58.5-1.7.4-2.8 2.2-2.3 3.9.2.9.8 1.6 1.5 2 11.6 6.6 31.5 22.7 30.3 55.3-1.2 33.2-25.2 44.9-38.3 48.9-1.7.5-2.7 2.3-2.2 4 .2.7.7 1.4 1.3 1.8 8.3 5.7 20.6 18.6 20 45.1-.3 14-5 24.2-10.9 31.5-9.3 11.5-23.9 17.5-38.7 17.6l-411.8.8c-.1-.1-22.4 0-22.4-29.9z"/>-->
        <!--                </svg>-->
        <!--                 Aimez {{ agencyName }} sur Facebook-->
        <!--            </v-btn>-->
        <!--        </a>-->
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
