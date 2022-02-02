<template>
    <v-card itemscope itemtype="https://schema.org/Organization" class="mx-auto agency-bloc-detail" max-width="360">
        <router-link class="detail" :to="{name: 'contact',params: {agenc: agencyName}}">
            <a></a><v-img class="white--text align-end" height="190px" :src="agencyImg" :alt="agencyAlt" itemprop="logo"></v-img></a>
        </router-link>

        <v-card-title class="name-agency-detail"><span itemprop="name">Agence {{ agencyName }}</span></v-card-title>

        <v-card-text class="body-1 grey--text text--darken-1 agency-detail" itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
            <span itemprop="streetAddress">{{ agencyAddress }}</span>
            <span itemprop="postalCode">{{ agencyZip }}</span> <span itemprop="addressLocality">{{ agencyCity }}</span>
            <span>{{ agencyCountry }}</span>
            <br />
            <address>
                Tél. <a :href="'tel:' + agencyTel"><span itemprop="telephone">{{ agencyTel }}</span></a>
<!--                <br>Mail. <a :href="'mailto:' + agencyMail"><span itemprop="email">{{ agencyMail }}</span></a>-->
            </address>
        </v-card-text>

        <v-divider></v-divider>

        <v-card-text class="body-1 grey--text text--darken-1">
            <h4 class="agency-hours">Horaires d'ouverture :</h4>
            <div>Lundi au jeudi : {{ agencyHoursWeek }}</div>
            <div>Vendredi : {{ agencyHourEndWeek }}</div>
            <div>Samedi : {{ agencyHourWeekEnd }}</div>
            <div>Dimanche : Fermé</div>
        </v-card-text>

        <v-card-actions class="button-contact">
            <router-link class="detail" :to="{name: 'contact',params: {agenc: agencyName}}" @click.native="$scrollToTop">
                <v-btn class="btn-contact" color="#079e39"
                       elevation="2" large dark outlined rounded
                >Nous contacter</v-btn>
            </router-link>
        </v-card-actions>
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

    .detail {
        text-decoration: none;
    }

    @media only screen and (min-width: 800px) {
        .agency-bloc-detail {
            max-width: 450px !important;
        }
    }
}
</style>
