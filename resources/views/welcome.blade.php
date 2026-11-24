<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>BO Groupe Démo</title>
    <link rel="icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}" type="image/x-icon"/>
    <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}"/>
    <link rel="apple-touch-icon" type="image/x-icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}"/>
    <link rel="icon" type="image/vnd.microsoft.icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}"/>

    <!-- Styles -->
    {{--    <link rel="stylesheet" href="{{ mix('css/app.css') }}">--}}

    <style>
        .myFont {
            font-family: 'Fira Sans', sans-serif !important;
        }

        .text-center {
            text-align: center;
        }

        body {
            font-family: 'Nunito', sans-serif;
        }

        .logo-welcome {
            margin: 50px;
        }

        .button-login {
            margin: 20px;
            color: white !important;
            font-weight: bold !important;
            background-color: #079e39 !important;
        }

        .button-dashboard {
            margin: 20px;
            color: white;
            font-weight: bold;
            background-color: #079e39;
            padding: 10px;
            border-radius: 5px;
        }

        .button-dashboard:hover {
            background-color: lightgray;
            color: white;
        }
    </style>

    @if( config('app.name') !== 'Preprod Groupe MO')
        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-LTRYW8KLG5"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', 'G-LTRYW8KLG5');
        </script>
    @endif

</head>
<body class="text-center myFont">

<main class="form-signin">
    @if (Route::has('login'))
        <img class="mb-6 logo-welcome" src="/assets/logos/logo-groupe.svg" alt="Logo du Groupe Démo" height="250px"
             width="250px">
        <h1 class="h3 mb-3 fw-normal">Bienvenue sur le backoffice du Groupe Démo</h1>
        <div class="form-floating">
            @auth
                <a href="{{ url('/bo-groupe-mo/dashboard') }}" class="btn button-dashboard">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="button-login btn">Log in</a>

                {{-- @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="button btn btn-primary btn-lg">Register</a>
                @endif --}}
            @endauth
        </div>

        <p class="mt-10 mb-3 pt-5 text-muted">Backoffice de gestion du site SPA du Groupe Démo</p>
    @endif
</main>

</body>
</html>
