<template>
    <router-link to="/nous-rejoindre" class="buttonRecrutment my-5" @click.native="$jump('recrutement')">
        <v-btn color="#079e39" style="color: white !important;">Rejoindre l'équipe MO</v-btn>
    </router-link>
</template>

<script>
export default {
    name: "SectionButtonRecrutment"
}
</script>

<style scoped>

</style>
