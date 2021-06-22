<template>
    <v-card
        class="mx-auto team-bloc"
        max-width="260"
    >

        <v-img
            class="white--text align-end"
            height="250px"
            :src="img"
            :alt="alt"
        >
        </v-img>

        <v-list>
            <v-list-item-title :class="'title title-team team-'+id">
                {{ teamName }}
            </v-list-item-title>

            <v-list-item class="list-team"
                         v-for="employee in employees"
                         :key="employee.id"
                         v-if="employee.teams_id === id"
            >
                <v-list-item-avatar size="40px">
                        <v-img
                            :alt="`${employee.alt} avatar`"
                            :src="employee.img"
                        ></v-img>
                    </v-list-item-avatar>

                    <v-list-item-content class="name-list-team grey--text text--darken-1">
                        <v-list-item-title
                            v-text='employee.first_name + " " + employee.last_name + " - " + employee.function'
                        ></v-list-item-title>
                    </v-list-item-content>

            </v-list-item>

        </v-list>

    </v-card>
</template>

<script>
export default {
    name: "BlocTeam",
    props: {
        id: Number,
        img: String,
        alt: String,
        teamName: String,
        employees: Object,
    },

}
</script>

<style lang="scss" scoped>

.team-bloc {
    margin-top: 20px;
    margin-bottom: 20px;
}

.title-team {
    display: flex;
    justify-content: center;
    padding-bottom: 10px;
    padding-top: 10px;
}

.name-list-team {
    padding-left: 20px;
}

@media only screen and (min-width: 800px) {
    .list-team {
        padding-left: 50px;
    }

    .team-bloc {
        max-width: 350px !important;
    }
}

</style>
