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
                <div style="color: #079e39; font-size: smaller; font-weight: bold; padding-bottom: 10px">Tous les droits sans restriction
                </div>
                <a href="https://preprod-shop.groupe-mo.fr/" title="Shop Groupe MO" target="_blank"
                   style="color: #E63B11; font-weight: bold;  border: dashed #E63B11;
                   padding: 5px 20px 5px 20px; background-color: #FFD51A"
                >SHOP</a>
                <a href="https://www.preprod-shop.groupe-mo.fr/wuhkymuyuu023cye" title="Shop Groupe MO" target="_blank"
                   style="color: #E63B11; font-weight: bold;  border: dashed #E63B11;
                   padding: 5px 20px 5px 20px; background-color: #FFD51A"
                >SHOP BO</a>
                @break
                @case(env('USER_ADMIN'))
                Administrateur
                <div style="color: #FFD51A; font-size: smaller; font-weight: bold">Tous les droits, unique restriction
                    sur la gestion des administrateurs existants
                </div>
                    <a href="https://preprod-shop.groupe-mo.fr/" title="Shop Groupe MO" target="_blank"
                       style="color: #E63B11; font-weight: bold;  border: dashed #E63B11;
                   padding: 5px 20px 5px 20px; background-color: #FFD51A"
                    >SHOP</a>
                    <a href="https://www.preprod-shop.groupe-mo.fr/wuhkymuyuu023cye" title="Shop Groupe MO" target="_blank"
                       style="color: #E63B11; font-weight: bold;  border: dashed #E63B11;
                   padding: 5px 20px 5px 20px; background-color: #FFD51A"
                    >SHOP BO</a>
                @break
                @case(env('USER_EDITOR'))
                Editeur
                <div style="color: #DC9F2A; font-size: smaller; font-weight: bold">Droit uniquement d'écriture</div>
                @break
                @case(env('USER_RH'))
                RH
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
    </div>
</div>
