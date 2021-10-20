<template>
    <v-card
        class="mx-auto agency-bloc"
        max-width="260"
    >
        <v-img
            class="white--text align-end"
            max-height="200px"
            :src=agencyImg
            :alt="agencyAlt"
        >
        </v-img>

        <v-card-title class="localisation-agency">{{ agencyName }}</v-card-title>
        <v-card-text class="body-1 grey--text text--darken-1 text-center">{{ agencyLocalisation }}</v-card-text>

        <v-card-actions class="button-agency">
            <router-link
                class="detail"
                to="/agences">
            <v-btn class="btn-agency"
                   color="#11a84b"
                   text
            >
                Voir plus
            </v-btn>
            </router-link>

        </v-card-actions>
    </v-card>
</template>

<script>
import methods from "methods";

export default {
    name: "BlocAgence",
    props: {
        agencyImg: String,
        agencyName: String,
        agencyLocalisation: String,
        agencyAlt: String
    },
    methods: {
        // handleAgences() {
        //     this.$matomo.addListener()
        //     this.$matomo.trackLink( url, "/agences" )
        //     console.log( "click agences")
        // }
    }
}
</script>

<style lang="scss" scoped>

.agency-bloc {
    margin-top: 20px;
    margin-bottom: 20px;

    .localisation-agency, .button-agency {
        display: flex;
        justify-content: center;
        padding-bottom: 10px;
        padding-top: 10px;
    }

    .btn-agency:hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11A84B;
        background-color: #00A12C2A;
    }

    .detail{
        text-decoration:none;
    }

    @media only screen and (min-width: 800px) {
        .agency-bloc {
            max-width: 350px !important;
        }
    }
}

</style>
