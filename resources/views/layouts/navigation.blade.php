<div x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="flex mx-auto px-2 sm:px-4 lg:px-6 bg-white" style="max-width: fit-content !important;">
        <!-- Logo -->
        <div class="flex items-center headlogo">
            <a href="{{ route('dashboard') }}">
                <x-application-logo-2 class="block h-10 w-auto fill-current text-gray-600"/>
            </a>
        </div>
        <div class="text-center pb-4">
            <h1 class="h1 align-center mt-3">
                {{ __('Backoffice Groupe MO') }}
            </h1>
            @if( config('app.name') === 'Preprod Groupe MO')
                <div style="color: red; border: dashed red; font-weight: bold">PREPRODUCTION</div><br>
            @endif
            Utilisateur : {{ Auth::user()->name }} -
            @switch(Auth::user()->role)
                @case(env('USER_SUPER'))
                Super administrateur
                <div style="color: #079e39; font-size: smaller; font-weight: bold">Tous les droits sans restriction
                </div>
                @break
                @case(env('USER_ADMIN'))
                Administrateur
                <div style="color: #FFD51A; font-size: smaller; font-weight: bold">Tous les droits, unique restriction
                    sur la gestion des administrateurs existants
                </div>
                @break
                @case(env('USER_EDITOR'))
                Editeur
                <div style="color: #DC9F2A; font-size: smaller; font-weight: bold">Droit uniquement d'écriture</div>
                @break
                @case(env('USER_READER'))
                Lecteur
                <div style="color: #E63B11; font-size: smaller; font-weight: bold">Droit uniquement de consultation
                </div>
                @break
                @case(env('USER_COMMERCE'))
                Commercial
                <div style="color: #E63B11; font-size: smaller; font-weight: bold">Droit uniquement de consultation
                </div>
                @break
            @endswitch
        </div>
        <div class="flex items-center headdeconnexion">
            <!-- Authentication -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="deco" :href="route('logout')"
                   onclick="event.preventDefault();
                                                             this.closest('form').submit();">
                    @svg('images/pictos/exit-to-app.svg', '')
                    <div class="deconnexion">
                        <p id="user">{{ Auth::user()->name }}</p>
                        {{ __('Déconnexion') }}
                    </div>
                </a>
            </form>
        </div>

{{--        <div class="flex justify-between h-14 bg-white">--}}
{{--            <div class="flex">--}}
{{--                <!-- Logo -->--}}
{{--                <div class="flex-shrink-0 flex items-center">--}}
{{--                    <a href="{{ route('dashboard') }}">--}}
{{--                        <x-application-logo-2 class="block h-10 w-auto fill-current text-gray-600"/>--}}
{{--                    </a>--}}
{{--                </div>--}}

{{--                <!-- Navigation Links -->--}}
{{--                <nav class="navbar navbar-expand-lg navbar-light my-9 bg-white">--}}
{{--                    <div class="container-fluid">--}}
{{--                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"--}}
{{--                                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"--}}
{{--                                aria-expanded="false" aria-label="toggle navigation">--}}
{{--                            <span class="navbar-toggler-icon"></span>--}}
{{--                        </button>--}}

{{--                        <div class="collapse navbar-collapse" id="navbarSupportedContent">--}}
{{--                            <ul class="navbar-nav me-auto mb-2 mb-lg-0" style="flex-wrap: wrap; justify-content: center">--}}
{{--                                <!-- Nav FrontOffice -->--}}
{{--                                <li class="nav-item bg-lg PositionNav">--}}
{{--                                    <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                       href="https://preprod.groupe-mo.fr/"--}}
{{--                                       target="_blank">--}}
{{--                                        <div style="height: 48px; width: 48px">@svg('images/pictos/web.svg', '')</div>--}}
{{--                                        <div class="Account" style="padding: 4px">{{ __('Site') }}</div>--}}
{{--                                    </a>--}}
{{--                                </li>--}}

{{--                                @if(Auth::user()->role === env('USER_SUPER') || Auth::user()->role === env('USER_ADMIN'))--}}
{{--                                    <div class="vr"></div>--}}

{{--                                    <!-- Nav Users -->--}}
{{--                                    <li class="nav-item bg-lg PositionNav">--}}
{{--                                        <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                           href="{{ route('users-manage') }}">--}}
{{--                                            @svg('images/pictos/user-manage.svg', '')--}}
{{--                                            <div class="Account" style="padding: 4px">{{ __('Users') }}</div>--}}
{{--                                        </a>--}}
{{--                                    </li>--}}
{{--                                @endif--}}

{{--                                <div class="vr"></div>--}}

{{--                                @if(Auth::user()->role !== env('USER_COMMERCE'))--}}
{{--                                    @if(Auth::user()->role !== env('USER_READER'))--}}
{{--                                    <!-- Nav Images -->--}}
{{--                                        <li class="nav-item bg-lg PositionNav">--}}
{{--                                            <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                               href="{{ route('pictures.index') }}">--}}
{{--                                                @svg('images/pictos/images-manage.svg', '')--}}
{{--                                                <div class="Account" style="padding: 4px">{{ __('Images') }}</div>--}}
{{--                                            </a>--}}
{{--                                        </li>--}}

{{--                                        <!-- Nav Videos -->--}}
{{--                                        <li class="nav-item bg-lg PositionNav">--}}
{{--                                            <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                               href="{{ route('videos.index') }}">--}}
{{--                                                @svg('images/pictos/videos-manage.svg', '')--}}
{{--                                                <div class="Account" style="padding: 4px">{{ __('Videos') }}</div>--}}
{{--                                            </a>--}}
{{--                                        </li>--}}

{{--                                        <div class="vr"></div>--}}
{{--                                    @endif--}}
{{--                                @endif--}}

{{--                            <!-- Nav Homepage -->--}}
{{--                                <li class="nav-item bg-lg PositionNav">--}}
{{--                                    <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                       href="{{ route('homepage-manage') }}">--}}
{{--                                        @svg('images/pictos/home-svgrepo-com.svg', '')--}}
{{--                                        <div class="Account" style="padding: 4px">{{ __('Accueil') }}</div>--}}
{{--                                    </a>--}}
{{--                                </li>--}}

{{--                                @if(Auth::user()->role !== env('USER_COMMERCE'))--}}
{{--                                <!-- Nav Jumbotrons -->--}}
{{--                                <li class="nav-item bg-lg PositionNav">--}}
{{--                                    <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                       href="{{ route('jumbotrons-manage') }}">--}}
{{--                                        @svg('images/pictos/jumbotrons-manage.svg', '')--}}
{{--                                        <div class="Account" style="padding: 4px">{{ __('Jumbotrons') }}</div>--}}
{{--                                    </a>--}}
{{--                                </li>--}}

{{--                                <!-- Nav Contenus -->--}}
{{--                                <li class="nav-item bg-lg PositionNav">--}}
{{--                                    <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                       href="{{ route('contents-manage') }}">--}}
{{--                                        @svg('images/pictos/contents-manage.svg', '')--}}
{{--                                        <div class="Account" style="padding: 4px">{{ __('Contenus') }}</div>--}}
{{--                                    </a>--}}
{{--                                </li>--}}
{{--                                @endif--}}

{{--                                <!-- Nav Articles -->--}}
{{--                                <li class="nav-item bg-lg PositionNav">--}}
{{--                                    <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                       href="{{ route('posts-manage') }}">--}}
{{--                                        @svg('images/pictos/articles-manage.svg', '')--}}
{{--                                        <div class="Account" style="padding: 4px">{{ __('Articles') }}</div>--}}
{{--                                    </a>--}}
{{--                                </li>--}}

{{--                                <!-- Nav Brands -->--}}
{{--                                <li class="nav-item bg-lg PositionNav">--}}
{{--                                    <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                       href="{{ route('brands-manage') }}">--}}
{{--                                        @svg('images/pictos/brands-manage.svg', '')--}}
{{--                                        <div class="Account" style="padding: 4px">{{ __('Marques') }}</div>--}}
{{--                                    </a>--}}
{{--                                </li>--}}

{{--                                <!-- Nav Products -->--}}
{{--                                <li class="nav-item bg-lg PositionNav">--}}
{{--                                    <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                       href="{{ route('products-manage') }}">--}}
{{--                                        @svg('images/pictos/products-manage.svg', '')--}}
{{--                                        <div class="Account" style="padding: 4px">{{ __('Produits') }}</div>--}}
{{--                                    </a>--}}
{{--                                </li>--}}

{{--                                <!-- Nav Agencies -->--}}
{{--                                <li class="nav-item bg-lg PositionNav">--}}
{{--                                    <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                       href="{{ route('agence-manage') }}">--}}
{{--                                        @svg('images/pictos/agencies-manage.svg', '')--}}
{{--                                        <div class="Account" style="padding: 4px">{{ __('Agences') }}</div>--}}
{{--                                    </a>--}}
{{--                                </li>--}}

{{--                                <!-- Nav Chantiers -->--}}
{{--                                <li class="nav-item bg-lg PositionNav">--}}
{{--                                    <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                       href="{{ route('chantiers-manage') }}">--}}
{{--                                        @svg('images/pictos/construction-sites-manage.svg', '')--}}
{{--                                        <div class="Account" style="padding: 4px">{{ __('Chantiers') }}</div>--}}
{{--                                    </a>--}}
{{--                                </li>--}}

{{--                                <!-- Nav Activity -->--}}
{{--                                <li class="nav-item bg-lg PositionNav">--}}
{{--                                    <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                       href="{{ route('activity-manage') }}">--}}
{{--                                        @svg('images/pictos/activities-manage.svg', '')--}}
{{--                                        <div class="Account" style="padding: 4px">{{ __('Activités') }}</div>--}}
{{--                                    </a>--}}
{{--                                </li>--}}

{{--                                <!-- Nav Teams -->--}}
{{--                                <li class="nav-item bg-lg PositionNav">--}}
{{--                                    <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                       href="{{ route('teams-manage') }}">--}}
{{--                                        @svg('images/pictos/teams-manage.svg', '')--}}
{{--                                        <div class="Account" style="padding: 4px">{{ __('Equipes') }}</div>--}}
{{--                                    </a>--}}
{{--                                </li>--}}

{{--                                @if(Auth::user()->role === env('USER_SUPER') || Auth::user()->role === env('USER_ADMIN') || Auth::user()->role === env('USER_COMMERCE'))--}}
{{--                                    <div class="vr"></div>--}}

{{--                                    <!-- Nav Affirmations Contacts -->--}}
{{--                                    <li class="nav-item bg-lg PositionNav">--}}
{{--                                        <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                           href="{{ route('servicescontacts-manage') }}">--}}
{{--                                            @svg('images/pictos/affirmation.svg', '')--}}
{{--                                            <div class="Account" style="padding: 4px">{{ __('Contact') }}</div>--}}
{{--                                        </a>--}}
{{--                                    </li>--}}

{{--                                    <!-- Nav Archive Mail Formulaire de Contacts -->--}}
{{--                                    <li class="nav-item bg-lg PositionNav">--}}
{{--                                        <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                           href="{{ route('archives-manage') }}">--}}
{{--                                            @svg('images/pictos/archive.svg', '')--}}
{{--                                            <div class="Account" style="padding: 4px">{{ __('Archive') }}</div>--}}
{{--                                        </a>--}}
{{--                                    </li>--}}
{{--                                @endif--}}

{{--                                @if(Auth::user()->role === env('USER_SUPER') || Auth::user()->role === env('USER_ADMIN'))--}}
{{--                                    <div class="vr"></div>--}}

{{--                                    <!-- Nav Header -->--}}
{{--                                    <li class="nav-item bg-lg PositionNav">--}}
{{--                                        <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                           href="{{ route('header-manage') }}">--}}
{{--                                            @svg('images/pictos/header-manage.svg', '')--}}
{{--                                            <div class="Account" style="padding: 4px">{{ __('Header') }}</div>--}}
{{--                                        </a>--}}
{{--                                    </li>--}}

{{--                                    <!-- Nav Footer -->--}}
{{--                                    <li class="nav-item bg-lg PositionNav">--}}
{{--                                        <a class="nav-link menuPosition" aria-current="page"--}}
{{--                                           href="{{ route('footer-manage') }}">--}}
{{--                                            @svg('images/pictos/footer-manage.svg', '')--}}
{{--                                            <div class="Account" style="padding: 4px">{{ __('Footer') }}</div>--}}
{{--                                        </a>--}}
{{--                                    </li>--}}
{{--                                @endif--}}

{{--                                <div class="vr"></div>--}}

{{--                                <!-- Nav Gestion User -->--}}
{{--                                <li class="nav-item bg-lg PositionNav2">--}}
{{--                                    @svg('images/pictos/user-settings.svg', '')--}}
{{--                                    <div class="menuPosition2">--}}
{{--                                        <a class="nav-link Account2" aria-current="page" style="height: 32px"--}}
{{--                                           href="{{ route('edit-my-information', Auth::user()->id) }}">--}}
{{--                                            Compte--}}
{{--                                        </a>--}}
{{--                                        <div class="vr2"></div>--}}
{{--                                        <a class="nav-link Account2" aria-current="page" style="height: 32px"--}}
{{--                                           href="{{ route('changePassword') }}">--}}
{{--                                            Sécurité--}}
{{--                                        </a>--}}
{{--                                    </div>--}}
{{--                                </li>--}}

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
{{--                            </ul>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </nav>--}}

{{--            </div>--}}
{{--        </div>--}}
    </div>
</div>
