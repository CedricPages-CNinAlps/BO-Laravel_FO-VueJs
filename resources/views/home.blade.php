<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
{{--    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">--}}
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=5, minimal-ui">

    {{--    <meta name="viewport" content="width=device-width, initial-scale=1">--}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- S2 : heure de chargement chiffrée, renvoyée par les formulaires de contact (délai minimal de remplissage) --}}
    <meta name="jeton-formulaire" content="{{ encrypt(now()->timestamp) }}">
    {{-- R1 : préprod et local (site privé) et adresses inconnues (R2) hors index. Avant, la condition sur APP_NAME
         était écrite avec des espaces insécables et n'était jamais vraie : la préprod n'a jamais eu de noindex. --}}
    @if($meta['noindex'])
        <meta name="robots" content="noindex">
    @endif
    {{-- P3 : méta de l'URL demandée (HomeController), pour les aperçus de lien et les moteurs sans JavaScript --}}
    <title>{{ $meta['title'] }}</title>
    <meta name="title" content="{{ $meta['title'] }}">
    <meta name="description" content="{{ $meta['description'] }}">
    <link rel="canonical" href="{{ $meta['url'] }}">
    <meta property="og:type" content="{{ $meta['type'] }}">
    @if($meta['publie'])
        <meta property="article:published_time" content="{{ $meta['publie'] }}">
    @endif
    <meta property="og:site_name" content="Groupe MO">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:title" content="{{ $meta['title'] }}">
    <meta property="og:description" content="{{ $meta['description'] }}">
    <meta property="og:url" content="{{ $meta['url'] }}">
    <meta property="og:image" content="{{ $meta['image'] }}">
    <meta name="twitter:card" content="summary_large_image">
    {{-- R11, R12 : données structurées ; JSON_HEX_TAG empêche un « </script> » saisi dans le BO de fermer la balise --}}
    @isset($donnees)
        <script @nonce type="application/ld+json">{!! json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    @endisset

    <link rel="icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}" type="image/x-icon"/>
    <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}"/>
    <link rel="apple-touch-icon" type="image/x-icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}"/>
    <link rel="icon" type="image/vnd.microsoft.icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}"/>

    <link rel="manifest" href="{{ URL::asset('/manifest.json') }}">
    <meta name="theme-color" content="#093551">
    <!-- Refonte-Design : le site public a sa propre feuille de style (resources/css/front.css, importée par front.js),
         sans Tailwind ni Bootstrap (réservés au back-office, resources/css/app.css). -->
    @vite(['resources/js/front.js'])
    {{-- Réglages de l'onglet « Charte graphique » du BO (App\Support\Design) : valeurs validées, aucune saisie libre. --}}
    {{-- Textes des pages saisis dans le BO (Refonte-BO, B2) ; @json échappe < > & ' " : rien ne sort de la balise. --}}
    <script @nonce>window.seoSite = @json(\App\Support\Seo::pages());</script>
    <script @nonce>window.textesSite = @json(\App\Support\Textes::tous());</script>
    <style id="reglages-design">{!! \App\Support\Design::css() !!}</style>

    {{--        <script type="text/javascript" src="https://cdn.jsdelivr.net/gh/AmauriC/tarteaucitron.js@1.3/tarteaucitron.js"></script>--}}
{{--    @if( config('app.name') !== 'Preprod Groupe MO')--}}
{{--    <script type="text/javascript"--}}
{{--            src="https://cdn.jsdelivr.net/gh/AmauriC/tarteaucitron.js@1.19.0/tarteaucitron.js"></script>--}}
    {{-- F2 : tarteaucitron servi par le site (copié par vite.config.mjs depuis node_modules), plus par un CDN --}}
    <script @nonce src="{{ asset('build/vendor/tarteaucitron/tarteaucitron.min.js') }}"></script>
    <link href="{{ asset('build/vendor/tarteaucitron/css/tarteaucitron.min.css') }}" rel="stylesheet">
    <script @nonce type="text/javascript">
        tarteaucitron.init({
            "privacyUrl": "/conditions-generales-utilisation", /* Privacy policy url */
            "bodyPosition": "bottom", /* or top to bring it as first element for accessibility */

            "hashtag": "#tarteaucitron", /* Open the panel with this hashtag */
            "cookieName": "tarteaucitron", /* Cookie name */

            "orientation": "bottom", /* Banner position (top - bottom) */

            "groupServices": false, /* Group services by category */
            "showDetailsOnClick": true, /* Click to expand the description */
            "serviceDefaultState": "wait", /* Default state (true - wait - false) */

            "showAlertSmall": false, /* Show the small banner on bottom right */
            "cookieslist": false, /* Show the cookie list */

            "closePopup": false, /* Show a close X on the banner */

            "showIcon": true, /* Show cookie icon to manage cookies */
            //"iconSrc": "", /* Optionnal: URL or base64 encoded image */
            "iconPosition": "BottomLeft", /* BottomRight, BottomLeft, TopRight and TopLeft */

            "adblocker": false, /* Show a Warning if an adblocker is detected */

            "DenyAllCta" : true, /* Show the deny all button */
            "AcceptAllCta" : true, /* Show the accept all button when highPrivacy on */
            "highPrivacy": true, /* HIGHLY RECOMMANDED Disable auto consent */
            "alwaysNeedConsent": false, /* Ask the consent for "Privacy by design" services */

            "handleBrowserDNTRequest": false, /* If Do Not Track == 1, disallow all */

            "removeCredit": false, /* Remove credit link */
            "moreInfoLink": true, /* Show more info link */

            "useExternalCss": false, /* If false, the tarteaucitron.css file will be loaded */
            "useExternalJs": false, /* If false, the tarteaucitron.js file will be loaded */

            //"cookieDomain": ".my-multisite-domaine.fr", /* Shared cookie for multisite */

            "readmoreLink": "", /* Change the default readmore link */

            "mandatory": true, /* Show a message about mandatory cookies */
            "mandatoryCta": true, /* Show the disabled accept button when mandatory on */

            //"customCloserId": "", /* Optional a11y: Custom element ID used to open the panel */

            "googleConsentMode": true, /* Enable Google Consent Mode v2 for Google ads and GA4 */

            "partnersList": false /* Show the number of partners on the popup/middle banner */
        });
        (tarteaucitron.job = tarteaucitron.job || []).push('calameo');
        (tarteaucitron.job = tarteaucitron.job || []).push('calameolibrary');
        (tarteaucitron.job = tarteaucitron.job || []).push('youtube');
        (tarteaucitron.job = tarteaucitron.job || []).push('dailymotion');
        @if( config('app.name') === 'Preprod Groupe MO')
        (tarteaucitron.job = tarteaucitron.job || []).push('facebook');
        <!-- Matomo -->
        tarteaucitron.user.matomoId = {{ (int) config('groupemo.matomo.id_preprod') }}; {{-- Réglages généraux du BO (B9) --}}
        (tarteaucitron.job = tarteaucitron.job || []).push('matomo');
        @endif
        @if( config('app.name') !== 'Preprod Groupe MO')
        <!-- Matomo -->
        tarteaucitron.user.matomoId = {{ (int) config('groupemo.matomo.id') }};
        (tarteaucitron.job = tarteaucitron.job || []).push('matomo');
        <!-- GOOGLE ANALYTICS -->
        tarteaucitron.user.gtagUa = '{{ config('groupemo.google_analytics') }}'; {{-- lettres, chiffres, tirets seulement (Reglages) --}}
        <!-- tarteaucitron.user.gtagCrossdomain = ['example.com', 'example2.com']; -->
        tarteaucitron.user.gtagMore = function () {
            dataLayer.push(arguments);
        };
        (tarteaucitron.job = tarteaucitron.job || []).push('gtag');
        @endif
    </script>
{{--    @endif--}}

</head>

<body>

{{-- R6 : texte de la page pour les robots qui n'exécutent pas le JavaScript (IA, aperçus) ; Vue le remplace au démarrage --}}
<div id="app">@include('seo.contenu')</div>

<!-- Matomo -->
{{--@if( config('app.name') !== 'Preprod Groupe MO')--}}
<script @nonce>tarteaucitron.user.matomoHost = '//matomo.groupe-mo.fr/';</script>
{{--@endif--}}

</body>
</html>
