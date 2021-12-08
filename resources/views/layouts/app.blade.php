<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Backoffice Groupe MO') }}</title>
    {{--    Favicon--}}
    <link rel="icon" href="{{ URL::asset('Groupe-MO.ico') }}" type="image/x-icon"/>

    <!-- Styles -->
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">

    <!-- Scripts -->
    @guest
    @endguest
    <script src="{{ mix('js/app.js') }}"></script>
    @stack('js')

    <style>
        .vr {
            margin-left: 10px;
            border-left: 1px solid lightgrey;
            /*border-left: thick double lightgrey;*/
            height: 64px;
        }

        .table-manage {
            overflow-x: auto;
        }

        th {
            text-transform: uppercase;
        }

        .comeback {
            margin: 20px;
            color: white !important;
            text-transform: uppercase;
            font-weight: bold !important;
        }

        .caution {
            color: red;
            margin-top: 30px;
            margin-bottom: 10px;
        }

        .up {
            border: solid 0.5px lightgray;
            padding: 10px;
        }

        .validation {
            color: green;
            margin-bottom: 10px;
        }


        .add {
            margin: 30px;
            color: white !important;
            text-transform: uppercase;
            font-weight: bold !important;
        }

        .intro {
            padding-top: 30px;
        }

        ul {
            list-style-type: circle;
            margin-left: 20px;
        }

        blockquote {
            margin-left: 20px;
        }

        .attention:hover {
            border-color: red
        }

        @media (max-width: 1315px) {
            a.nav-link svg {
                display: none
            }

            .nav-item {
                background-color: white !important
            }
        }

    </style>
</head>
<body class="font-sans antialiased">
<div class="min-h-screen">
@include('layouts.navigation')

<!-- Page Heading -->
    <header class="bg-gray-100 shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 mt-10">
            {{ $header }}
        </div>
    </header>

    <!-- Page Content -->
    <main>
        <div class="py-12">
            <section class="text-center container">
                {{ $slot }}
            </section>
        </div>
    </main>
</div>

</body>
</html>
{{--<script>--}}
{{--    import Selectable from "/js/app";--}}

{{--    export default {--}}
{{--        components: {Selectable}--}}
{{--    }--}}
{{--</script>--}}
