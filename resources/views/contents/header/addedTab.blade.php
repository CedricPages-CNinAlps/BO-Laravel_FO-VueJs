<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'un onglet au Header') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
                Nouvel onglet : {{ $newTab['onglet'] }}
            </h1>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>

            <div class="row g-3">
                <div class="col-sm-4">
                    <h3>Name</h3>
                    <p class="up rounded-md shadow-md">{{ $newTab['onglet'] }}</p>
                </div>

                <div class="col-sm-4">
                    <h3>Localisation</h3>
                    <p class="up rounded-md shadow-md">{{ $newTab['route'] }}</p>
                </div>

                <div class="col-sm-4">
                    <h3>Icon</h3>
                    <p class="up rounded-md shadow-md">{{ $newTab['icon'] }}</p>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <a class="comeback btn btn-primary" role="button" type="button"
                           href="/bo-groupe-mo/header/manage"
                           style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                    </div>
                    <div class="col-sm-6">
                        <a class="btn comeback btn-success" role="button" type="button"
                           href="/bo-groupe-mo/header/edit/{{$newTab['id']}}" style="color: white">Modifier le nouvel
                            ajout</a>
                    </div>
                    <div class="col-sm-12">
                        <x-bo.delete-form class="delete-header" action="/bo-groupe-mo/header/delete/{{$newTab['id']}}" button="btn btn-danger"/>
                    </div>

                </div>

            </div>

        @else
            <x-bo.no-access/>
        @endif
    </section>

</x-app-layout>
