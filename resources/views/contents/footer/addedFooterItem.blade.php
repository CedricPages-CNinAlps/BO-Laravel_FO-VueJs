<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'un item au Footer') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
            Nouvel item : {{ $newFooterItem['item'] }}
        </h1>

        <h2 class="font-semibold text-l text-gray-800 leading-tight">
            Informations générales
        </h2>

        <div class="row g-3">
            <div class="col-sm-12">
                <h3>Nom de l'item</h3>
                <p class="up rounded-md shadow-md">{{ $newFooterItem['item'] }}</p>
            </div>

            <div class="col-sm-12">
                <h3>Contenu de l'item</h3>
                <p class="up rounded-md shadow-md">{{ $newFooterItem['content'] }}</p>
            </div>

            <hr class="my-5">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Pour l'adresse
            </h2>

            <div class="col-sm-4">
                <h3>N° et rue</h3>
                <p class="up rounded-md shadow-md">{{ $newFooterItem['street'] }}</p>
            </div>

            <div class="col-sm-4">
                <h3>Ville</h3>
                <p class="up rounded-md shadow-md">{{ $newFooterItem['city'] }}</p>
            </div>

            <div class="col-sm-4">
                <h3>Pays</h3>
                <p class="up rounded-md shadow-md">{{ $newFooterItem['country'] }}</p>
            </div>

            <hr class="my-5">

            <section class="container text-center">
            <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/footer/manage" style="margin-bottom: 40px"> Retour à la synthèse</a>
            </section>

        </div>


    </section>

</x-app-layout>
