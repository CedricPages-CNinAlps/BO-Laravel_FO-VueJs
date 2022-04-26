<template>
    <div class="BlocContent">
        <!--        <h2 v-if="title !== null" class="content-title text-h2 active mb-1 py-2 transition-swing" v-html="title"></h2>-->
        <h2 class="pb-6" v-if="title !== null" v-html="title"></h2>
        <p class="text-justify" v-html="content"></p>
    </div>
</template>

<script>
export default {
    name: 'BlocContent',
    props: {
        title: String,
        content: String,
    },
    created() {
        // document.querySelector('table').setAttribute('class','Test')
        const element = document.querySelectorAll('table')
        element.addClass('Test')
    }
}
</script>

<style lang="scss" scoped>
</style>
