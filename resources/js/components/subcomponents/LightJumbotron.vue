<template>
    <div class="jumbotron-light">
        <v-container fill-height>
            <v-layout>
                <v-flex class="justify-center">
                    <h2 class="text-h2">{{ subTitle }}</h2>
                </v-flex>
            </v-layout>
        </v-container>
    </div>
</template>

<script>
export default {
    name: 'LightJumbotron',
    props: {
        subTitle: String,
    },
}
</script>

<style lang="scss" scoped>
.jumbotron-light {
    background-position: center;
    background-image: url('https://picsum.photos/id/870/200/300?grayscale&blur=2');
    background-size: cover;
    padding: 20px;
    margin-top: 20px;
    margin-bottom: 20px;

    h2 {
        text-align: center !important;
        color: black;
        background-color: rgba(255, 255, 255, 0.6);
        border-radius: 10px;
        padding: 10px;
    }

    @media (max-width: 768px) {
        h2 {
            font-size: 2.75rem !important;
            line-height: 2.75rem !important;
        }
    }
}
</style>
