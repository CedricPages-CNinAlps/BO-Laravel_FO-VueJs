<template>
    <span v-if="ouvert !== null" class="badge" :class="ouvert ? 'badge--vert' : 'badge--orange'">
        <span v-if="ouvert" class="point-vivant"></span>{{ ouvert ? 'Ouvert' : 'Fermé' }}
    </span>
</template>

<script>
import {estOuvert} from "../../design/horaires";

export default {
    name: 'OuvertMaintenant',
    props: {
        agence: Object,
    },
    data: () => ({maintenant: new Date()}),
    computed: {
        ouvert() {
            return estOuvert(this.agence, this.maintenant)
        },
    },
    mounted() {
        this.minuteur = setInterval(() => { this.maintenant = new Date() }, 60000)
    },
    beforeUnmount() {
        clearInterval(this.minuteur)
    },
}
</script>
