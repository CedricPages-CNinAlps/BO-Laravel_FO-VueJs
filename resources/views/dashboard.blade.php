<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bienvenue le Backoffice Groupe MO') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden  sm:rounded-lg">
                @if( config('app.name') === 'Preprod Groupe MO')
                    <h2 style="color: red; border: dashed red;margin: 20px 400px 20px 400px;">PREPRODUCTION</h2><br>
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
                        informations du site car vous avec un rôle d' <br><br><br>
                        <div class="p-6 bg-white text-xl font-semibold"><strong><u>
                                    @switch(Auth::user()->role)
                                        @case (Auth::user()->role === 'admin')
                                        Administrateur
                                        @break
                                        @case (Auth::user()->role === 'editor')
                                        Editeur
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
        </div>
    </div>

</x-app-layout>
