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
    <script src="{{ mix('js/backoffice.js') }}"></script>
    @stack('js')

    <style>
        .vr {
            margin-left: 10px;
            border-left: 1px solid grey;
            border-left: thick double lightgrey;
            height: 80px;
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

        @media (max-width: 990px) {
            a.nav-link svg {
                display: none
            }

            .nav-item {
                background-color: white !important
            }

            .vr{
                margin-left: 1px;
                border-left: 1px solid grey;
                border-left: thick double lightgrey;
                height: 0.5px;
                width: 150px;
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

{{--<script src="//cloud.tinymce.com/stable/tinymce.min.js"></script>--}}
{{--<script src="https://cdn.tiny.cloud/1/xacentpr7k6ibg5v0stj7fgxd40v486a7llnrwbknp63fefz/tinymce/4.9.11-104/tinymce.min.js"></script>--}}
<script src="https://cdn.tiny.cloud/1/xacentpr7k6ibg5v0stj7fgxd40v486a7llnrwbknp63fefz/tinymce/5/tinymce.min.js"></script>
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
{{--<script src="/js/tinymce/tinymce.js"></script>--}}
{{--<script src="/js/tinymce/axios.js"></script>--}}
<script src="/js/editor.js"></script>


<!-- Matomo -->
<script type="text/javascript">
    var _paq = window._paq = window._paq || [];
    <!-- CODE CNIL OBLIGATOIRE -->
    _paq.push([function () {
        var self = this;

        function getOriginalVisitorCookieTimeout() {
            var now = new Date(),
                nowTs = Math.round(now.getTime() / 1000),
                visitorInfo = self.getVisitorInfo();
            var createTs = parseInt(visitorInfo[2]);
            var cookieTimeout = 33696000; // 13 mois en secondes
            var originalTimeout = createTs + cookieTimeout - nowTs;
            return originalTimeout;
        }

        this.setVisitorCookieTimeout(getOriginalVisitorCookieTimeout());
    }]);
    <!-- FIN DU CODE CNIL -->
    /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
    _paq.push(["setDocumentTitle", "/" + document.title]);
    _paq.push(["setCookieDomain", "*.preprod.groupe-mo.fr/*"]);
    _paq.push(["setDoNotTrack", true]);
    _paq.push(['trackPageView']);
    _paq.push(['enableLinkTracking']);
    (function () {
        var u = "//matomo.groupe-mo.fr/";
        _paq.push(['setTrackerUrl', u + 'matomo.php']);
        _paq.push(['setSiteId', '1']);
        var d = document, g = d.createElement('script'), s = d.getElementsByTagName('script')[0];
        g.type='text/javascript';
        g.async = true;
        g.src = u + 'matomo.js';
        s.parentNode.insertBefore(g, s);
    })();
</script>
<noscript><p><img src="//matomo.groupe-mo.fr/matomo.php?idsite=1&amp;rec=1" style="border:0;" alt=""/></p></noscript>
<!-- End Matomo Code -->
