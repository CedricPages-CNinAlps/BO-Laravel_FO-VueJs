<template>
        <v-card
            class="mx-auto card-global"
            elevation="0"
        >
            <v-img contain max-height="150px"
                   :src="counter.img"
                   :alt="counter.alt"
            ></v-img>
            <v-card-title align="center" style="padding: unset !important;">
                <h3 class="text-uppercase" style="color: #079e39; font-weight: bold; width: max-content;">
                    {{ startValue }} agences
                </h3>
            </v-card-title>
        </v-card>
</template>

<script>
export default {
    name: "BlocBisCounter",
    props: {
        counter: Object,
    },
    data() {
        return {
            preprod: import.meta.env.MIX_APP_URL,
            interval: {},
            startValue: 0,
        }
    },
    mounted() {
        this.interval = setInterval(() => {
            if (this.startValue >= this.counter.finalValue) {
                return (this.startValue = this.counter.finalValue)
            }
            this.startValue += this.counter.increm
        }, this.counter.msTime)
    },
    // methods: {
    //     compte(finalValue, increment, msTime) {
    //         return this.interval = setInterval((finalValue, increment) => {
    //             if (this.startValue >= finalValue) {
    //                 return (this.startValue = finalValue)
    //             }
    //             this.startValue += increment
    //         }, msTime)
    //     }
    // },
}
</script>

<style scoped>
.card-global {
    max-width: 220px;
    height: 200px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
}

.sub-card {
    max-width: 220px;
    height: auto;
}
</style>
