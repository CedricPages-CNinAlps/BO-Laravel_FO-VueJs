<!DOCTYPE html>
{{--<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">--}}
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if( config('app.name') === 'Preprod Groupe MO')
        <meta name="robots" content="noindex">
    @endif
    <meta name="title" content='Accueil Groupe MO'>
    <meta name="description" content='Bienvenue sur le site du Groupe MO, retrouver notre histoire, nos meilleurs produits et offres, notre actualité, nous agences sur la région Auvergne-Rhône-Alpes et comment nous contacter pour prendre un café avec nous.'>
    <meta name="keywords" content='Accueil, Groupe MO, Agence CMO'>

    <link rel="icon" href="{{ URL::asset('Groupe-MO.ico') }}" type="image/x-icon"/>
    <!-- Fonts & Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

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

            "readmoreLink": "", /* Change the default readmore link */

            "mandatory": true, /* Show a message about mandatory cookies */
        });
        (tarteaucitron.job = tarteaucitron.job || []).push('youtube');
        (tarteaucitron.job = tarteaucitron.job || []).push('dailymotion');
        // Matomo
        tarteaucitron.user.matomoId = 3;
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

<body>

<div id="app"></div>
<script src="{{ mix('js/admin.js') }}"></script>

<!-- Matomo -->
<script>tarteaucitron.user.matomoHost = '//matomo.groupe-mo.fr/';</script>

</body>
</html>
