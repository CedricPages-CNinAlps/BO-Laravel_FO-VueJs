<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="robots" content="noindex">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Backoffice Groupe MO') }}</title>
        <link rel="icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}" type="image/x-icon"/>

        <!-- Styles -->
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">
        <style>
            .myFont {
                font-family: 'Fira Sans', sans-serif !important;
            }
        </style>
    </head>
    <body class="myFont">
        <div class="font-sans text-gray-900 antialiased">
            {{ $slot }}
        </div>
    </body>
</html>

