<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="title" content="">
    <meta name="description" content="">
    <meta name="keywords" content="">


    <link rel="icon" href="{{ URL::asset('Groupe-MO.ico') }}" type="image/x-icon"/>

    <!-- Fonts & Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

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
</head>

<body>

{{--<v-app id="app">--}}
{{--    <menu-header></menu-header>--}}
{{--    <router-view></router-view>--}}
{{--    <menu-bis></menu-bis>--}}
{{--</v-app>--}}

<v-app id="app"></v-app>
<script src="{{ mix('js/admin.js') }}"></script>

{{--<script src="{{ mix('js/app.js') }}"></script>--}}
{{--<script src="{{ mix('js/frontoffice.js') }}"></script>--}}
{{--<script src="vue-matomo/dist/vue-matomo.js"></script>--}}

<!-- Matomo -->
{{--<script type="text/javascript">--}}
{{--    var _paq = window._paq = window._paq || [];--}}
{{--    <!-- CODE CNIL OBLIGATOIRE -->--}}
{{--    _paq.push([function () {--}}
{{--        var self = this;--}}

{{--        function getOriginalVisitorCookieTimeout() {--}}
{{--            var now = new Date(),--}}
{{--                nowTs = Math.round(now.getTime() / 1000),--}}
{{--                visitorInfo = self.getVisitorInfo();--}}
{{--            var createTs = parseInt(visitorInfo[2]);--}}
{{--            var cookieTimeout = 33696000; // 13 mois en secondes--}}
{{--            var originalTimeout = createTs + cookieTimeout - nowTs;--}}
{{--            return originalTimeout;--}}
{{--        }--}}

{{--        this.setVisitorCookieTimeout(getOriginalVisitorCookieTimeout());--}}
{{--    }]);--}}
{{--    <!-- FIN DU CODE CNIL -->--}}
{{--    --}}{{--    /* tracker methods like "setCustomDimension" should be called before "trackPageView" */--}}
{{--    _paq.push(["setDocumentTitle", document.domain + "/" + document.title]);--}}
{{--    _paq.push(["setCookieDomain", "preprod.groupe-mo.fr/*"]);--}}
{{--    (function () {--}}
{{--        var u = "//matomo.groupe-mo.fr/";--}}
{{--        var d = document, g = d.createElement('script'), s = d.getElementsByTagName('script')[0];--}}
{{--        g.type = 'text/javascript';--}}
{{--        g.async = true;--}}
{{--        g.src = u + 'matomo.js';--}}
{{--        s.parentNode.insertBefore(g, s);--}}
{{--    })();--}}
{{--</script>--}}
<!-- End Matomo Code -->

</body>
</html>


