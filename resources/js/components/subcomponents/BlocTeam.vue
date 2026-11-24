<template>
    <v-card class="my-5 team-bloc" elevation="8" itemprop="affiliation" itemscope itemtype="https://schema.org/affiliation">
        <v-img class="text-white align-end" height="250px" :src="img" :alt="alt" cover></v-img>
        <v-card-title style="padding: unset !important; justify-content: center">
<!--        <v-list>-->
<!--            <v-list-item-title :class="'title title-team team-' + id" itemprop="name">-->
                <h3 :class="'title title-team team-' + id" itemprop="name">{{ teamName }}</h3>
<!--            </v-list-item-title>-->
<!--            <v-list-item itemprop="employee" class="list-team" v-for="employee in employees" :key="employee.id" v-if="employee.teams_id === id" itemscope itemtype="https://schema.org/Person">-->
<!--                <v-list-item-avatar size="50px">-->
<!--                    <v-img position="top" :alt="`${employee.alt} avatar`" :src="employee.img" itemprop="image"></v-img>-->
<!--                </v-list-item-avatar>-->
<!--                <v-list-item-content class="name-list-team grey&#45;&#45;text text&#45;&#45;darken-1" >-->
<!--                    <span itemprop="name"><v-list-item-title v-text="employee.first_name + ' ' + employee.last_name"></v-list-item-title></span>-->
<!--                    <span itemprop="jobTitle"><v-list-item-subtitle v-text="employee.function"></v-list-item-subtitle></span>-->
<!--                </v-list-item-content>-->
<!--            </v-list-item>-->
<!--        </v-list>-->
        </v-card-title>

        <v-card-actions style="justify-content: center; margin-bottom: 10px">
            <v-btn
                variant="text" rounded
                v-if="reveal === false"
                color="#079e39"
                @click="reveal = true"
                elevation="1"
            >
                Découvrir les membres de l'équipe
            </v-btn>
            <v-btn
                variant="text" rounded
                v-else
                color="#079e39"
                @click="reveal = false"
                elevation="1"
            >
                Fermer
            </v-btn>
        </v-card-actions>

        <v-expand-transition>
            <v-card
                v-if="reveal"
                class="transition-fast-in-fast-out v-card--reveal"
            >
                <v-card-text>
                    <v-list>
                        <v-list-item itemprop="employee" class="list-team" v-for="employee in employees.filter(employee => employee.teams_id === id)" :key="employee.id" itemscope itemtype="https://schema.org/Person">
                            <template #prepend>
                            <v-avatar size="50">
                                <v-img position="top" :alt="`${employee.alt} avatar`" :src="employee.img" itemprop="image" cover></v-img>
                            </v-avatar>
                            </template>
                            <div class="name-list-team text-grey-darken-1">
                                <span itemprop="name"><v-list-item-title v-text="employee.first_name + ' ' + employee.last_name"></v-list-item-title></span>
                                <span itemprop="jobTitle"><v-list-item-subtitle v-text="employee.function"></v-list-item-subtitle></span>
                            </div>
                        </v-list-item>
                    </v-list>
                </v-card-text>
            </v-card>
        </v-expand-transition>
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
    data: () => ({
        reveal: false,
    }),
}
</script>

<style lang="scss" scoped>
.team-bloc {
    width: 360px;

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

        //.team-bloc {
        //    max-width: 350px !important;
        //}
    }
}
</style>
