<template>
    <v-card class="my-5 team-bloc" width="374" elevation="8" itemscope itemtype="https://schema.org/Organization">
        <v-img class="white--text align-end" height="250px" :src="img" :alt="alt"></v-img>
        <v-list itemprop="affiliation" itemscope itemtype="https://schema.org/affiliation">
            <v-list-item-title :class="'title title-team team-' + id">
                <span itemprop="name">{{ teamName }}</span>
            </v-list-item-title>
            <v-list-item itemprop="employee" class="list-team" v-for="employee in employees" :key="employee.id" v-if="employee.teams_id === id" itemscope itemtype="https://schema.org/Person">
                <v-list-item-avatar size="50px">
                    <v-img position="top" :alt="`${employee.alt} avatar`" :src="employee.img" itemprop="image"></v-img>
                </v-list-item-avatar>
                <v-list-item-content class="name-list-team grey--text text--darken-1" >
                    <span itemprop="name"><v-list-item-title v-text="employee.first_name + ' ' + employee.last_name"></v-list-item-title></span>
                    <span itemprop="jobTitle"><v-list-item-subtitle v-text="employee.function"></v-list-item-subtitle></span>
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
