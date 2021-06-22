<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'un collaborateur') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
            Nouveau : {{ $newEmployee['last_name'] }} {{ $newEmployee['first_name'] }}
        </h1>

        <h2 class="font-semibold text-l text-gray-800 leading-tight">
            Informations générales
        </h2>

        <div class="row g-3">
            <div class="col-sm-3">
                <h3>Equipe</h3>
                <p class="up rounded-md shadow-md">{{ $newEmployee['teams_id'] }}</p>
            </div>

            <div class="col-sm-3">
                <h3>Prénom</h3>
                <p class="up rounded-md shadow-md">{{ $newEmployee['first_name'] }}</p>
            </div>

            <div class="col-sm-3">
                <h3>Nom</h3>
                <p class="up rounded-md shadow-md">{{ $newEmployee['last_name'] }}</p>
            </div>

            <div class="col-sm-3">
                <h3>Fonction</h3>
                <p class="up rounded-md shadow-md">{{ $newEmployee['function'] }}</p>
            </div>

            <div class="col-sm-6">
                <h3>Lien du portrait</h3>
                <p class="up rounded-md shadow-md">{{ $newEmployee['img'] }}</p>
            </div>


            <div class="col-sm-6">
                <h3>Description du portrait</h3>
                <p class="up rounded-md shadow-md">{{ $newEmployee['alt'] }}</p>
            </div>

            <div class="col-sm-6">
                <h3>Visuel</h3>
                <img class="up rounded-md shadow-md" src="{{ $newEmployee['img'] }}">
            </div>

        </div>

        <hr class="my-5">

        <section class="container text-center">
            <a class="comeback btn btn-primary" role="button" type="button"
               href="/bo-groupe-mo/employee/manage" style="margin-bottom: 40px"> Retour à la synthèse</a>
        </section>


    </section>

</x-app-layout>
