<style>

    .comeback {
        margin: 20px;
        color: white !important;
        text-transform: uppercase;
        font-weight: bold !important;
    }

</style>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'un onglet au Header') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nouvel onglet : {{ $newTab['onglet'] }}
        </h2>

        <h3 class="font-semibold text-xl text-gray-800 leading-tight">General activity information</h3>
        <div class="row g-3">
            <div class="col-sm-6">
                <h3>Name</h3>
                <p>{{ $newTab['onglet'] }}</p>
            </div>

            <div class="col-sm-6">
                <h3>Localisation</h3>
                <p>{{ $newTab['route'] }}</p>
            </div>


            <hr class="my-4">

            <section class="container text-center">
            <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/header/manage" style="margin-bottom: 40px"> Retour à la synthèse</a>
            </section>

        </div>


    </section>

</x-app-layout>
