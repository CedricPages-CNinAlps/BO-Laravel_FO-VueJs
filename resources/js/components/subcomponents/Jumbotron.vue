<template>
    <div class="jumbotron-style">
        <v-row dense>
            <v-col>
                    <v-img
                        :src="img"
                        :alt="alt"
                        class="img white--text align-end"
                        gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.5)">
                        <v-container class="contentJumbotron">
                            <h1 class="text-h1 title" v-text="title"></h1>
                            <p class="content scroller" id="style" v-html="content"></p>
                        </v-container>
                    </v-img>
            </v-col>
        </v-row>
        <iframe
            style="border: 0; height: auto; width: 2000px; text-align: center;"
            src="http://localhost/matomo/index.php?module=CoreAdminHome&action=optOut&language=fr&backgroundColor=079e39&fontColor=ffffff&fontSize=&fontFamily="
        ></iframe>
    </div>
</template>

<script>
export default {
    name: "Jumbotron",
    props: {
        img: String,
        alt: String,
        title: String,
        content: String
    },
}
</script>

<style lang="scss" scoped>

.jumbotron-style {
    background-size: cover;
    background-position: top;
    margin-bottom: 40px;
    padding-bottom: 40px;

    .title {
        padding-bottom: 20px;
    }

    .img {
        max-height: 300px;
    }

    .contentJumbotron {
        background-color: rgba(255, 255, 255, 0.6);
        border-radius: 10px;
        padding: 10px;
        margin-bottom: 25px;
        color: black;
    }

    .scroller {
        height: 100px;
        overflow-y: auto;
        scroll-behavior: auto;
    }

    #style::-webkit-scrollbar-track {
        -webkit-box-shadow: inset 0 0 3px rgba(0, 0, 0, 0.3);
        border-radius: 10px;
        background-color: #F5F5F5;
    }

    #style::-webkit-scrollbar {
        width: 3px;
        background-color: #F5F5F5;
    }

    #style::-webkit-scrollbar-thumb {
        border-radius: 10px;
        background-color: white;
    }

}
</style>
