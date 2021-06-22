<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'une ville de chantier') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
            Nouveau chantier : {{ $newChantier['name'] }}
        </h1>

        <h2 class="font-semibold text-l text-gray-800 leading-tight">
            Informations générales
        </h2>

        <div class="row g-3">
            <div class="col-sm-6">
                <h3>Agence distributrice</h3>
                <p class="up rounded-md shadow-md">{{ $newChantier['agence'] }}</p>
            </div>

            <div class="col-sm-6">
                <h3>Ville du chantier</h3>
                <p class="up rounded-md shadow-md">{{ $newChantier['localisation'] }}</p>
            </div>

            <div class="col-sm-6">
                <h3>Latitude</h3>
                <p class="up rounded-md shadow-md">{{ $newChantier['latitude'] }}</p>
            </div>

            <div class="col-sm-6">
                <h3>Longitude</h3>
                <p class="up rounded-md shadow-md">{{ $newChantier['longitude'] }}</p>
            </div>

        </div>

        <hr class="my-5">

        <section class="container text-center">
            <a class="comeback btn btn-primary" role="button" type="button"
               href="/bo-groupe-mo/chantier/manage" style="margin-bottom: 40px"> Retour à la synthèse</a>
        </section>


    </section>

</x-app-layout>
