<template>
<SectionJumbotron :idPage="idPage"/>
</template>

<script>
import SectionJumbotron from "./sections/SectionJumbotron";

export default {
    name: "Recrutement",
    components: {SectionJumbotron},
    data: () => ({
        idPage: 8,
        preprod: process.env.MIX_APP_URL,
    }),
}
</script>

<style scoped>

</style>
