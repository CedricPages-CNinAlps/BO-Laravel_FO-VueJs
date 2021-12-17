<template>
    <div>
        <menu-header></menu-header>
        <router-view></router-view>
        <footer-new></footer-new>
    </div>
</template>

<script>
import MenuHeader from "./components/subcomponents/Header";
import FooterNew from "./components/subcomponents/FooterNew";

export default {
    data() {
        return {
        }
    },
    components: {
        MenuHeader,
        FooterNew,
    },
}
</script>
