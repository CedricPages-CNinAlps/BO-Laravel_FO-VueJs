<template>
    <v-app>
        <menu-header></menu-header>
        <router-view></router-view>
        <footer-new></footer-new>
    </v-app>
</template>

<script>
import MenuHeader from "./components/subcomponents/Header";
import FooterNew from "./components/subcomponents/FooterNew";

export default {
    components: {
        MenuHeader,
        FooterNew,
    },
}
</script>

<style>
ul {
    list-style-type: circle;
    margin-left: 100px;
    margin-top: 10px;
    margin-bottom: 10px;
}

.video {
    display: flex;
    justify-content: center;
    padding: 20px;
}

.image {
    display: flex;
    justify-content: center;
    padding: 20px;
}

</style>
