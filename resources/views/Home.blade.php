<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Groupe MO</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="https://unpkg.com/orejime@latest/dist/orejime.css" />
    <script src="http://127.0.0.1:8000/#//orejime@latest/dist/orejime.js"></script>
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
    <router-view></router-view>
    <menu-bis></menu-bis>
{{--    <menu-footer></menu-footer>--}}
</v-app>

<script src="{{ mix('js/app.js') }}"></script>

</body>

</html>


