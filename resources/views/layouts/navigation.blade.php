<div x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 bg-white">
        <div class="text-center">
            <h1 class="h1 align-center mt-3">
                {{ __('Backoffice Groupe MO') }}
            </h1>
        </div>
        <div class="flex justify-between h-16 bg-white">
            <div class="flex">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo-2 class="block h-10 w-auto fill-current text-gray-600"/>
                    </a>
                </div>

                <!-- Navigation Links -->
                <nav class="navbar navbar-expand-lg navbar-light mt-10 bg-white">
                    <div class="container-fluid bg-white">
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                aria-expanded="false" aria-label="toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                <!-- Nav FrontOffice -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="https://preprod.groupe-mo.fr/" target="_blank">
                                        @svg('images/pictos/web.svg', '')
                                        {{ __('SITEWEB') }}
                                    </a>
                                </li>

                                <div class="vr"></div>

                                <!-- Nav Users -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('users-manage') }}">
                                        @svg('images/pictos/user-manage.svg', '')
                                        {{ __('Users') }}
                                    </a>
                                </li>

                                <div class="vr"></div>

                                <!-- Nav Images -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('pictures.index') }}">
                                        @svg('images/pictos/images-manage.svg', '')
                                        {{ __('Images') }}
                                    </a>
                                </li>

{{--                                <li class="nav-item dropdown">--}}
{{--                                    <a class="nav-link dropdown-toggle" href="{{ route('pictures.index') }}"--}}
{{--                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"--}}
{{--                                       aria-expanded="false">--}}
{{--                                        @svg('images/pictos/images-manage.svg', '')--}}
{{--                                        {{ __('Images') }}--}}
{{--                                    </a>--}}
{{--                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('pictures.index') }}">{{ __('Gestion des images') }}</a>--}}
{{--                                        </li>--}}
{{--                                        <li>--}}
{{--                                            <hr class="dropdown-divider">--}}
{{--                                        </li>--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('pictures.create') }}">{{ __('Ajouter une image') }}</a>--}}
{{--                                        </li>--}}
{{--                                    </ul>--}}
{{--                                </li>--}}

                                <!-- Nav Contenus -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('contents-manage') }}">
                                        @svg('images/pictos/contents-manage.svg', '')
                                        {{ __('Contenus') }}
                                    </a>
                                </li>

{{--                                <li class="nav-item dropdown">--}}
{{--                                    <a class="nav-link dropdown-toggle" href="{{ route('contents-manage') }}"--}}
{{--                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"--}}
{{--                                       aria-expanded="false">--}}
{{--                                        @svg('images/pictos/contents-manage.svg', '')--}}
{{--                                        {{ __('Contenus')  }}--}}
{{--                                    </a>--}}
{{--                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('contents-manage') }}">{{ __('Gestion des contenus') }}</a>--}}
{{--                                        </li>--}}
{{--                                        <li>--}}
{{--                                            <hr class="dropdown-divider">--}}
{{--                                        </li>--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('add-content') }}">{{ __('Ajouter contenu') }}</a></li>--}}
{{--                                    </ul>--}}
{{--                                </li>--}}

                                <!-- Nav Articles -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('posts-manage') }}">
                                        @svg('images/pictos/articles-manage.svg', '')
                                        {{ __('Articles') }}
                                    </a>
                                </li>

{{--                                <li class="nav-item dropdown">--}}
{{--                                    <a class="nav-link dropdown-toggle" href="{{ route('posts-manage') }}"--}}
{{--                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"--}}
{{--                                       aria-expanded="false">--}}
{{--                                        @svg('images/pictos/articles-manage.svg', '')--}}
{{--                                        {{ __('Articles')  }}--}}
{{--                                    </a>--}}
{{--                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('posts-manage') }}">{{ __('Gestion des articles') }}</a>--}}
{{--                                        </li>--}}
{{--                                        <li>--}}
{{--                                            <hr class="dropdown-divider">--}}
{{--                                        </li>--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('add-post') }}">{{ __('Ajouter un article') }}</a></li>--}}
{{--                                    </ul>--}}
{{--                                </li>--}}

                                <!-- Nav Products -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('products-manage') }}">
                                        @svg('images/pictos/products-manage.svg', '')
                                        {{ __('Produits') }}
                                    </a>
                                </li>

{{--                                <li class="nav-item dropdown">--}}
{{--                                    <a class="nav-link dropdown-toggle" href="{{ route('products-manage') }}"--}}
{{--                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"--}}
{{--                                       aria-expanded="false">--}}
{{--                                        @svg('images/pictos/products-manage.svg', '')--}}
{{--                                        {{ __('Produits')  }}--}}
{{--                                    </a>--}}
{{--                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('products-manage') }}">{{ __('Gestion des produits') }}</a>--}}
{{--                                        </li>--}}
{{--                                        <li>--}}
{{--                                            <hr class="dropdown-divider">--}}
{{--                                        </li>--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('add-product') }}">{{ __('Ajouter un produit') }}</a></li>--}}
{{--                                    </ul>--}}
{{--                                </li>--}}

                                <!-- Nav Agencies -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('agence-manage') }}">
                                        @svg('images/pictos/agencies-manage.svg', '')
                                        {{ __('Agences') }}
                                    </a>
                                </li>
{{--                                <li class="nav-item dropdown">--}}
{{--                                    <a class="nav-link dropdown-toggle" href="{{ route('agence-manage') }}"--}}
{{--                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"--}}
{{--                                       aria-expanded="false">--}}
{{--                                        @svg('images/pictos/agencies-manage.svg', '')--}}
{{--                                        {{  __('Agences')  }}--}}
{{--                                    </a>--}}
{{--                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('agence-manage') }}">{{ __('Gestion des agences') }}</a>--}}
{{--                                        </li>--}}
{{--                                        <li>--}}
{{--                                            <hr class="dropdown-divider">--}}
{{--                                        </li>--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('add-agence') }}">{{ __('Ajouter une agence') }}</a></li>--}}
{{--                                    </ul>--}}
{{--                                </li>--}}

                                <!-- Nav Chantiers -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('chantiers-manage') }}">
                                        @svg('images/pictos/construction-sites-manage.svg', '')
                                        {{ __('Chantiers') }}
                                    </a>
                                </li>

{{--                                <li class="nav-item dropdown">--}}
{{--                                    <a class="nav-link dropdown-toggle" href="{{ route('chantiers-manage') }}"--}}
{{--                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"--}}
{{--                                       aria-expanded="false">--}}
{{--                                        @svg('images/pictos/construction-sites-manage.svg', '')--}}
{{--                                        {{ __('Chantiers')  }}--}}
{{--                                    </a>--}}
{{--                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('chantiers-manage') }}">{{ __('Gestion des chantiers') }}</a>--}}
{{--                                        </li>--}}
{{--                                        <li>--}}
{{--                                            <hr class="dropdown-divider">--}}
{{--                                        </li>--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('add-chantier') }}">{{ __('Ajouter un chantier') }}</a>--}}
{{--                                        </li>--}}
{{--                                    </ul>--}}
{{--                                </li>--}}

                                <!-- Nav Activity -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('activity-manage') }}">
                                        @svg('images/pictos/activities-manage.svg', '')
                                        {{ __('Activités') }}
                                    </a>
                                </li>

{{--                                <li class="nav-item dropdown">--}}
{{--                                    <a class="nav-link dropdown-toggle" href="{{ route('activity-manage') }}"--}}
{{--                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"--}}
{{--                                       aria-expanded="false">--}}
{{--                                        @svg('images/pictos/activities-manage.svg', '')--}}
{{--                                        {{ __('Activités') }}--}}
{{--                                    </a>--}}
{{--                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('activity-manage') }}">{{ __('Gestion des activités') }}</a>--}}
{{--                                        </li>--}}
{{--                                        <li>--}}
{{--                                            <hr class="dropdown-divider">--}}
{{--                                        </li>--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('add-activity') }}">{{ __('Ajouter une activité') }}</a>--}}
{{--                                        </li>--}}
{{--                                    </ul>--}}
{{--                                </li>--}}

                                <!-- Nav Teams -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('teams-manage') }}">
                                        @svg('images/pictos/teams-manage.svg', '')
                                        {{ __('Equipes') }}
                                    </a>
                                </li>

{{--                                <li class="nav-item dropdown">--}}
{{--                                    <a class="nav-link dropdown-toggle" href="{{ route('teams-manage') }}"--}}
{{--                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"--}}
{{--                                       aria-expanded="false">--}}
{{--                                        @svg('images/pictos/teams-manage.svg', '')--}}
{{--                                        {{ __('Equipes') }}--}}
{{--                                    </a>--}}
{{--                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('teams-manage') }}">{{ __('Gestion des équipes') }}</a>--}}
{{--                                        </li>--}}
{{--                                        <li>--}}
{{--                                            <hr class="dropdown-divider">--}}
{{--                                        </li>--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('add-team') }}">{{ __('Ajouter une équipe') }}</a></li>--}}
{{--                                    </ul>--}}
{{--                                </li>--}}

                                <div class="vr"></div>

                                <!-- Nav Jumbotrons -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('jumbotrons-manage') }}">
                                        @svg('images/pictos/jumbotrons-manage.svg', '')
                                        {{ __('Jumbotrons') }}
                                    </a>
                                </li>

{{--                                <li class="nav-item dropdown">--}}
{{--                                    <a class="nav-link dropdown-toggle" href="{{ route('jumbotrons-manage') }}"--}}
{{--                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"--}}
{{--                                       aria-expanded="false">--}}
{{--                                        @svg('images/pictos/jumbotrons-manage.svg', '')--}}
{{--                                        {{ __('Jumbotrons') }}--}}
{{--                                    </a>--}}
{{--                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('jumbotrons-manage') }}">{{ __('Gestion des jumbotrons') }}</a>--}}
{{--                                        </li>--}}
{{--                                        <li>--}}
{{--                                            <hr class="dropdown-divider">--}}
{{--                                        </li>--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('add-jumbotron') }}">{{ __('Ajouter un jumbotron') }}</a>--}}
{{--                                        </li>--}}
{{--                                    </ul>--}}
{{--                                </li>--}}

                                <!-- Nav Header -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('header-manage') }}">
                                        @svg('images/pictos/header-manage.svg', '')
                                        {{ __('Header') }}
                                    </a>
                                </li>

{{--                                <li class="nav-item dropdown">--}}
{{--                                    <a class="nav-link dropdown-toggle" href="{{ route('header-manage') }}"--}}
{{--                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"--}}
{{--                                       aria-expanded="false">--}}
{{--                                        @svg('images/pictos/header-manage.svg', '')--}}
{{--                                        {{ __('Header') }}--}}
{{--                                    </a>--}}
{{--                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('header-manage') }}">{{ __('Gestion des onglets') }}</a>--}}
{{--                                        </li>--}}
{{--                                        <li>--}}
{{--                                            <hr class="dropdown-divider">--}}
{{--                                        </li>--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('add-tab') }}">{{ __('Ajouter un onglet') }}</a></li>--}}
{{--                                    </ul>--}}
{{--                                </li>--}}

                                <!-- Nav Footer -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('footer-manage') }}">
                                        @svg('images/pictos/footer-manage.svg', '')
                                        {{ __('Footer') }}
                                    </a>
                                </li>

{{--                                <li class="nav-item dropdown">--}}
{{--                                    <a class="nav-link dropdown-toggle" href="{{ route('footer-manage') }}"--}}
{{--                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"--}}
{{--                                       aria-expanded="false">--}}
{{--                                        @svg('images/pictos/footer-manage.svg', '')--}}
{{--                                        {{ __('Footer') }}--}}
{{--                                    </a>--}}
{{--                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('footer-manage') }}">{{ __('Gestion des items') }}</a>--}}
{{--                                        </li>--}}
{{--                                        <li>--}}
{{--                                            <hr class="dropdown-divider">--}}
{{--                                        </li>--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('add-item') }}">{{ __('Ajouter un items') }}</a></li>--}}
{{--                                    </ul>--}}
{{--                                </li>--}}

                                <div class="vr"></div>

                                <!-- Nav Gestion User -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('changePassword') }}">
                                        @svg('images/pictos/user-settings.svg', '')
                                        Setting
                                    </a>
                                </li>

{{--                                <li class="nav-item dropdown">--}}
{{--                                    <a class="nav-link dropdown-toggle" href="{{ route('password.update') }}"--}}
{{--                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"--}}
{{--                                       aria-expanded="false">--}}
{{--                                        @svg('images/pictos/user-settings.svg', '')--}}
{{--                                        {{ Auth::user()->name }}--}}
{{--                                    </a>--}}
{{--                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">--}}
{{--                                        <li><a class="dropdown-item"--}}
{{--                                               href="{{ route('changePassword') }}">{{ __('Modifier mot de passe') }}</a>--}}
{{--                                        </li>--}}
{{--                                    </ul>--}}
{{--                                </li>--}}

                                <li class="nav-item bg-lg">
                                    <!-- Authentication -->
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf

                                        <x-dropdown-link :href="route('logout')"
                                                         onclick="event.preventDefault();
                                                             this.closest('form').submit();">
                                            @svg('images/pictos/exit-to-app.svg', '')
                                            {{ __('Déconnexion') }} {{ Auth::user()->name }}
                                        </x-dropdown-link>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>

            </div>
        </div>
    </div>
</div>
