<template>
    <v-app id="groupe" class="le-groupe">
        <v-container class="col-md-8">

            <h1 class="text-h1 active mb-1 py-16 transition-swing">Le groupe MO</h1>

            <v-card class="card">
                <v-card-title class="card-header">Example Component</v-card-title>

                <v-card-text class="card-body">
                    I'm an example component test.
                </v-card-text>
            </v-card>

            <v-container class="section-agency">
                <BlocAgence v-for="agence in agencesList"
                            :key="agence.id"
                            :agencyLocalisation="agence.name"
                            :agencyImg="agence.logo"
                            :agencyAlt="agence.alt"/>
            </v-container>

        </v-container>
    </v-app>
</template>

<script>
import BlocAgence from "./subcomponents/BlocAgence";

export default {
    name: "Groupe",
    components: {BlocAgence},
    data: () => ({
        agencesList: {},
    }),
    created() {
        axios.get('http://127.0.0.1:8000/agencesList')
            .then(response => this.agencesList = response.data)
            .catch(error => console.log(error))
    },
}
</script>

<style lang="scss" scoped>
.le-groupe {
    .section-team {
        display: flex;
        flex-wrap: wrap;
        flex-direction: row;
        justify-content: space-around;
    }

    .section-activity {
        display: flex;
        flex-wrap: wrap;
        flex-direction: row;
        justify-content: space-around;
    }

    .section-agency {
        display: flex;
        flex-wrap: wrap;
        flex-direction: row;
        justify-content: space-around;
    }
}

</style>
