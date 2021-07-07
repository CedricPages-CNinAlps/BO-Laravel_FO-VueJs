<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation de modification de l\'item') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/footer/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">Item {{$updateFooterItem['item']}} mis à
            jour</h1>

        <div>
            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>
            <div class="row g-3">
                <div class="col-sm-12 font-semibold text-l text-gray-800 leading-tight">
                    <h3>Nom de l'item</h3>
                    <p class="up rounded-md shadow-md">{{$updateFooterItem['item']}}</p>
                </div>

                <div class="col-sm-12 font-semibold text-l text-gray-800 leading-tight">
                    <h3>Contenu</h3>
                    <p class="up rounded-md shadow-md">{{$updateFooterItem['content']}}</p>
                </div>


                <hr class="my-5">

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Pour l'adresse
                </h2>

                <div class="col-sm-4">
                    <h3>N° et rue</h3>
                    <p class="up rounded-md shadow-md">{{ $updateFooterItem['street'] }}</p>
                </div>

                <div class="col-sm-4">
                    <h3>Ville</h3>
                    <p class="up rounded-md shadow-md">{{ $updateFooterItem['city'] }}</p>
                </div>

                <div class="col-sm-4">
                    <h3>Pays</h3>
                    <p class="up rounded-md shadow-md">{{ $updateFooterItem['country'] }}</p>
                </div>

            </div>
            <hr class="my-5">

        </div>
    </section>
    <div class="container text-center">
        <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
        <form class="delete-item" action="/bo-groupe-mo/footer/delete/{{$updateFooterItem['id']}}"
              method="post">
            @method('DELETE')
            @csrf
            <x-button class="ml-3 btn btn-danger" type="submit">{{ __('Supprimer') }}</x-button>
        </form>
    </div>
</x-app-layout>
