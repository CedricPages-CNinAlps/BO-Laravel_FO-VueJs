<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Groupe MO</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        ul{
            list-style-type: circle;
            margin-left: 100px;
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .video{
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        .image{
            display: flex;
            justify-content: center;
            padding: 20px;
        }


    </style>

</head>

<body>

<v-app id="app">
    <menu-header></menu-header>
    <router-view
{{--        :jumbotronsList="jumbotronsList"--}}
{{--        :contentsList="contentsList"--}}
{{--        :articlesList="articlesList"--}}
{{--        :productsList="articlesList"--}}
{{--        :agencesList="agencesList"--}}
{{--        :activitiesList="activitiesList"--}}
{{--        :teamsList="teamsList"--}}
{{--        :employeesList="employeesList"--}}
    ></router-view>
    <menu-bis></menu-bis>
{{--    <menu-footer></menu-footer>--}}
</v-app>

<script src="{{ asset('js/app.js') }}"></script>
{{--<script>--}}
{{--    import {mapState} from 'vuex'--}}

{{--    export default {--}}
{{--        beforeCreate() {--}}
{{--            this.$store.dispatch('loadJumbotronsList');--}}
{{--            this.$store.dispatch('loadContentsList');--}}
{{--            this.$store.dispatch('loadArticlesList');--}}
{{--            this.$store.dispatch('loadProductsList');--}}
{{--            this.$store.dispatch('loadAgencesList');--}}
{{--            this.$store.dispatch('loadActivitiesList');--}}
{{--            this.$store.dispatch('loadTeamsList');--}}
{{--            this.$store.dispatch('loadEmployeesList');--}}
{{--        },--}}
{{--        computed: {--}}
{{--            ...mapState([--}}
{{--                'jumbotronsList',--}}
{{--                'contentsList',--}}
{{--                'articlesList',--}}
{{--                'productsList',--}}
{{--                'agencesList',--}}
{{--                'activitiesList',--}}
{{--                'teamsList',--}}
{{--                'employeesList',--}}
{{--            ]),--}}
{{--        }--}}
{{--    }--}}
{{--</script>--}}
</body>

</html>


