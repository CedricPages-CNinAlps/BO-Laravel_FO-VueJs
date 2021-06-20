<template>
    <v-card
        itemscope itemtype="https://schema.org/Person"
        class="mx-auto agency-bloc-detail"
        max-width="260"
    >
        <v-img
            class="white--text align-end"
            max-height="200px"
            :src=agencyImg
            :alt="agencyAlt"
            itemprop="logo"
        >
        </v-img>

        <v-card-title class="name-agency-detail">{{ agencyName }}</v-card-title>

        <v-card-text class="body-1 grey--text text--darken-1 agency-detail" itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
            <span itemprop="streetAddress">{{ agencyAddress }}</span>
            <span itemprop="addressLocality">{{ agencyZip }} {{ agencyCity }}</span>
            <span>{{ agencyCountry }}</span>
            <br>
            <address>
                <a :href='"tel:"+ agencyTel' itemprop="telephone">Tél. {{ agencyTel }}</a><br>
                <a :href='"mailto:"+ agencyMail' itemprop="email">Mail. {{ agencyMail }}</a>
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


    </v-card>
</template>

<script>
export default {
    name: "BlocAgenceDetail",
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
        agencyMail: String
    }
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

    .agency-hours{
        padding-bottom: 10px;
    }

    @media only screen and (min-width: 800px) {
        .agency-bloc-detail{
            max-width: 350px !important;
        }
    }
}

</style>
