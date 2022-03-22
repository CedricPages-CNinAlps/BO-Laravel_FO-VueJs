<template>
    <div class="jumbotron-light-bis design">
        <h2 class="text-h2">{{ subTitle }}</h2>
    </div>
</template>

<script>
export default {
    name: 'LightJumbotronGreen',
    props: {
        subTitle: String,
    },
}
</script>

<style lang="scss" scoped>
.jumbotron-light-bis {
    /*background-color: #079e39;*/
    background-position: center;
    background-image: url('/images/pictos/GreenWaves.svg');
    background-size: auto;
    padding: 20px;
    margin-top: 20px;
    margin-bottom: 20px;
    border-radius: 10px;
    /* Rajout */
    display: flex;
    flex-direction: column;
    justify-content: center;

    h2 {
        text-align: center !important;
        color: white;
        padding: 10px;
    }

    @media (max-width: 768px) {
        h2 {
            font-size: 2.65rem !important;
            line-height: 2.75rem !important;
        }
    }
}
</style>
