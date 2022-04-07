<!DOCTYPE html>
{{--<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">--}}
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <meta name="title" content='Accueil Groupe MO'>
    <meta name="description" content='Bienvenue sur le site du Groupe MO, retouvez notre histoire, nos meilleurs produits et offres, notre actualité, nous agences sur la région Auvergne-Rhône-Aples et comment nous contacter pour prendre un café avec nous.'>
    <meta name="keywords" content='Accueil, Groupe MO, Agence CMO'>

    <link rel="icon" href="{{ URL::asset('Groupe-MO.ico') }}" type="image/x-icon"/>
    <!-- Fonts & Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

{{--    <style>--}}
{{--        @import url({{asset('css/Fira-Sans-Font.css')}});--}}

{{--        .myFont {--}}
{{--            font-family: 'Fira Sans', sans-serif !important;--}}
{{--        }--}}
{{--    </style>--}}
{{--    <script src="http://localhost:8098"></script>--}}
    <script type="text/javascript" src="https://cdn.jsdelivr.net/gh/AmauriC/tarteaucitron.js@1.3/tarteaucitron.js"></script>
    <script type="text/javascript">
        tarteaucitron.init({
            "privacyUrl": "/conditions-generales-utilisation", /* Privacy policy url */

            "hashtag": "#tarteaucitron", /* Open the panel with this hashtag */
            "cookieName": "tarteaucitron", /* Cookie name */

            "orientation": "middle", /* Banner position (top - bottom) */

            "groupServices": false, /* Group services by category */

            "showAlertSmall": true, /* Show the small banner on bottom right */
            "cookieslist": false, /* Show the cookie list */

            "closePopup": true, /* Show a close X on the banner */

            "showIcon": true, /* Show cookie icon to manage cookies */
            //"iconSrc": "", /* Optionnal: URL or base64 encoded image */
            "iconPosition": "BottomRight", /* BottomRight, BottomLeft, TopRight and TopLeft */

            "adblocker": true, /* Show a Warning if an adblocker is detected */

            "DenyAllCta" : true, /* Show the deny all button */
            "AcceptAllCta" : true, /* Show the accept all button when highPrivacy on */
            "highPrivacy": true, /* HIGHLY RECOMMANDED Disable auto consent */

            "handleBrowserDNTRequest": true, /* If Do Not Track == 1, disallow all */

            "removeCredit": false, /* Remove credit link */
            "moreInfoLink": true, /* Show more info link */

            "useExternalCss": false, /* If false, the tarteaucitron.css file will be loaded */
            "useExternalJs": false, /* If false, the tarteaucitron.js file will be loaded */

            //"cookieDomain": ".my-multisite-domaine.fr", /* Shared cookie for multisite */

            "readmoreLink": "", /* Change the default readmore link */

            "mandatory": true, /* Show a message about mandatory cookies */
        });
        (tarteaucitron.job = tarteaucitron.job || []).push('youtube');
        (tarteaucitron.job = tarteaucitron.job || []).push('dailymotion');
        // Matomo
        tarteaucitron.user.matomoId = 1;
        (tarteaucitron.job = tarteaucitron.job || []).push('matomo');
        // // Openstreetmap
        // (tarteaucitron.job = tarteaucitron.job || []).push('openstreetmap');
        // // Google Tag Manager
        // tarteaucitron.user.googletagmanagerId = 'GTM-XXXX';
        // (tarteaucitron.job = tarteaucitron.job || []).push('googletagmanager');
        // // CAPTACHA
        // tarteaucitron.user.mtcaptchaSitekey = 'SiteKey';
        // (tarteaucitron.job = tarteaucitron.job || []).push('mtcaptcha');
    </script>

</head>

<body class="myFont">

<div id="app"></div>
<script src="{{ mix('js/admin.js') }}"></script>

<!-- Matomo -->
<script>tarteaucitron.user.matomoHost = '//matomo.groupe-mo.fr/';</script>
{{--<noscript><p><img src="//matomo.groupe-mo.fr/matomo.php?idsite=1&amp;rec=1" style="border:0;" alt=""/></p></noscript>--}}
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
{{--        /* tracker methods like "setCustomDimension" should be called before "trackPageView" */--}}
{{--    _paq.push(["setDocumentTitle", document.domain + "/" + document.title]);--}}
{{--    // _paq.push(["setCookieDomain", "*.preprod.groupe-mo.fr"]);--}}
{{--    (function () {--}}
{{--        // var u = "//matomo.groupe-mo.fr/";--}}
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
