<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>BO Groupe MO</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">
    <!-- Bootstrap core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">

    <!-- Styles -->
    <style>

        .text-center {
            text-align: center;
        }

        body {
            font-family: 'Nunito', sans-serif;
        }

        .logo-welcome{
            margin: 50px;
        }

        .button{
            margin: 20px;
        }
    </style>
</head>
<body class="text-center">

<main class="form-signin">
    @if (Route::has('login'))
            <img class="mb-6 logo-welcome" src="/assets/logos/Groupe_MO.png" alt="Logo du Groupe MO" height="250px" width="250px">
        <h1 class="h3 mb-3 fw-normal">Bienvenue sur le backoffice du Groupe MO</h1>
        <div class="form-floating">
            @auth
                <a href="{{ url('/bo-groupe-mo/dashboard') }}" class="button btn btn-primary btn-lg">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="button btn btn-primary btn-lg">Log in</a>

{{--                @if (Route::has('register'))--}}
{{--                    <a href="{{ route('register') }}" class="button btn btn-primary btn-lg">Register</a>--}}
{{--                @endif--}}
        </div>
    @endauth

    <p class="mt-5 mb-3 text-muted">Backoffice de gestion du site SPA du Groupe MO</p>
    @endif
</main>

<!-- Matomo -->
<script>
    var _paq = window._paq = window._paq || [];
    /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
    _paq.push(["setDocumentTitle", document.domain + "/" + document.title]);
    _paq.push(["setCookieDomain", "*.127.0.0.1"]);
    _paq.push(['trackPageView']);
    _paq.push(['enableLinkTracking']);
    (function() {
        var u="//localhost/matomo/";
        _paq.push(['setTrackerUrl', u+'matomo.php']);
        _paq.push(['setSiteId', '2']);
        var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
        g.async=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);
    })();
</script>
<noscript><p><img src="//localhost/matomo/matomo.php?idsite=2&amp;rec=1" style="border:0;" alt="" /></p></noscript>
<!-- End Matomo Code -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js"
        integrity="sha384-Atwg2Pkwv9vp0ygtn1JAojH0nYbwNJLPhwyoVbhoPwBhjQPR5VtM2+xf0Uwh9KtT"
        crossorigin="anonymous"></script>
</body>
</html>
