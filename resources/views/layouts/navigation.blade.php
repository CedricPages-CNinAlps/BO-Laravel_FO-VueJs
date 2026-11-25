<div x-data="{ open: false }" class="bo-entete">
    <!-- Primary Navigation Menu -->
    <div class="flex mx-auto px-2 sm:px-4 lg:px-6" style="max-width: fit-content !important;">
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
                @case(config('groupemo.roles.super'))
                Super administrateur
                <div style="color: var(--vert); font-size: smaller; font-weight: bold; padding-bottom: 10px">Tous les droits sans restriction
                </div>
                    @if( config('app.name') === 'Preprod Groupe MO')
                <a href="https://preprod-shop.groupe-mo.fr/fr/" title="Site preprod MO-Shop du Groupe MO" target="_blank"
                   style="color: var(--orange-texte); font-weight: bold;  border: dashed var(--orange-texte);
                   padding: 5px 20px 5px 20px; background-color: var(--jaune)"
                >MO-SHOP Preprod</a>
                <a href="https://www.preprod-shop.groupe-mo.fr/wuhkymuyuu023cye" title="Backoffice preprod MO-Shop du Groupe MO" target="_blank"
                   style="color: var(--orange-texte); font-weight: bold;  border: dashed var(--orange-texte);
                   padding: 5px 20px 5px 20px; background-color: var(--jaune)"
                >MO-SHOP BO Preprod</a>
                    @else
                        <a href="https://shop.groupe-mo.fr/" title="Site MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--vert); font-weight: bold">MO-SHOP</a>
                        <a href="https://shop.groupe-mo.fr/ruuhaimyzvyjg7iz/index.php" title="Backoffice MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--vert); font-weight: bold">MO-SHOP BO</a>
                    @endif
                @break
                @case(config('groupemo.roles.admin'))
                Administrateur
                <div style="color: var(--jaune); font-size: smaller; font-weight: bold; padding-bottom: 10px">Tous les droits, unique restriction
                    sur la gestion des administrateurs existants
                </div>
                    @if( config('app.name') === 'Preprod Groupe MO')
                        <a href="https://preprod-shop.groupe-mo.fr/fr/" title="Site preprod MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--orange-texte); font-weight: bold;  border: dashed var(--orange-texte);
                   padding: 5px 20px 5px 20px; background-color: var(--jaune)"
                        >MO-SHOP Preprod</a>
                        <a href="https://www.preprod-shop.groupe-mo.fr/wuhkymuyuu023cye" title="Backoffice preprod MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--orange-texte); font-weight: bold;  border: dashed var(--orange-texte);
                   padding: 5px 20px 5px 20px; background-color: var(--jaune)"
                        >MO-SHOP BO Preprod</a>
                    @else
                        <a href="https://shop.groupe-mo.fr/" title="Site MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--vert); font-weight: bold">MO-SHOP</a>
                        <a href="https://shop.groupe-mo.fr/ruuhaimyzvyjg7iz/index.php" title="Backoffice MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--vert); font-weight: bold">MO-SHOP BO</a>
                    @endif
                @break
                @case(config('groupemo.roles.editor'))
                Editeur
                <div style="color: var(--orange); font-size: smaller; font-weight: bold; padding-bottom: 10px">Droit uniquement d'écriture</div>
                    @if( config('app.name') === 'Preprod Groupe MO')
                        <a href="https://preprod-shop.groupe-mo.fr/fr/" title="Site preprod MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--orange-texte); font-weight: bold;  border: dashed var(--orange-texte);
                   padding: 5px 20px 5px 20px; background-color: var(--jaune)"
                        >MO-SHOP Preprod</a>
                        <a href="https://www.preprod-shop.groupe-mo.fr/wuhkymuyuu023cye" title="Backoffice preprod MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--orange-texte); font-weight: bold;  border: dashed var(--orange-texte);
                   padding: 5px 20px 5px 20px; background-color: var(--jaune)"
                        >MO-SHOP BO Preprod</a>
                    @else
                        <a href="https://shop.groupe-mo.fr/" title="Site MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--vert); font-weight: bold">MO-SHOP</a>
                        <a href="https://shop.groupe-mo.fr/ruuhaimyzvyjg7iz/index.php" title="Backoffice MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--vert); font-weight: bold">MO-SHOP BO</a>
                    @endif
                @break
                @case(config('groupemo.roles.rh'))
                RH
                <div style="color: var(--orange); font-size: smaller; font-weight: bold; padding-bottom: 10px">Droit uniquement d'écriture</div>
                    @if( config('app.name') === 'Preprod Groupe MO')
                        <a href="https://preprod-shop.groupe-mo.fr/fr/" title="Site preprod MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--orange-texte); font-weight: bold;  border: dashed var(--orange-texte);
                   padding: 5px 20px 5px 20px; background-color: var(--jaune)"
                        >MO-SHOP Preprod</a>
                    @else
                        <a href="https://shop.groupe-mo.fr/" title="Site MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--vert); font-weight: bold">MO-SHOP</a>
                    @endif
                @break
                @case(config('groupemo.roles.reader'))
                Lecteur
                <div style="color: var(--orange-texte); font-size: smaller; font-weight: bold; padding-bottom: 10px">Droit uniquement de consultation
                </div>
                    @if( config('app.name') === 'Preprod Groupe MO')
                        <a href="https://preprod-shop.groupe-mo.fr/fr/" title="Site preprod MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--orange-texte); font-weight: bold;  border: dashed var(--orange-texte);
                   padding: 5px 20px 5px 20px; background-color: var(--jaune)"
                        >MO-SHOP Preprod</a>
                    @else
                        <a href="https://shop.groupe-mo.fr/" title="Site MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--vert); font-weight: bold">MO-SHOP</a>
                    @endif
                @break
                @case(config('groupemo.roles.commerce'))
                Commercial
                <div style="color: var(--orange-texte); font-size: smaller; font-weight: bold; padding-bottom: 10px">Droit uniquement de consultation
                </div>
                    @if( config('app.name') === 'Preprod Groupe MO')
                        <a href="https://preprod-shop.groupe-mo.fr/fr/" title="Site preprod MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--orange-texte); font-weight: bold;  border: dashed var(--orange-texte);
                   padding: 5px 20px 5px 20px; background-color: var(--jaune)"
                        >MO-SHOP Preprod</a>
                        <a href="https://www.preprod-shop.groupe-mo.fr/wuhkymuyuu023cye" title="Backoffice preprod MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--orange-texte); font-weight: bold;  border: dashed var(--orange-texte);
                   padding: 5px 20px 5px 20px; background-color: var(--jaune)"
                        >MO-SHOP BO Preprod</a>
                    @else
                        <a href="https://shop.groupe-mo.fr/" title="Site MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--vert); font-weight: bold">MO-SHOP</a>
                        <a href="https://shop.groupe-mo.fr/ruuhaimyzvyjg7iz/index.php" title="Backoffice MO-Shop du Groupe MO" target="_blank"
                           style="color: var(--vert); font-weight: bold">MO-SHOP BO</a>
                    @endif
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
