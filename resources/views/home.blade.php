<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
{{--    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">--}}
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=5, minimal-ui">

    {{--    <meta name="viewport" content="width=device-width, initial-scale=1">--}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- S2 : heure de chargement chiffrée, renvoyée par les formulaires de contact (délai minimal de remplissage) --}}
    <meta name="jeton-formulaire" content="{{ encrypt(now()->timestamp) }}">
    @if( config('app.name') === 'Preprod Groupe MO')
        <meta name="robots" content="noindex">
    @endif
    {{-- P3 : méta de l'URL demandée (HomeController), pour les aperçus de lien et les moteurs sans JavaScript --}}
    <title>{{ $meta['title'] }}</title>
    <meta name="title" content="{{ $meta['title'] }}">
    <meta name="description" content="{{ $meta['description'] }}">
    <link rel="canonical" href="{{ $meta['url'] }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Groupe MO">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:title" content="{{ $meta['title'] }}">
    <meta property="og:description" content="{{ $meta['description'] }}">
    <meta property="og:url" content="{{ $meta['url'] }}">
    @if($meta['image'])
        <meta property="og:image" content="{{ $meta['image'] }}">
    @endif
    <meta name="twitter:card" content="{{ $meta['image'] ? 'summary_large_image' : 'summary' }}">
    <meta name="keywords"
          content='Accueil, Groupe MO, Agence CMO, Agence DMO, Groupe-MO, Agence-CMO, Agence-DMO, CMO, DMO, Groupe MO Saint-Egrève 38120, Groupe-MO Saint-Egrève 38120, Agence CMO Saint-Egrève 38120, Agence DMO Chambéry 73000, CMO Saint-Egrève 38120, DMO Chambéry 73000'>

    <link rel="icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}" type="image/x-icon"/>
    <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}"/>
    <link rel="apple-touch-icon" type="image/x-icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}"/>
    <link rel="icon" type="image/vnd.microsoft.icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}"/>

    <link rel="manifest" href="{{ URL::asset('/manifest.json') }}">
    <meta name="theme-color" content="#15132e">
    <!-- Refonte-Design : le site public a sa propre feuille de style (resources/css/front.css, importée par front.js),
         sans Tailwind ni Bootstrap (réservés au back-office, resources/css/app.css). -->
    @vite(['resources/js/front.js'])
    {{-- Réglages de l'onglet « Charte graphique » du BO (App\Support\Design) : valeurs validées, aucune saisie libre. --}}
    {{-- Textes des pages saisis dans le BO (Refonte-BO, B2) ; @json échappe < > & ' " : rien ne sort de la balise. --}}
    <script>window.seoSite = @json(\App\Support\Seo::pages());</script>
    <script>window.textesSite = @json(\App\Support\Textes::tous());</script>
    <style id="reglages-design">{!! \App\Support\Design::css() !!}</style>

    {{--        <script type="text/javascript" src="https://cdn.jsdelivr.net/gh/AmauriC/tarteaucitron.js@1.3/tarteaucitron.js"></script>--}}
{{--    @if( config('app.name') !== 'Preprod Groupe MO')--}}
{{--    <script type="text/javascript"--}}
{{--            src="https://cdn.jsdelivr.net/gh/AmauriC/tarteaucitron.js@1.19.0/tarteaucitron.js"></script>--}}
    <script src="
https://cdn.jsdelivr.net/npm/tarteaucitronjs@1.19.0/tarteaucitron.min.js
"></script>
    <link href="
https://cdn.jsdelivr.net/npm/tarteaucitronjs@1.19.0/css/tarteaucitron.min.css
" rel="stylesheet">
    <script type="text/javascript">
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
        @if( config('app.name') === 'Preprod Groupe MO')
        (tarteaucitron.job = tarteaucitron.job || []).push('facebook');
        <!-- Matomo -->
        tarteaucitron.user.matomoId = {{ (int) config('groupemo.matomo.id_preprod') }}; {{-- Réglages généraux du BO (B9) --}}
        (tarteaucitron.job = tarteaucitron.job || []).push('matomo');
        @endif
        @if( config('app.name') !== 'Preprod Groupe MO')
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

    @if( config('app.name') === 'Preprod Groupe MO')
        <script src="http://localhost:8098"></script>
    @endif
</head>

<body>

<div id="app"></div>

<!-- Matomo -->
{{--@if( config('app.name') !== 'Preprod Groupe MO')--}}
<script>tarteaucitron.user.matomoHost = '//matomo.groupe-mo.fr/';</script>
{{--@endif--}}

</body>
</html>
