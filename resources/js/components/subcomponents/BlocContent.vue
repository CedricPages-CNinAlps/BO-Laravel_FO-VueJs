<template>
    <div>
<!--        <h2 v-if="title !== null" class="content-title text-h2 active mb-1 py-2 transition-swing" v-html="title"></h2>-->
        <h2 v-if="title !== null" v-html="title"></h2>
        <p class="text-justify py-4" v-html="content"></p>
    </div>
</template>

<script>
export default {
    name: 'BlocContent',
    props: {
        title: String,
        content: String,
    },
}
</script>

<style scoped>

@media (max-width: 768px) {
    .content-title {
        font-size: 2rem !important;
        line-height: 2.5rem !important;
    }
}

</style>
