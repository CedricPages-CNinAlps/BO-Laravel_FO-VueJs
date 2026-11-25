<template>
    <div class="actions actions--centre recrutement" v-revele>
        <router-link to="/nous-rejoindre" class="bouton bouton--contour">Rejoindre l'équipe MO <span class="fleche" aria-hidden="true">→</span></router-link>
    </div>
</template>

<script>
export default {
    name: "SectionButtonRecrutment"
}
</script>

<style scoped>
.recrutement { margin-top: var(--e-7); }
</style>
