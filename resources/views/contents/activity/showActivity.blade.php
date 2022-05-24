<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface de lecture d\'une activité') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
            Activité : {{ $showActivity['name'] }}
        </h1>

        <div class="row g-3">
            <div class="col-sm-12">
                <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('activity-manage') }}"
                   style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
            </div>
        </div>

        <h2 class="font-semibold text-l text-gray-800 leading-tight">
            Informations générales
        </h2>

        <div class="row g-3">
            <div class="col-sm-12">
                <h3>Nom de l'activité</h3>
                <p class="up rounded-md shadow-md">{{ $showActivity['name'] }}</p>
            </div>

            <div class="col-sm-12">
                <h3>Description de l'activité</h3>
                <textarea class="up rounded-md shadow-md" id="preview" style="height: 1000px; max-width: 1300px">{{ $showActivity['description'] }}</textarea>
            </div>

        </div>

        <hr class="my-5">

        <h2 class="font-semibold text-l text-gray-800 leading-tight">
            Informations complémentaires
        </h2>

        <div class="row g-3">
            <div class="col-sm-12">
                <h3>Nom de l'activité pour la homepage</h3>
                <p class="up rounded-md shadow-md">{{ $showActivity['homeName'] }}</p>
            </div>
        </div>

        <hr class="my-5">

        <div class="row g-3">
            <div class="col-sm-12">
                <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('activity-manage') }}"
                   style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
            </div>
        </div>


    </section>

</x-app-layout>
