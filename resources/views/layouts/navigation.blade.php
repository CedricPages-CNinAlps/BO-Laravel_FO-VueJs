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
                                    <a class="nav-link" aria-current="page" href="https://preprod.groupe-mo.fr/"
                                       target="_blank">
                                        @svg('images/pictos/web.svg', '')
                                        {{ __('SITEWEB') }}
                                    </a>
                                </li>

                                @if(Auth::user()->role === "superAdmin" || Auth::user()->role === "admin" || Auth::user()->role === 'topAdmin')
                                    <div class="vr"></div>

                                    <!-- Nav Users -->
                                    <li class="nav-item bg-lg">
                                        <a class="nav-link" aria-current="page" href="{{ route('users-manage') }}">
                                            @svg('images/pictos/user-manage.svg', '')
                                            {{ __('Users') }}
                                        </a>
                                    </li>
                                @endif

                                <div class="vr"></div>

                                <!-- Nav Images -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('pictures.index') }}">
                                        @svg('images/pictos/images-manage.svg', '')
                                        {{ __('Images') }}
                                    </a>
                                </li>

                                <!-- Nav Videos -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('videos.index') }}">
                                        @svg('images/pictos/videos-manage.svg', '')
                                        {{ __('Videos') }}
                                    </a>
                                </li>

                                <div class="vr"></div>

                                <!-- Nav Jumbotrons -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('jumbotrons-manage') }}">
                                        @svg('images/pictos/jumbotrons-manage.svg', '')
                                        {{ __('Jumbotrons') }}
                                    </a>
                                </li>

                                <!-- Nav Contenus -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('contents-manage') }}">
                                        @svg('images/pictos/contents-manage.svg', '')
                                        {{ __('Contenus') }}
                                    </a>
                                </li>

                                <!-- Nav Articles -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('posts-manage') }}">
                                        @svg('images/pictos/articles-manage.svg', '')
                                        {{ __('Articles') }}
                                    </a>
                                </li>

                                <!-- Nav Products -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('products-manage') }}">
                                        @svg('images/pictos/products-manage.svg', '')
                                        {{ __('Produits') }}
                                    </a>
                                </li>

                                <!-- Nav Agencies -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('agence-manage') }}">
                                        @svg('images/pictos/agencies-manage.svg', '')
                                        {{ __('Agences') }}
                                    </a>
                                </li>

                                <!-- Nav Chantiers -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('chantiers-manage') }}">
                                        @svg('images/pictos/construction-sites-manage.svg', '')
                                        {{ __('Chantiers') }}
                                    </a>
                                </li>

                                <!-- Nav Activity -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('activity-manage') }}">
                                        @svg('images/pictos/activities-manage.svg', '')
                                        {{ __('Activités') }}
                                    </a>
                                </li>

                                <!-- Nav Teams -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('teams-manage') }}">
                                        @svg('images/pictos/teams-manage.svg', '')
                                        {{ __('Equipes') }}
                                    </a>
                                </li>

                                @if(Auth::user()->role === "superAdmin" || Auth::user()->role === "admin" || Auth::user()->role === 'topAdmin')
                                    <div class="vr"></div>

                                    <!-- Nav Affirmations Contacts -->
                                    <li class="nav-item bg-lg">
                                        <a class="nav-link" aria-current="page"
                                           href="{{ route('servicescontacts-manage') }}">
                                            @svg('images/pictos/affirmation.svg', '')
                                            {{ __('Contact') }}
                                        </a>
                                    </li>

                                    <!-- Nav Archive Mail Formulaire de Contacts -->
                                    <li class="nav-item bg-lg">
                                        <a class="nav-link" aria-current="page" href="{{ route('archives-manage') }}">
                                            @svg('images/pictos/archive.svg', '')
                                            {{ __('Archive') }}
                                        </a>
                                    </li>

                                    <div class="vr"></div>

                                    <!-- Nav Header -->
                                    <li class="nav-item bg-lg">
                                        <a class="nav-link" aria-current="page" href="{{ route('header-manage') }}">
                                            @svg('images/pictos/header-manage.svg', '')
                                            {{ __('Header') }}
                                        </a>
                                    </li>

                                    <!-- Nav Footer -->
                                    <li class="nav-item bg-lg">
                                        <a class="nav-link" aria-current="page" href="{{ route('footer-manage') }}">
                                            @svg('images/pictos/footer-manage.svg', '')
                                            {{ __('Footer') }}
                                        </a>
                                    </li>
                                @endif

                                <div class="vr"></div>

                                <!-- Nav Gestion User -->
                                <li class="nav-item bg-lg">
                                    <a class="nav-link" aria-current="page" href="{{ route('changePassword') }}">
                                        @svg('images/pictos/user-settings.svg', '')
                                        Setting
                                    </a>
                                </li>

                                <li class="nav-item bg-lg">
                                    <!-- Authentication -->
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf

                                        <x-dropdown-link :href="route('logout')"
                                                         onclick="event.preventDefault();
                                                             this.closest('form').submit();"
                                        >
                                            @svg('images/pictos/exit-to-app.svg', '')
                                            {{ __('Déconnexion') }} <p id="user">{{ Auth::user()->name }}</p>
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
