<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bienvenue le Backoffice Groupe MO') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden  sm:rounded-lg">
                <div class="p-6 bg-white text-xl font-semibold">Bonjour {{ Auth::user()->name }},</div>
                <div class="p-6 bg-white">
                    Vous êtes connecté, bienvenue sur votre backoffice !<br>
                Vous pouvez des à présent naviguer dans les onglets pour mettre à jour le site.
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
