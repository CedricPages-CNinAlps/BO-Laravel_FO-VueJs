<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Groupe MO</title>
    <link rel="icon" href="{{ URL::asset('Groupe-MO.ico') }}" type="image/x-icon"/>

    <!-- Fonts -->
{{--    <link rel="preconnect" href="https://fonts.gstatic.com">--}}
{{--    <link--}}
{{--        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"--}}
{{--        rel="stylesheet">--}}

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
    <router-view></router-view>
    <menu-bis></menu-bis>
</v-app>

<script src="{{ mix('js/app.js') }}"></script>
<script src="{{ mix('js/frontoffice.js') }}"></script>

<!-- Matomo -->
{{--<script>--}}
{{--    var _paq = window._paq = window._paq || [];--}}
{{--    <!-- CODE CNIL OBLIGATOIRE -->--}}
{{--    _paq.push([function() {--}}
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
{{--        this.setVisitorCookieTimeout( getOriginalVisitorCookieTimeout() );--}}
{{--    }]);--}}
{{--    <!-- FIN DU CODE CNIL -->--}}
{{--    /* tracker methods like "setCustomDimension" should be called before "trackPageView" */--}}
{{--    _paq.push(["setDocumentTitle", document.domain + "/" + document.title]);--}}
{{--    _paq.push(["setCookieDomain", "preprod.groupe-mo"]);--}}
{{--    (function() {--}}
{{--        var u="//preprod.groupe-mo/matomo/";--}}
{{--        var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];--}}
{{--        g.async=false; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);--}}
{{--    })();--}}
{{--</script>--}}
{{--<noscript><p><img src="//preprod.groupe-mo/matomo/matomo.php?idsite=1&amp;rec=1" style="border:0;" alt="" /></p></noscript>--}}
<!-- End Matomo Code -->

</body>
</html>


