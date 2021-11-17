<template>
    <div class="jumbotron-article">
        <v-row dense>
            <v-col>
                <v-img :src="img" :alt="alt" class="img white--text align-end"
                       gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.5)">
                    <v-container class="contentJumbotron">
                        <h1 class="text-h1 title scroller" v-text="articleTitle"></h1>
                    </v-container>
                </v-img>
            </v-col>
        </v-row>
    </div>
</template>

<script>
export default {
    name: 'JumbotronArticle',
    props: {
        img: String,
        alt: String,
        articleTitle: String,
    },
}
</script>

<style lang="scss" scoped>
.jumbotron-article {
    background-size: cover;
    background-position: top;

    .title {
        padding-bottom: 20px;
    }

    .img {
        max-height: 250px;
    }

    .contentJumbotron {
        background-color: rgba(255, 255, 255, 0.6);
        border-radius: 10px;
        padding: 10px;
        margin-bottom: 25px;
        color: black;
    }

    @media (max-width: 768px) {
        h1 {
            font-size: 3rem !important;
            line-height: 3rem !important;
        }

        .img {
            height: 200px;
        }
    }

    .scroller {
        height: 100px;
        overflow-y: auto;
        scroll-behavior: auto;
    }

    #style::-webkit-scrollbar-track {
        -webkit-box-shadow: inset 0 0 3px rgba(0, 0, 0, 0.3);
        border-radius: 10px;
        background-color: #f5f5f5;
    }

    #style::-webkit-scrollbar {
        width: 3px;
        background-color: #f5f5f5;
    }

    #style::-webkit-scrollbar-thumb {
        border-radius: 10px;
        background-color: white;
    }
}
</style>
