<template>
    <LightJumbotronGreen :sub-title="subTitle"/>
</template>

<script>
import LightJumbotronGreen from "../subcomponents/LightJumbotronGreen";

export default {
    name: "SectionTitre2Separation",
    components: {LightJumbotronGreen},
    props: {
        subTitle: String,
    }
}
</script>

<style scoped>

</style>
