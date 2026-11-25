<template>
    <!-- Bandeau incliné qui fait défiler les noms des services (saisis dans le BO). Décoratif : les services sont listés juste en dessous. -->
    <div v-if="noms.length" class="bandeau" aria-hidden="true">
        <div class="defilant">
            <div v-for="n in 2" :key="n" class="defilant__piste">
                <span v-for="nom in noms" :key="nom">{{ nom }}</span>
            </div>
        </div>
    </div>
</template>

<script>
import store from "../../stores/app"

export default {
    name: 'BandeauServices',
    computed: {
        noms() {
            return store.getters['content/activitiesList']
                .filter(activite => activite.visibility === 'on')
                .map(activite => activite.homeName || activite.name)
        },
    },
}
</script>

<style scoped>
.bandeau .defilant { --duree: 30s; }
.bandeau { background: var(--vert); color: var(--blanc); padding: var(--e-5) 0; transform: rotate(-1.5deg) scale(1.02); margin-top: -28px; position: relative; z-index: 2; box-shadow: var(--o-2); }
.defilant__piste { gap: var(--e-6); padding-right: var(--e-6); }
.defilant__piste span { font-size: clamp(1.2rem, 1rem + 1vw, 1.75rem); font-weight: 800; letter-spacing: -.02em; white-space: nowrap; display: inline-flex; align-items: center; gap: var(--e-6); }
.defilant__piste span::after { content: "✦"; color: var(--jaune); font-size: .8em; }
</style>
