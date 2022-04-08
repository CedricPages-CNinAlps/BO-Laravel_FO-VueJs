<template>
    <div class="jumbotron-style">
        <v-row dense elevation="8">
            <v-col>
                <v-img :src="img" :alt="alt" class="img white--text align-end"
                       gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.5)">
                    <!--                    <v-container class="contentJumbotron">-->
                    <h1 class="text-h1 title contentJumbotron" v-html="title"></h1>
                    <!--                        <p class="content scroller" id="style" v-html="content"></p>-->
                    <!--                    </v-container>-->
                </v-img>
            </v-col>
        </v-row>
    </div>
</template>


<script>
export default {
    name: 'Jumbotron',
    props: {
        img: String,
        alt: String,
        title: String,
        content: String,
    },
}
</script>

<style lang="scss" scoped>
.jumbotron-style {
    background-size: cover;
    background-position: top;
    padding-bottom: 40px;
    height: 450px;

    .title {
        padding-bottom: 20px;
        font-weight: bolder;
    }

    .img {
        max-height: 450px;
    }

    .contentJumbotron {
        /*background-color: rgba(255, 255, 255, 0.6);
        border-radius: 10px;*/
        display: flex;
        justify-content: flex-end;
        margin-right: 60px;
        padding: 10px;
        margin-bottom: 25px;
        color: white;
    }

    .content {
        padding-right: 10px;
    }

    @media (max-width: 960px) {
        .jumbotron-style{
            height: 300px;
        }

        .contentJumbotron{
            margin-right: 40px;
        }

        h1 {
            font-size: 3rem !important;
            line-height: 3rem !important;
        }

        .img {
            height: 280px;
        }
    }

    @media (max-width: 530px) {
        .jumbotron-style{
            height: 300px;
        }

        .contentJumbotron{
            margin-right: 20px;
        }

        h1 {
            font-size: 2rem !important;
            line-height: 2rem !important;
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
