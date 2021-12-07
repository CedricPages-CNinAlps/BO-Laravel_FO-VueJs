<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Backoffice Groupe MO') }}</title>

    <!-- Fonts -->
    <link rel="icon" href="{{ URL::asset('Groupe-MO.ico') }}" type="image/x-icon"/>
{{--        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">--}}

<!-- Bootstrap core CSS -->
{{--    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">--}}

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

            .nav-item{
                background-color:white !important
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

{{--        <!-- Matomo -->--}}
{{--        <script>--}}
{{--            var _paq = window._paq = window._paq || [];--}}
{{--            /* tracker methods like "setCustomDimension" should be called before "trackPageView" */--}}
{{--            _paq.push(["setDocumentTitle", document.domain + "/" + document.title]);--}}
{{--            _paq.push(['trackPageView']);--}}
{{--            _paq.push(['enableLinkTracking']);--}}
{{--            (function() {--}}
{{--                var u="//localhost/matomo/";--}}
{{--                _paq.push(['setTrackerUrl', u+'matomo.php']);--}}
{{--                _paq.push(['setSiteId', '2']);--}}
{{--                var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];--}}
{{--                g.async=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);--}}
{{--            })();--}}
{{--        </script>--}}
{{--        <noscript><p><img src="//localhost/matomo/matomo.php?idsite=2&amp;rec=1" style="border:0;" alt="" /></p></noscript>--}}
{{--        <!-- End Matomo Code -->--}}

{{--<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>--}}
{{--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>--}}

</body>
</html>
{{--<script>--}}
{{--    import Selectable from "/js/app";--}}

{{--    export default {--}}
{{--        components: {Selectable}--}}
{{--    }--}}
{{--</script>--}}
