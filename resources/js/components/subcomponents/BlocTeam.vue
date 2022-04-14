<template>
    <v-card class="mx-auto my-12 team-bloc" max-width="374" elevation="8">
        <v-img class="white--text align-end" height="250px" :src="img" :alt="alt"> </v-img>

        <v-list>
            <v-list-item-title :class="'title title-team team-' + id">
                {{ teamName }}
            </v-list-item-title>

            <v-list-item class="list-team" v-for="employee in employees" :key="employee.id" v-if="employee.teams_id === id">
                <v-list-item-avatar size="50px">
                    <v-img position="top" :alt="`${employee.alt} avatar`" :src="employee.img"></v-img>
                </v-list-item-avatar>

                <v-list-item-content class="name-list-team grey--text text--darken-1">
                    <v-list-item-title v-text="employee.first_name + ' ' + employee.last_name"></v-list-item-title>
                    <v-list-item-subtitle v-text="employee.function"></v-list-item-subtitle>
                </v-list-item-content>
            </v-list-item>
        </v-list>
    </v-card>
</template>

<script>
export default {
    name: 'BlocTeam',
    props: {
        id: Number,
        img: String,
        alt: String,
        teamName: String,
        employees: Array,
    },
}
</script>

<style lang="scss" scoped>
.team-bloc {
    margin-top: 20px;
    margin-bottom: 20px;

    .title-team {
        display: flex;
        justify-content: center;
        padding-bottom: 10px;
        padding-top: 10px;
    }

    .name-list-team {
        padding-left: 10px;
    }

    @media only screen and (min-width: 800px) {
        .list-team {
            padding-left: 20px;
        }

        .team-bloc {
            max-width: 350px !important;
        }
    }
}
</style>
