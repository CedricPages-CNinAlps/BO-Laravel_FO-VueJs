<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="h1 align-center mt-3">
                {{ __('Backoffice Groupe MO') }}
            </h1>
        </div>
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo-2 class="block h-10 w-auto fill-current text-gray-600"/>
                    </a>
                </div>

                <!-- Navigation Links -->
                <nav class="navbar navbar-expand-lg navbar-light">
                    <div class="container-fluid">
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                <!-- Nav Users -->
                                <li class="nav-item">
                                    <a class="nav-link" aria-current="page" href="{{ route('users-manage') }}">
                                        <div class="svg">@svg('images/pictos/user-manage.svg', '')</div>
                                        {{ __('Users') }}
                                    </a>
                                </li>
                                <!-- Nav Images -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="{{ route('pictures.index') }}"
                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                       aria-expanded="false">
                                        <div class="svg">@svg('images/pictos/images-manage.svg', '')</div>
                                        {{ __('Images') }}
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item"
                                               href="{{ route('pictures.index') }}">{{ __('Gestion des images') }}</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('pictures.create') }}">{{ __('Ajouter une image') }}</a></li>
                                    </ul>
                                </li>
                                <!-- Nav Contenus -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="{{ route('contents-manage') }}"
                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                       aria-expanded="false">
                                        <div class="svg">@svg('images/pictos/contents-manage.svg', '')</div>
                                        {{ __('Contenus')  }}
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item"
                                               href="{{ route('contents-manage') }}">{{ __('Gestion des contenus') }}</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('add-content') }}">{{ __('Ajouter contenu') }}</a></li>
                                    </ul>
                                </li>
                                <!-- Nav Articles -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="{{ route('posts-manage') }}"
                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                       aria-expanded="false">
                                        <div class="svg">@svg('images/pictos/articles-manage.svg', '')</div>
                                        {{ __('Articles')  }}
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item"
                                               href="{{ route('posts-manage') }}">{{ __('Gestion des articles') }}</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('add-post') }}">{{ __('Ajouter un article') }}</a></li>
                                    </ul>
                                </li>
                                <!-- Nav Products -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="{{ route('products-manage') }}"
                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                       aria-expanded="false">
                                        <div class="svg">@svg('images/pictos/products-manage.svg', '')</div>
                                        {{ __('Produits')  }}
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item"
                                               href="{{ route('products-manage') }}">{{ __('Gestion des produits') }}</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('add-product') }}">{{ __('Ajouter un produit') }}</a></li>
                                    </ul>
                                </li>
                                <!-- Nav Agencies -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="{{ route('agence-manage') }}"
                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                       aria-expanded="false">
                                        <div class="svg">@svg('images/pictos/agencies-manage.svg', '')</div>
                                        {{  __('Agences')  }}
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item"
                                               href="{{ route('agence-manage') }}">{{ __('Gestion des agences') }}</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('add-agence') }}">{{ __('Ajouter une agence') }}</a></li>
                                    </ul>
                                </li>
                                <!-- Nav Chantiers -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="{{ route('chantiers-manage') }}"
                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                       aria-expanded="false">
                                        <div class="svg">@svg('images/pictos/construction-sites-manage.svg', '')</div>
                                        {{ __('Chantiers')  }}
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item"
                                               href="{{ route('chantiers-manage') }}">{{ __('Gestion des chantiers') }}</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('add-chantier') }}">{{ __('Ajouter un chantier') }}</a>
                                        </li>
                                    </ul>
                                </li>
                                <!-- Nav Activity -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="{{ route('activity-manage') }}"
                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                       aria-expanded="false">
                                        <div class="svg">@svg('images/pictos/activities-manage.svg', '')</div>
                                        {{ __('Activités') }}
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item"
                                               href="{{ route('activity-manage') }}">{{ __('Gestion des activités') }}</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('add-activity') }}">{{ __('Ajouter une activité') }}</a>
                                        </li>
                                    </ul>
                                </li>
                                <!-- Nav Teams -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="{{ route('teams-manage') }}"
                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                       aria-expanded="false">
                                        <div class="svg">@svg('images/pictos/teams-manage.svg', '')</div>
                                        {{ __('Equipes') }}
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item"
                                               href="{{ route('teams-manage') }}">{{ __('Gestion des équipes') }}</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('add-team') }}">{{ __('Ajouter une équipe') }}</a></li>
                                    </ul>
                                </li>
                                <!-- Nav Jumbotrons -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="{{ route('jumbotrons-manage') }}"
                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                       aria-expanded="false">
                                        <div class="svg">@svg('images/pictos/jumbotrons-manage.svg', '')</div>
                                        {{ __('Jumbotrons') }}
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item"
                                               href="{{ route('jumbotrons-manage') }}">{{ __('Gestion des jumbotrons') }}</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('add-jumbotron') }}">{{ __('Ajouter un jumbotron') }}</a>
                                        </li>
                                    </ul>
                                </li>
                                <!-- Nav Header -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="{{ route('header-manage') }}"
                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                       aria-expanded="false">
                                        <div class="svg">@svg('images/pictos/header-manage.svg', '')</div>
                                        {{ __('Header') }}
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item"
                                               href="{{ route('header-manage') }}">{{ __('Gestion des onglets') }}</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('add-tab') }}">{{ __('Ajouter un onglet') }}</a></li>
                                    </ul>
                                </li>
                                <!-- Nav Footer -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="{{ route('footer-manage') }}"
                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                       aria-expanded="false">
                                        <div class="svg">@svg('images/pictos/footer-manage.svg', '')</div>
                                        {{ __('Footer') }}
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item"
                                               href="{{ route('footer-manage') }}">{{ __('Gestion des items') }}</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('add-item') }}">{{ __('Ajouter un items') }}</a></li>
                                    </ul>
                                </li>
                                <!-- Nav Gestion User -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="{{ route('password.update') }}"
                                       id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                       aria-expanded="false">
                                        <div class="svg">@svg('images/pictos/user-settings.svg', '')</div>
                                        {{ Auth::user()->name }}
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item"
                                               href="{{ route('changePassword') }}">{{ __('Modifier mot de passe') }}</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="nav-item bg-lg">
                                        <!-- Authentication -->
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf

                                            <x-dropdown-link :href="route('logout')"
                                                             onclick="event.preventDefault();
                                                             this.closest('form').submit();">
                                                <div class="svg">@svg('images/pictos/exit-to-app.svg', '')</div>
                                                {{ __('Déconnexion') }}
                                            </x-dropdown-link>
                                        </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>


                {{--                <!-- Navigation Links -->--}}
                {{--                <!-- Nav Users -->--}}
                {{--                <div class="hidden sm:flex sm:items-center sm:ml-6">--}}
                {{--                                        <button class="ml-3" align="center" width="48" href="{{route('users-manage')}}">--}}
                {{--                                            <div class="svg">@svg('images/pictos/user-manage.svg', '')</div>--}}
                {{--                                            {{ __('Users') }}--}}
                {{--                                        </button>--}}
                {{--                    <x-dropdown align="center" width="48" href="{{ route('users-manage') }}">--}}
                {{--                        <x-slot name="trigger">--}}
                {{--                            <button--}}
                {{--                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">--}}
                {{--                                <div>--}}
            {{--                                    <div class="svg">@svg('images/pictos/user-manage.svg', '')</div>--}}
                {{--                                    {{ __('Users') }}--}}
                {{--                                </div>--}}

                {{--                                <div class="ml-1">--}}
        {{--                                    <div class="svg">@svg('images/pictos/down-arrow.svg', '')</div>--}}
                {{--                                </div>--}}

                {{--                            </button>--}}
                {{--                        </x-slot>--}}

                {{--                        <x-slot name="content">--}}

                {{--                            <x-dropdown-link href="{{ route('users-manage') }}">--}}
                {{--                                {{ __('Manage collaborateurs') }}--}}
                {{--                            </x-dropdown-link>--}}

                {{--                        </x-slot>--}}
                {{--                    </x-dropdown>--}}
                {{--                </div>--}}

                {{--                <div class="vr"></div>--}}

                {{--                <!-- Nav Images -->--}}
                {{--                <div class="hidden sm:flex sm:items-center sm:ml-6">--}}
                {{--                    <x-dropdown align="center" width="48">--}}
                {{--                        <x-slot name="trigger">--}}
                {{--                            <button--}}
                {{--                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">--}}
                {{--                                <div>--}}
    {{--                                    <div class="svg">@svg('images/pictos/images-manage.svg', '')</nav>div>--}}
                {{--                                    {{ __('Images') }}--}}
                {{--                                </div>--}}

                {{--                                <div class="ml-1">--}}
                {{--                                    <div class="svg">@svg('images/pictos/down-arrow.svg', '')</div>--}}
                {{--                                </div>--}}

                {{--                            </button>--}}
                {{--                        </x-slot>--}}

                {{--                        <x-slot name="content">--}}
                {{--                            <x-dropdown-link :href="route('images-manage')">--}}
                {{--                                {{ __('Gestion des images') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                            <x-dropdown-link :href="route('image.create')">--}}
                {{--                                {{ __('Ajouter une image') }}--}}
                {{--                            </x-dropdown-link>--}}

                {{--                        </x-slot>--}}
                {{--                    </x-dropdown>--}}
                {{--                </div>--}}

                {{--                <div class="vr"></div>--}}

                {{--                <!-- Nav Bloc contenu -->--}}
                {{--                <div class="hidden sm:flex sm:items-center sm:ml-6">--}}
                {{--                    <x-dropdown align="center" width="48">--}}
                {{--                        <x-slot name="trigger">--}}
                {{--                            <button--}}
                {{--                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">--}}
                {{--                                <div>--}}
                {{--                                                    <div class="svg">@svg('images/pictos/contents-manage.svg', '')</div>--}}
                {{--                                                    {{ __('Contenus')  }}--}}
                {{--                                </div>--}}

                {{--                                <div class="ml-1">--}}
                {{--                                    <div class="svg">@svg('images/pictos/down-arrow.svg', '')</div>--}}
                {{--                                </div>--}}
                {{--                            </button>--}}
                {{--                        </x-slot>--}}

                {{--                        <x-slot name="content">--}}
                {{--                            <x-dropdown-link :href="route('contents-manage')">--}}
                {{--                                {{ __('Manage contenus') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                            <x-dropdown-link :href="route('add-content')">--}}
                {{--                                {{ __('Nouveau contenu') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                        </x-slot>--}}
                {{--                    </x-dropdown>--}}
                {{--                </div>--}}

                {{--                <div class="vr"></div>--}}

                {{--                <!-- Nav Article -->--}}
                {{--                <div class="hidden sm:flex sm:items-center sm:ml-6">--}}
                {{--                    <x-dropdown align="center" width="48">--}}
                {{--                        <x-slot name="trigger">--}}
                {{--                            <button--}}
                {{--                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">--}}
                {{--                                <div>--}}
                {{--                                    <div class="svg">@svg('images/pictos/articles-manage.svg', '')</div>--}}
                {{--                                    {{ __('Articles')  }}--}}
                {{--                                </div>--}}

                {{--                                <div class="ml-1">--}}
                {{--                                    <div class="svg">@svg('images/pictos/down-arrow.svg', '')</div>--}}
                {{--                                </div>--}}
                {{--                            </button>--}}
                {{--                        </x-slot>--}}

                {{--                        <x-slot name="content">--}}
                {{--                            <x-dropdown-link :href="route('posts-manage')">--}}
                {{--                                {{ __('Manage articles') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                            <x-dropdown-link :href="route('add-post')">--}}
                {{--                                {{ __('Nouvel article') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                        </x-slot>--}}
                {{--                    </x-dropdown>--}}
                {{--                </div>--}}

                {{--                <div class="vr"></div>--}}

                {{--                <!-- Nav Bloc product -->--}}
                {{--                <div class="hidden sm:flex sm:items-center sm:ml-6">--}}
                {{--                    <x-dropdown align="center" width="48">--}}
                {{--                        <x-slot name="trigger">--}}
                {{--                            <button--}}
                {{--                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">--}}
                {{--                                <div>--}}
                {{--                                    <div class="svg">@svg('images/pictos/products-manage.svg', '')</div>--}}
                {{--                                    {{ __('Produits')  }}--}}
                {{--                                </div>--}}

                {{--                                <div class="ml-1">--}}
                {{--                                    <div class="svg">@svg('images/pictos/down-arrow.svg', '')</div>--}}
                {{--                                </div>--}}
                {{--                            </button>--}}
                {{--                        </x-slot>--}}

                {{--                        <x-slot name="content">--}}
                {{--                            <x-dropdown-link :href="route('products-manage')">--}}
                {{--                                {{ __('Manage produits') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                            <x-dropdown-link :href="route('add-product')">--}}
                {{--                                {{ __('Nouveau produit') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                        </x-slot>--}}
                {{--                    </x-dropdown>--}}
                {{--                </div>--}}

                {{--                <div class="vr"></div>--}}

                {{--                <!-- Nav Agence -->--}}
                {{--                <div class="hidden sm:flex sm:items-center sm:ml-6">--}}
                {{--                    <x-dropdown align="center" width="48">--}}
                {{--                        <x-slot name="trigger">--}}
                {{--                            <button--}}
                {{--                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">--}}
                {{--                                <div>--}}
                {{--                                    <div class="svg">@svg('images/pictos/agencies-manage.svg', '')</div>--}}
                {{--                                    {{  __('Agences')  }}--}}
                {{--                                </div>--}}

                {{--                                <div class="ml-1">--}}
                {{--                                    <div class="svg">@svg('images/pictos/down-arrow.svg', '')</div>--}}
                {{--                                </div>--}}
                {{--                            </button>--}}
                {{--                        </x-slot>--}}

                {{--                        <x-slot name="content">--}}
                {{--                            <x-dropdown-link :href="route('agence-manage')">--}}
                {{--                                {{ __('Manage agences') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                            <x-dropdown-link :href="route('add-agence')">--}}
                {{--                                {{ __('Nouvelle agence') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                        </x-slot>--}}
                {{--                    </x-dropdown>--}}

                {{--                    <!-- Nav Construction Site -->--}}
                {{--                    <div class="hidden sm:flex sm:items-center sm:ml-6">--}}
                {{--                        <x-dropdown align="center" width="48">--}}
                {{--                            <x-slot name="trigger">--}}
                {{--                                <button--}}
                {{--                                    class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">--}}
                {{--                                    <div>--}}
                {{--                                        <div class="svg">@svg('images/pictos/construction-sites-manage.svg</div>', '')--}}
                {{--                                        {{ __('Chantiers')  }}--}}
                {{--                                    </div>--}}

                {{--                                    <div class="ml-1">--}}
                {{--                                        <div class="svg">@svg('images/pictos/down-arrow.svg', '')</div>--}}
                {{--                                    </div>--}}
                {{--                                </button>--}}
                {{--                            </x-slot>--}}

                {{--                            <x-slot name="content">--}}
                {{--                                <x-dropdown-link :href="route('chantiers-manage')">--}}
                {{--                                    {{ __('Manage chantiers') }}--}}
                {{--                                </x-dropdown-link>--}}
                {{--                                <x-dropdown-link :href="route('add-chantier')">--}}
                {{--                                    {{ __('Nouveau chantier') }}--}}
                {{--                                </x-dropdown-link>--}}
                {{--                            </x-slot>--}}
                {{--                        </x-dropdown>--}}
                {{--                    </div>--}}
                {{--                </div>--}}

                {{--                <div class="vr"></div>--}}

                {{--                <!-- Nav Activity -->--}}
                {{--                <div class="hidden sm:flex sm:items-center sm:ml-6">--}}
                {{--                    <x-dropdown align="center" width="48">--}}
                {{--                        <x-slot name="trigger">--}}
                {{--                            <button--}}
                {{--                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">--}}
                {{--                                <div>--}}
                {{--                                    <div class="svg">@svg('images/pictos/activities-manage.svg', '')</div>--}}
                {{--                                    {{  __('Activités')  }}--}}
                {{--                                </div>--}}

                {{--                                <div class="ml-1">--}}
                {{--                                    <div class="svg">@svg('images/pictos/down-arrow.svg', '')</div>--}}
                {{--                                </div>--}}
                {{--                            </button>--}}
                {{--                        </x-slot>--}}

                {{--                        <x-slot name="content">--}}
                {{--                            <x-dropdown-link :href="route('activity-manage')">--}}
                {{--                                {{ __('Manage activités') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                            <x-dropdown-link :href="route('add-activity')">--}}
                {{--                                {{ __('Nouvelle activité') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                        </x-slot>--}}
                {{--                    </x-dropdown>--}}
                {{--                </div>--}}

                {{--                <div class="vr"></div>--}}

                {{--                <!-- Nav Team -->--}}
                {{--                <div class="hidden sm:flex sm:items-center sm:ml-6">--}}
                {{--                    <x-dropdown align="center" width="48">--}}
                {{--                        <x-slot name="trigger">--}}
                {{--                            <button--}}
                {{--                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">--}}
                {{--                                <div>--}}
                {{--                                    <div class="svg">@svg('images/pictos/team-manage.svg', '')</div>--}}
                {{--                                    {{__('Equipes') }}--}}
                {{--                                </div>--}}

                {{--                                <div class="ml-1">--}}
                {{--                                    <div class="svg">@svg('images/pictos/down-arrow.svg', '')</div>--}}
                {{--                                </div>--}}
                {{--                            </button>--}}
                {{--                        </x-slot>--}}

                {{--                        <x-slot name="content">--}}
                {{--                            <x-dropdown-link :href="route('team-manage')">--}}
                {{--                                {{ __('Manage équipes') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                            <x-dropdown-link :href="route('add-team')">--}}
                {{--                                {{ __('Nouvelle équipe') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                        </x-slot>--}}
                {{--                    </x-dropdown>--}}
                {{--                </div>--}}

                {{--                <div class="vr"></div>--}}

                {{--                <!-- Nav Jumbotron -->--}}
                {{--                <div class="hidden sm:flex sm:items-center sm:ml-6">--}}
                {{--                    <x-dropdown align="center" width="48">--}}
                {{--                        <x-slot name="trigger">--}}
                {{--                            <button--}}
                {{--                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">--}}
                {{--                                <div>--}}
                {{--                                    <div class="svg">@svg('images/pictos/jumbotrons-manage.svg', '')</div>--}}
                {{--                                    {{ __('Jumbotron')  }}--}}
                {{--                                </div>--}}

                {{--                                <div class="ml-1">--}}
                {{--                                    <div class="svg">@svg('images/pictos/down-arrow.svg', '')</div>--}}
                {{--                                </div>--}}
                {{--                            </button>--}}
                {{--                        </x-slot>--}}

                {{--                        <x-slot name="content">--}}
                {{--                            <x-dropdown-link :href="route('jumbotrons-manage')">--}}
                {{--                                {{ __('Manage jumbotrons') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                            <x-dropdown-link :href="route('add-jumbotron')">--}}
                {{--                                {{ __('Nouveau jumbotron') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                        </x-slot>--}}
                {{--                    </x-dropdown>--}}
                {{--                </div>--}}

                {{--                <!-- Nav Header -->--}}
                {{--                <div class="hidden sm:flex sm:items-center sm:ml-6">--}}
                {{--                    <x-dropdown align="center" width="48">--}}
                {{--                        <x-slot name="trigger">--}}
                {{--                            <button--}}
                {{--                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">--}}
                {{--                                <div>--}}
                {{--                                    <div class="svg">@svg('images/pictos/header-manage.svg', '')</div>--}}
                {{--                                    {{  __('Header')  }}--}}
                {{--                                </div>--}}

                {{--                                <div class="ml-1">--}}
                {{--                                    <div class="svg">@svg('images/pictos/down-arrow.svg', '')</div>--}}
                {{--                                </div>--}}
                {{--                            </button>--}}
                {{--                        </x-slot>--}}

                {{--                        <x-slot name="content">--}}
                {{--                            <x-dropdown-link :href="route('header-manage')">--}}
                {{--                                {{ __('Manage header') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                            <x-dropdown-link :href="route('add-tab')">--}}
                {{--                                {{ __('Nouvel onglet') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                        </x-slot>--}}
                {{--                    </x-dropdown>--}}
                {{--                </div>--}}

                {{--                <!-- Nav Footer -->--}}
                {{--                <div class="hidden sm:flex sm:items-center sm:ml-6">--}}
                {{--                    <x-dropdown align="center" width="48">--}}
                {{--                        <x-slot name="trigger">--}}
                {{--                            <button--}}
                {{--                                class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">--}}
                {{--                                <div>--}}
                {{--                                    <div class="svg">@svg('images/pictos/footer-manage.svg', '')</div>--}}
                {{--                                    {{  __('Footer')  }}--}}
                {{--                                </div>--}}

                {{--                                <div class="ml-1">--}}
                {{--                                    <div class="svg">@svg('images/pictos/down-arrow.svg', '')</div>--}}
                {{--                                </div>--}}
                {{--                            </button>--}}
                {{--                        </x-slot>--}}

                {{--                        <x-slot name="content">--}}
                {{--                            <x-dropdown-link :href="route('footer-manage')">--}}
                {{--                                {{ __('Manage footer') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                            <x-dropdown-link :href="route('add-item')">--}}
                {{--                                {{ __('Nouvel espace') }}--}}
                {{--                            </x-dropdown-link>--}}
                {{--                        </x-slot>--}}
                {{--                    </x-dropdown>--}}
                {{--                </div>--}}

                {{--                <div class="vr"></div>--}}

                {{--                <!-- Settings Dropdown -->--}}
{{--                                <div class="hidden sm:flex sm:items-right sm:ml-6">--}}
{{--                                    <x-dropdown align="right" width="48">--}}
{{--                                        <x-slot name="trigger">--}}
{{--                                            <button--}}
{{--                                                class="flex align-items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">--}}
{{--                                                <div>--}}
{{--                                                    <div class="svg">@svg('images/pictos/user-settings.svg', '')</div>--}}
{{--                                                    {{ Auth::user()->name }}--}}
{{--                                                </div>--}}

{{--                                                <div class="ml-1">--}}
{{--                                                    <div class="svg">@svg('images/pictos/down-arrow.svg', '')</div>--}}
{{--                                                </div>--}}
{{--                                            </button>--}}
{{--                                        </x-slot>--}}

{{--                                        <x-slot name="content">--}}
{{--                                            <!-- Authentication -->--}}
{{--                                                            <form method="POST" action="{{ route('logout') }}">--}}
{{--                                                                @csrf--}}

{{--                                                                <x-dropdown-link :href="route('logout')"--}}
{{--                                                                                 onclick="event.preventDefault();--}}
{{--                                                                                this.closest('form').submit();">--}}
{{--                                                                    {{ __('Déconnexion') }}--}}
{{--                                                                </x-dropdown-link>--}}
{{--                                                            </form>--}}
{{--                                            <form method="POST" action="{{ route('password.update') }}">--}}
{{--                                                @csrf--}}

{{--                                                <x-dropdown-link :href="route('changePassword')">--}}
{{--                                                    {{ __('Modifier mot de passe') }}--}}
{{--                                                </x-dropdown-link>--}}
{{--                                            </form>--}}
{{--                                        </x-slot>--}}
{{--                                    </x-dropdown>--}}
{{--                                </div>--}}

                {{--                <!-- Hamburger -->--}}
                {{--                <div class="-mr-2 flex items-right sm:hidden">--}}
                {{--                    <button @click="open = ! open"--}}
                {{--                            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">--}}
                {{--                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">--}}
                {{--                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"--}}
                {{--                                  stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
                {{--                                  d="M4 6h16M4 12h16M4 18h16"/>--}}
                {{--                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"--}}
                {{--                                  stroke-linecap="round"--}}
                {{--                                  stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>--}}
                {{--                        </svg>--}}
                {{--                    </button>--}}
                {{--                </div>--}}
                {{--            </div>--}}
                {{--        </div>--}}

                {{--        <!-- Responsive Navigation Menu -->--}}
                {{--        <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">--}}
                {{--            <div class="pt-2 pb-3 space-y-1">--}}
                {{--                <x-responsive-nav-link :active="request()->routeIs('dashboard')" :href="route('dashboard')">--}}
                {{--                    {{ __('Dashboard') }}--}}
                {{--                </x-responsive-nav-link>--}}
                {{--            </div>--}}

                {{--            <!-- Responsive Settings Options -->--}}
                {{--            <div class="pt-4 pb-1 border-t border-gray-200">--}}
                {{--                <div class="mt-3 space-y-1">--}}
                {{--                    <x-responsive-nav-link :href="route('contents-manage')">--}}
                {{--                        {{ __('Manage contenus') }}--}}
                {{--                    </x-responsive-nav-link>--}}
                {{--                </div>--}}
                {{--            </div>--}}
                {{--            <div class="pt-4 pb-1 border-t border-gray-200">--}}
                {{--                <div class="mt-3 space-y-1">--}}
                {{--                    <x-responsive-nav-link :href="route('posts-manage')">--}}
                {{--                        {{ __('Manage articles') }}--}}
                {{--                    </x-responsive-nav-link>--}}
                {{--                </div>--}}
                {{--            </div>--}}
                {{--            <div class="pt-4 pb-1 border-t border-gray-200">--}}
                {{--                <div class="mt-3 space-y-1">--}}
                {{--                    <x-responsive-nav-link :href="route('products-manage')">--}}
                {{--                        {{ __('Manage produits') }}--}}
                {{--                    </x-responsive-nav-link>--}}
                {{--                </div>--}}
                {{--            </div>--}}
                {{--            <div class="pt-4 pb-1 border-t border-gray-200">--}}
                {{--                <div class="mt-3 space-y-1">--}}
                {{--                    <x-responsive-nav-link :href="route('agence-manage')">--}}
                {{--                        {{ __('Manage agences') }}--}}
                {{--                    </x-responsive-nav-link>--}}
                {{--                </div>--}}
                {{--            </div>--}}
                {{--            <div class="pt-4 pb-1 border-t border-gray-200">--}}
                {{--                <div class="mt-3 space-y-1">--}}
                {{--                    <x-responsive-nav-link :href="route('chantiers-manage')">--}}
                {{--                        {{ __('Manage chantiers') }}--}}
                {{--                    </x-responsive-nav-link>--}}
                {{--                </div>--}}
                {{--            </div>--}}
                {{--            <div class="pt-4 pb-1 border-t border-gray-200">--}}
                {{--                <div class="mt-3 space-y-1">--}}
                {{--                    <x-responsive-nav-link :href="route('activity-manage')">--}}
                {{--                        {{ __('Manage activités') }}--}}
                {{--                    </x-responsive-nav-link>--}}
                {{--                </div>--}}
                {{--            </div>--}}
                {{--            <div class="pt-4 pb-1 border-t border-gray-200">--}}
                {{--                <div class="mt-3 space-y-1">--}}
                {{--                    <x-responsive-nav-link :href="route('team-manage')">--}}
                {{--                        {{ __('Manage équipes') }}--}}
                {{--                    </x-responsive-nav-link>--}}
                {{--                </div>--}}
                {{--            </div>--}}
                {{--            --}}{{--            <div class="pt-4 pb-1 border-t border-gray-200">--}}
                {{--            --}}{{--                <div class="mt-3 space-y-1">--}}
                {{--            --}}{{--                    <x-responsive-nav-link :href="route('employees-manage')">--}}
                {{--            --}}{{--                        {{ __('Manage collaborateurs') }}--}}
                {{--            --}}{{--                    </x-responsive-nav-link>--}}
                {{--            --}}{{--                </div>--}}
                {{--            --}}{{--            </div>--}}
                {{--            <div class="pt-4 pb-1 border-t border-gray-200">--}}
                {{--                <div class="mt-3 space-y-1">--}}
                {{--                    <x-responsive-nav-link :href="route('jumbotrons-manage')">--}}
                {{--                        {{ __('Manage jumbotron') }}--}}
                {{--                    </x-responsive-nav-link>--}}
                {{--                </div>--}}
                {{--            </div>--}}
                {{--            <div class="pt-4 pb-1 border-t border-gray-200">--}}
                {{--                <div class="mt-3 space-y-1">--}}
                {{--                    <x-responsive-nav-link :href="route('header-manage')">--}}
                {{--                        {{ __('Manage header') }}--}}
                {{--                    </x-responsive-nav-link>--}}
                {{--                </div>--}}
                {{--            </div>--}}
                {{--            <div class="pt-4 pb-1 border-t border-gray-200">--}}
                {{--                <div class="mt-3 space-y-1">--}}
                {{--                    <x-responsive-nav-link :href="route('footer-manage')">--}}
                {{--                        {{ __('Manage footer') }}--}}
                {{--                    </x-responsive-nav-link>--}}
                {{--                </div>--}}
                {{--            </div>--}}
                {{--            <div class="pt-4 pb-1 border-t border-gray-200">--}}
                {{--                <div class="px-4">--}}
                {{--                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>--}}
                {{--                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>--}}
                {{--                </div>--}}

                {{--                <div class="mt-3 space-y-1">--}}
                {{--                    <!-- Authentication -->--}}
                {{--                    <form method="POST" action="{{ route('logout') }}">--}}
                {{--                        @csrf--}}

                {{--                        <x-responsive-nav-link :href="route('logout')"--}}
                {{--                                               onclick="event.preventDefault();--}}
                {{--                                        this.closest('form').submit();">--}}
                {{--                            {{ __('Déconnexion') }}--}}
                {{--                        </x-responsive-nav-link>--}}
                {{--                        <x-responsive-nav-link :href="route('changePassword')">--}}
                {{--                            {{ __('Modifier mot de passe') }}--}}
                {{--                        </x-responsive-nav-link>--}}
                {{--                    </form>--}}
                {{--                </div>--}}
            </div>
        </div>
    </div>
</nav>
