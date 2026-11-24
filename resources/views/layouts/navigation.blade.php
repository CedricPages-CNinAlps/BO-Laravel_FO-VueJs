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
                {{ __('Backoffice Groupe Démo') }}
            </h1>
            @if( config('app.name') === 'Preprod Groupe MO')
                <div style="color: red; border: dashed red; font-weight: bold">PREPRODUCTION</div><br>
            @endif
            Utilisateur : {{ Auth::user()->name }} -
            @switch(Auth::user()->role)
                @case(config('groupemo.roles.super'))
                Super administrateur
                <div style="color: #079e39; font-size: smaller; font-weight: bold; padding-bottom: 10px">Tous les droits sans restriction
                </div>
                    @if( config('app.name') === 'Preprod Groupe MO')
                <a href="https://preprod-boutique.groupe-demo.example/fr/" title="Site preprod Démo-Shop du Groupe Démo" target="_blank"
                   style="color: #E63B11; font-weight: bold;  border: dashed #E63B11;
                   padding: 5px 20px 5px 20px; background-color: #FFD51A"
                >DÉDÉMO-SHOP Preprod</a>
                <a href="https://www.preprod-boutique.groupe-demo.example/wuhkymuyuu023cye" title="Backoffice preprod Démo-Shop du Groupe Démo" target="_blank"
                   style="color: #E63B11; font-weight: bold;  border: dashed #E63B11;
                   padding: 5px 20px 5px 20px; background-color: #FFD51A"
                >DÉDÉMO-SHOP BO Preprod</a>
                    @else
                        <a href="https://boutique.groupe-demo.example/" title="Site Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #079e39; font-weight: bold">DÉDÉMO-SHOP</a>
                        <a href="https://boutique.groupe-demo.example/ruuhaimyzvyjg7iz/index.php" title="Backoffice Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #079e39; font-weight: bold">DÉDÉMO-SHOP BO</a>
                    @endif
                @break
                @case(config('groupemo.roles.admin'))
                Administrateur
                <div style="color: #FFD51A; font-size: smaller; font-weight: bold; padding-bottom: 10px">Tous les droits, unique restriction
                    sur la gestion des administrateurs existants
                </div>
                    @if( config('app.name') === 'Preprod Groupe MO')
                        <a href="https://preprod-boutique.groupe-demo.example/fr/" title="Site preprod Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #E63B11; font-weight: bold;  border: dashed #E63B11;
                   padding: 5px 20px 5px 20px; background-color: #FFD51A"
                        >DÉDÉMO-SHOP Preprod</a>
                        <a href="https://www.preprod-boutique.groupe-demo.example/wuhkymuyuu023cye" title="Backoffice preprod Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #E63B11; font-weight: bold;  border: dashed #E63B11;
                   padding: 5px 20px 5px 20px; background-color: #FFD51A"
                        >DÉDÉMO-SHOP BO Preprod</a>
                    @else
                        <a href="https://boutique.groupe-demo.example/" title="Site Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #079e39; font-weight: bold">DÉDÉMO-SHOP</a>
                        <a href="https://boutique.groupe-demo.example/ruuhaimyzvyjg7iz/index.php" title="Backoffice Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #079e39; font-weight: bold">DÉDÉMO-SHOP BO</a>
                    @endif
                @break
                @case(config('groupemo.roles.editor'))
                Editeur
                <div style="color: #DC9F2A; font-size: smaller; font-weight: bold; padding-bottom: 10px">Droit uniquement d'écriture</div>
                    @if( config('app.name') === 'Preprod Groupe MO')
                        <a href="https://preprod-boutique.groupe-demo.example/fr/" title="Site preprod Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #E63B11; font-weight: bold;  border: dashed #E63B11;
                   padding: 5px 20px 5px 20px; background-color: #FFD51A"
                        >DÉDÉMO-SHOP Preprod</a>
                        <a href="https://www.preprod-boutique.groupe-demo.example/wuhkymuyuu023cye" title="Backoffice preprod Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #E63B11; font-weight: bold;  border: dashed #E63B11;
                   padding: 5px 20px 5px 20px; background-color: #FFD51A"
                        >DÉDÉMO-SHOP BO Preprod</a>
                    @else
                        <a href="https://boutique.groupe-demo.example/" title="Site Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #079e39; font-weight: bold">DÉDÉMO-SHOP</a>
                        <a href="https://boutique.groupe-demo.example/ruuhaimyzvyjg7iz/index.php" title="Backoffice Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #079e39; font-weight: bold">DÉDÉMO-SHOP BO</a>
                    @endif
                @break
                @case(config('groupemo.roles.rh'))
                RH
                <div style="color: #DC9F2A; font-size: smaller; font-weight: bold; padding-bottom: 10px">Droit uniquement d'écriture</div>
                    @if( config('app.name') === 'Preprod Groupe MO')
                        <a href="https://preprod-boutique.groupe-demo.example/fr/" title="Site preprod Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #E63B11; font-weight: bold;  border: dashed #E63B11;
                   padding: 5px 20px 5px 20px; background-color: #FFD51A"
                        >DÉDÉMO-SHOP Preprod</a>
                    @else
                        <a href="https://boutique.groupe-demo.example/" title="Site Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #079e39; font-weight: bold">DÉDÉMO-SHOP</a>
                    @endif
                @break
                @case(config('groupemo.roles.reader'))
                Lecteur
                <div style="color: #E63B11; font-size: smaller; font-weight: bold; padding-bottom: 10px">Droit uniquement de consultation
                </div>
                    @if( config('app.name') === 'Preprod Groupe MO')
                        <a href="https://preprod-boutique.groupe-demo.example/fr/" title="Site preprod Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #E63B11; font-weight: bold;  border: dashed #E63B11;
                   padding: 5px 20px 5px 20px; background-color: #FFD51A"
                        >DÉDÉMO-SHOP Preprod</a>
                    @else
                        <a href="https://boutique.groupe-demo.example/" title="Site Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #079e39; font-weight: bold">DÉDÉMO-SHOP</a>
                    @endif
                @break
                @case(config('groupemo.roles.commerce'))
                Commercial
                <div style="color: #E63B11; font-size: smaller; font-weight: bold; padding-bottom: 10px">Droit uniquement de consultation
                </div>
                    @if( config('app.name') === 'Preprod Groupe MO')
                        <a href="https://preprod-boutique.groupe-demo.example/fr/" title="Site preprod Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #E63B11; font-weight: bold;  border: dashed #E63B11;
                   padding: 5px 20px 5px 20px; background-color: #FFD51A"
                        >DÉDÉMO-SHOP Preprod</a>
                        <a href="https://www.preprod-boutique.groupe-demo.example/wuhkymuyuu023cye" title="Backoffice preprod Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #E63B11; font-weight: bold;  border: dashed #E63B11;
                   padding: 5px 20px 5px 20px; background-color: #FFD51A"
                        >DÉDÉMO-SHOP BO Preprod</a>
                    @else
                        <a href="https://boutique.groupe-demo.example/" title="Site Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #079e39; font-weight: bold">DÉDÉMO-SHOP</a>
                        <a href="https://boutique.groupe-demo.example/ruuhaimyzvyjg7iz/index.php" title="Backoffice Démo-Shop du Groupe Démo" target="_blank"
                           style="color: #079e39; font-weight: bold">DÉDÉMO-SHOP BO</a>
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
