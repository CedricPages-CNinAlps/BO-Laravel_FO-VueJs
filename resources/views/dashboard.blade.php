<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bienvenue le Backoffice Groupe Démo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden  sm:rounded-lg">
                @if( config('app.name') === 'Preprod Groupe MO')
                    <h2 style="color: red; border: dashed red;margin: auto;">PREPRODUCTION</h2><br>
                @endif
                <h3>Bonjour {{ Auth::user()->name }},</h3>
                <div class="p-6 bg-white">
                    Vous êtes connecté, bienvenue sur votre backoffice !<br>
                    @if(Auth::user()->role === 'superAdmin')
                        Vous pouvez des à présent naviguer dans les onglets pour mettre à jour le site car vous avec un
                        rôle de <br><br><br>
                        <div class="p-6 bg-white text-xl font-semibold"><strong><u>Super administrateur</u></strong>
                        </div>
                    @elseif(Auth::user()->role !== 'reader')
                        Vous pouvez des à présent naviguer dans les onglets pour mettre à jour une partie des
                        informations du site car vous avec un rôle
                        @switch(Auth::user()->role)
                            @case (Auth::user()->role === 'admin')
                                d'
                                @break
                            @case (Auth::user()->role === 'editor')
                                d'
                                @break
                            @case (Auth::user()->role === 'rh')
                                de
                                @break
                                @endswitch
                        <br><br><br>
                        <div class="p-6 bg-white text-xl font-semibold"><strong><u>
                                    @switch(Auth::user()->role)
                                        @case (Auth::user()->role === 'admin')
                                            Administrateur
                                            @break
                                        @case (Auth::user()->role === 'editor')
                                            Editeur
                                            @break
                                        @case (Auth::user()->role === 'rh')
                                            RH
                                            @break
                                    @endswitch
                                </u></strong></div>
                    @else
                        Vous pouvez des à présent naviguer dans les onglets pour consulter les informations du site car
                        vous avec un rôle de <br><br><br>
                        <div class="p-6 bg-white text-xl font-semibold"><strong><u>Lecteur</u></strong></div>
                    @endif

                </div>
            </div>

            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.rh'))
                <div style="display: flex; flex-direction: column; align-items: center">
                    <h3>Données statistiques du site en plus de Matomo</h3>
                    <iframe class="rapportGoogle"
                            src="https://datastudio.google.com/embed/reporting/6a29f87a-5e43-4178-bd7f-31d650ddc869/page/oRovC"
                            frameborder="0" style="border:0; box-shadow: 0px 0px 4px 4px lightgrey;"
                            allowfullscreen></iframe>
                </div>
            @endif

        </div>
    </div>

</x-app-layout>
