<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Backoffice Preprod Groupe MO') }}</title>
    {{--    Favicon--}}
    <link rel="icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}" type="image/x-icon"/>

    <!-- Styles -->
    <!-- Scripts -->
    @guest
    @endguest
    {{-- jQuery en script classique (bloquant) : les scripts en ligne des vues l'appellent dès le chargement, avant les modules de Vite. Même version que yarn.lock. --}}
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"
            integrity="sha384-UG8ao2jwOWB7/oDdObZc6ItJmwUkR/PfMyt9Qs5AwX7PsnYn1CRKCTWyncPTWvaS"
            crossorigin="anonymous"></script>
    @vite(['resources/css/app.css', 'resources/js/backoffice.js'])

    <style>
        .myFont {
            font-family: 'Fira Sans', sans-serif !important;
        }

        .headlogo {
            margin-right: 100px;
        }

        .headdeconnexion {
            margin-left: 100px;
        }

        .boGroupe {
            padding-right: 100px;
            padding-left: 100px;
        }

        .rapportGoogle {
            width: 1200px;
            height: 675px;
        }

        .vr {
            margin-top: 8px;
            margin-left: 4px;
            margin-right: 4px;
            border-left: 2px solid dimgrey;
            border-left: thick double lightgrey;
            height: 80px;
        }

        .vr2 {
            margin-top: 10px;
            border-left: 1px solid lightgrey;
            height: 22px;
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

        .btn {
            color: grey;
        }

        .btn:hover {
            color: #079e39;
        }

        .add {
            margin: 30px;
            color: white !important;
            text-transform: uppercase;
            font-weight: bold !important;
        }

        /*.intro {*/
        /*    padding-top: 30px;*/
        /*}*/

        ul {
            list-style-type: circle;
            /*margin-left: 20px;*/
        }

        blockquote {
            margin-left: 20px;
        }

        .attention:hover {
            border-color: red
        }

        .PositionNav {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .PositionNav2 {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 8px;
        }

        .menuPosition {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        //#navbarSupportedContent > ul > li:hover > a > svg:hover {
        //   fill: #079e39 !important;
        //}

        .Account:hover {
            background-color: #079e39;
            border-radius: 50% 20% / 10% 40%;
            color: white !important;
        }

        .Account2:hover {
            background-color: #FFD51A;
            border-radius: 50% 20% / 10% 40%;
            color: #079e39 !important;
        }

        .menuPosition2 {
            display: flex;
        }

        .deco {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none !important;
        }

        .deconnexion {
            color: gray;
            cursor: pointer;
            font-size: small;
            padding: 5px;
            text-align: center;
        }

        .deconnexion p {
            margin-bottom: unset !important;
        }

        .deconnexion:hover {
            background-color: #E63B11;
            border-radius: 50% 20% / 10% 40%;
            color: white !important;
        }

        @media (max-width: 1800px) {
            .boGroupe {
                padding-right: 20px;
                padding-left: 20px;
            }
        }

        @media (max-width: 990px) {
            .rapportGoogle {
                width: 600px;
                height: 338px;
            }

            a.nav-link svg, .nav-item svg, x-dropdown-link svg {
                display: none
            }

            .headlogo {
                margin-right: 20px;
            }

            .headdeconnexion {
                margin-left: 20px;
            }

            .boGroupe {
                padding-right: 20px;
                padding-left: 20px;
            }

            .PositionNav {
                align-items: unset;
            }

            .PositionNav2 {
                align-items: flex-start;
            }

            .menuPosition {
                flex-direction: row;
                flex-wrap: nowrap;
                align-items: center;
            }

            .menuPosition2 {
                margin-left: 5px
            }

            .nav-item {
                background-color: white !important
            }

            .vr {
                margin-left: 1px;
                border-left: 1px solid grey;
                border-left: thick double lightgrey;
                height: 0.5px;
                width: 150px;
            }

            .vr2 {
                margin-top: 10px;
                margin-left: 15px;
                margin-right: 15px;
                border-left: 1px solid lightgrey;
                height: 22px;
            }

            .deco {
                display: flex;
                flex-direction: column;
                margin-top: 10px;
            }

            .deconnexion {
                display: flex;
                font-size: initial;
            }

            .deconnexion p {
                margin-right: 5px !important;
            }
        }

        @media (max-width: 580px) {
            .rapportGoogle {
                width: 380px;
                height: 241px;
            }
        }

    </style>
</head>
{{--<body class="font-sans antialiased">--}}
<body>
<div class="min-h-screen myFont">
    @include('layouts.navigation')

    <!-- Page Heading -->
    <header class="bg-gray-100 shadow py-3">
        <div style="display: unset">
            <!-- Navigation Links -->
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container-fluid" style="justify-content: center">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav mx-auto me-auto mb-2 mb-lg-0"
                            style="flex-wrap: wrap; justify-content: center">
                            <!-- Nav FrontOffice -->
                            <li class="nav-item bg-lg PositionNav">
                                @if( config('app.name') === 'Preprod Groupe MO')
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href={{ config('app.url') }}
                                       target="_blank">
                                        @else
                                            <a class="nav-link menuPosition" aria-current="page"
                                               href="https://www.groupe-mo.fr/"
                                               target="_blank">
                                                @endif
                                                <div style="height: 48px; width: 48px">@svg('images/pictos/web.svg',
                                                    '')
                                                </div>
                                                <div class="Account" style="padding: 4px">{{ __('Site') }}</div>
                                            </a>
                            </li>

                            @if(Auth::user()->role === config('groupemo.roles.super') || Auth::user()->role === config('groupemo.roles.admin'))
                                <div class="vr"></div>

                                <!-- Nav Users -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('users-manage') }}">
                                        @svg('images/pictos/user-manage.svg', '')
                                        <div class="Account" id="userAccount"
                                             style="padding: 4px">{{ __('Users') }}</div>
                                    </a>
                                </li>
                            @endif

                            <div class="vr"></div>

                            @if(Auth::user()->role !== config('groupemo.roles.rh'))
                                @if(Auth::user()->role !== config('groupemo.roles.commerce'))
                                    @if(Auth::user()->role !== config('groupemo.roles.reader'))
                                        <!-- Nav Images -->
{{--                                        <li class="nav-item bg-lg PositionNav">--}}
{{--                                            <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                               href="{{ route('pictures.index') }}">--}}
{{--                                                @svg('images/pictos/images-manage.svg', '')--}}
{{--                                                <div class="Account" style="padding: 4px">{{ __('Images') }}</div>--}}
{{--                                            </a>--}}
{{--                                        </li>--}}

                                        <!-- Nav Videos -->
{{--                                        <li class="nav-item bg-lg PositionNav">--}}
{{--                                            <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                               href="{{ route('videos.index') }}">--}}
{{--                                                @svg('images/pictos/videos-manage.svg', '')--}}
{{--                                                <div class="Account" style="padding: 4px">{{ __('Videos') }}</div>--}}
{{--                                            </a>--}}
{{--                                        </li>--}}

                                        <li class="nav-item bg-lg dropdown show">
                                            <a class="btn btn-none dropdown-toggle menuPosition"
                                               href="#"
                                               role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true"
                                               aria-expanded="false">
                                                @svg('images/pictos/medias.svg', '')
                                                <div class="Account"
                                                     style="padding: 4px; color: gray;">{{ __('Médias') }}</div>
                                            </a>

                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                <a class="dropdown-item" style="color: gray;"
                                                   href="{{ route('pictures.index') }}">Images</a>
                                                <a class="dropdown-item" style="color: gray;"
                                                   href="{{ route('videos.index') }}">Vidéos</a>
                                            </div>
                                        </li>

                                        <div class="vr"></div>
                                    @endif
                                @endif

                                <!-- Nav Homepage -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('homepage-manage') }}">
                                        @svg('images/pictos/home-svgrepo-com.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Accueil') }}</div>
                                    </a>
                                </li>

                                @if(Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <!-- Nav Jumbotrons -->
                                    <li class="nav-item bg-lg PositionNav">
                                        <a class="nav-link menuPosition" aria-current="page"
                                           href="{{ route('jumbotrons-manage') }}">
                                            @svg('images/pictos/jumbotrons-manage.svg', '')
                                            <div class="Account" style="padding: 4px">{{ __('Jumbotrons') }}</div>
                                        </a>
                                    </li>

                                    <!-- Nav Contenus -->
                                    <li class="nav-item bg-lg PositionNav">
                                        <a class="nav-link menuPosition" aria-current="page"
                                           href="{{ route('contents-manage') }}">
                                            @svg('images/pictos/contents-manage.svg', '')
                                            <div class="Account" style="padding: 4px">{{ __('Contenus') }}</div>
                                        </a>
                                    </li>
                                @endif

                                <!-- Nav Pillars / Nos piliers -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('pillars-manage') }}">
                                        @svg('images/pictos/pillars-manage.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Nos piliers') }}</div>
                                    </a>
                                </li>

                                <!-- Nav Activity / Nos services -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('activity-manage') }}">
                                        @svg('images/pictos/activities-manage.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Nos services') }}</div>
                                    </a>
                                </li>

                                <!-- Nav Articles -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('posts-manage') }}">
                                        @svg('images/pictos/articles-manage.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Articles') }}</div>
                                    </a>
                                </li>

                                <!-- Nav Brands -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('brands-manage') }}">
                                        @svg('images/pictos/brands-manage.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Marques') }}</div>
                                    </a>
                                </li>

                                <!-- Nav Products -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('products-manage') }}">
                                        @svg('images/pictos/products-manage.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Produits') }}</div>
                                    </a>
                                </li>

                                <!-- Nav Agencies -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('agence-manage') }}">
                                        @svg('images/pictos/agencies-manage.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Agences') }}</div>
                                    </a>
                                </li>

                                <!-- Nav Chantiers -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('chantiers-manage') }}">
                                        @svg('images/pictos/construction-sites-manage.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Chantiers') }}</div>
                                    </a>
                                </li>

                                <li class="nav-item bg-lg dropdown show">
                                    <a class="btn btn-none dropdown-toggle menuPosition"
                                       href="{{ route('teams-manage') }}"
                                       role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true"
                                       aria-expanded="false">
                                        @svg('images/pictos/teams-manage.svg', '')
                                        <div class="Account"
                                             style="padding: 4px; color: gray;">{{ __('Equipes') }}</div>
                                    </a>

                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                        <a class="dropdown-item" style="color: gray;"
                                           href="{{ route('teams-manage') }}">Equipes</a>
                                        <a class="dropdown-item" style="color: gray;"
                                           href="{{ route('employees-manage') }}">Employés</a>
                                        <a class="dropdown-item" style="color: gray;" href="{{ route('jobs-manage') }}">Offres
                                            de job</a>
                                    </div>
                                </li>
                            @endif

                            @if(Auth::user()->role === config('groupemo.roles.rh'))
                                <!-- Nav Images -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('pictures.index') }}">
                                        @svg('images/pictos/images-manage.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Images') }}</div>
                                    </a>
                                </li>

                                <div class="vr"></div>

                                <!-- Nav Teams -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('teams-manage') }}">
                                        @svg('images/pictos/teams-manage.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Equipes') }}</div>
                                    </a>
                                </li>

                                <!-- Nav Employees -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('employees-manage') }}">
                                        @svg('images/pictos/employee.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Salariés') }}</div>
                                    </a>
                                </li>

                                <!-- Nav Jobs -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('jobs-manage') }}">
                                        @svg('images/pictos/jobs.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Jobs') }}</div>
                                    </a>
                                </li>

                                <div class="vr"></div>

                                <!-- Nav Archive Mail Formulaire de Contacts -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('archives-manage') }}">
                                        @svg('images/pictos/archive.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Archives') }}</div>
                                    </a>
                                </li>
                            @endif

                            @if(Auth::user()->role === config('groupemo.roles.super') || Auth::user()->role === config('groupemo.roles.admin') || Auth::user()->role === config('groupemo.roles.commerce'))
                                <div class="vr"></div>

                                <!-- Nav Affirmations Contacts -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('servicescontacts-manage') }}">
                                        @svg('images/pictos/affirmation.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Contact') }}</div>
                                    </a>
                                </li>

                                <!-- Nav Archive Mail Formulaire de Contacts -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('archives-manage') }}">
                                        @svg('images/pictos/archive.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Archives') }}</div>
                                    </a>
                                </li>
                            @endif

                            @if(Auth::user()->role === config('groupemo.roles.super') || Auth::user()->role === config('groupemo.roles.admin'))
                                <div class="vr"></div>

                                <!-- Nav Header -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('header-manage') }}">
                                        @svg('images/pictos/header-manage.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Header') }}</div>
                                    </a>
                                </li>

                                <!-- Nav Footer -->
                                <li class="nav-item bg-lg PositionNav">
                                    <a class="nav-link menuPosition" aria-current="page"
                                       href="{{ route('footer-manage') }}">
                                        @svg('images/pictos/footer-manage.svg', '')
                                        <div class="Account" style="padding: 4px">{{ __('Footer') }}</div>
                                    </a>
                                </li>
                            @endif

                            <div class="vr"></div>

                            <!-- Nav Gestion User -->
                            <li class="nav-item bg-lg PositionNav2">
                                @svg('images/pictos/user-settings.svg', '')
                                <div class="menuPosition2">
                                    <a class="nav-link Account2" aria-current="page" style="height: 32px"
                                       href="{{ route('edit-my-information', Auth::user()->id) }}">
                                        Compte
                                    </a>
                                    <div class="vr2"></div>
                                    <a class="nav-link Account2" aria-current="page" style="height: 32px"
                                       href="{{ route('changePassword') }}">
                                        Sécurité
                                    </a>
                                </div>
                            </li>

                            {{--                                <li class="nav-item bg-lg">--}}
                            {{--                                    <!-- Authentication -->--}}
                            {{--                                    <form method="POST" action="{{ route('logout') }}">--}}
                            {{--                                        @csrf--}}
                            {{--                                        <a class="deco" :href="route('logout')"--}}
                            {{--                                           onclick="event.preventDefault();--}}
                            {{--                                                             this.closest('form').submit();">--}}
                            {{--                                            @svg('images/pictos/exit-to-app.svg', '')--}}
                            {{--                                            <div class="deconnexion">--}}
                            {{--                                                <p id="user">{{ Auth::user()->name }}</p>--}}
                            {{--                                                {{ __('Déconnexion') }}--}}
                            {{--                                            </div>--}}
                            {{--                                        </a>--}}
                            {{--                                    </form>--}}
                            {{--                                </li>--}}
                        </ul>
                    </div>
                </div>
            </nav>

            {{--            </div>--}}
        </div>

        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="row" style="align-items: center !important;">
                <div class="feature col" style="display: flex;justify-content: flex-start;">
                    {{ $header }}
                </div>
                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.rh'))
                    <div class="feature col" style="display: flex;justify-content: flex-end;">
                        <div class="row" style="align-items: center !important;">
                            <div class="feature col" style="display: flex;justify-content: flex-end;">
                                <p style="padding-top: 12px"><i>Statistiques du site :</i></p>
                            </div>
                            <div class="feature col"
                                 style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <a href="https://matomo.groupe-mo.fr/" class="icon-link" target="_blank"
                                   style="margin-bottom: 5px">
                                    <button type="button" class="btn btn-sm btn-outline-info">
                                        @svg('images/pictos/matomo.svg', '')
                                    </button>
                                </a>
                                @if(Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <a href="https://login.qr-code-generator.com/?lang=fr" class="icon-link"
                                       target="_blank">
                                        <button type="button" class="btn btn-sm btn-outline-info">
                                            @svg('images/pictos/qr-code-generator.svg', '')
                                        </button>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </header>

    <!-- Page Content -->
    <main>
        <div class="py-4">
            <section class="text-center">
                {{-- B4 : erreurs de validation du BO (les pages d'images ont déjà leur propre bloc) --}}
                @if ($errors->any() && ! request()->routeIs('pictures.*'))
                    <div class="alert alert-danger container text-left" role="alert">
                        <strong>L'enregistrement n'a pas été fait :</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                {{ $slot }}
            </section>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
        crossorigin="anonymous"></script>

</body>
</html>
{{--<script src="https://cdn.tiny.cloud/1/xacentpr7k6ibg5v0stj7fgxd40v486a7llnrwbknp63fefz/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>--}}
{{--<script src="https://cdn.tiny.cloud/1/xacentpr7k6ibg5v0stj7fgxd40v486a7llnrwbknp63fefz/tinymce/6/tinymce.min.js" referrerpolicy="origin">--}}
{{--    // let scriptLoader = new tinymce.dom.ScriptLoader();--}}
{{--    // scriptLoader.load('/js/tarteaucitron/tarteaucitron.js');--}}
{{--    // scriptLoader.loadQueue(function () {--}}
{{--    //     alert('All scripts are now loaded.');--}}
{{--    // });--}}
{{--</script>--}}
<script src="https://cdn.jsdelivr.net/npm/tinymce@7.3.0/tinymce.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tinymce@7.3.0/skins/ui/oxide/content.min.css">
{{--<script src="https://scribens.fr/API/tinymce.plugin.js"></script>--}}

<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
<script src="/js/editor.js"></script>

