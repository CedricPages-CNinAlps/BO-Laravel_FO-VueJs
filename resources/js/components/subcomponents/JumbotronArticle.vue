<template>
    <v-card class="jumbotron-article">
        <v-img
            max-height="150px"
            :src="img"
            :alt="alt"
        >
        <v-container fill-height>
            <v-layout align-center>
                <v-flex>
                    <h2 class="display-3">{{ articleTitle }}</h2>
                </v-flex>
            </v-layout>
        </v-container>
        </v-img>
    </v-card>
</template>

<script>
export default {
    name: "JumbotronArticle",
    props:{
        img: String,
        alt: String,
        articleTitle: String
    }
}
</script>

<style lang="scss" scoped>
.jumbotron-article {
    background-position: center;
    background-size: cover;
    padding: 20px;
    margin-bottom: 20px;

    h2{
        text-align: center !important;
        color: black;
        background-color: rgba(255, 255, 255, 0.6);
        border-radius: 10px;
        padding: 10px
    }
}

</style>
