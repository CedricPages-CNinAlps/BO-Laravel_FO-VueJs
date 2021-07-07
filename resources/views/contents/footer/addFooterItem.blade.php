<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouvel item au Footer') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="/bo-groupe-mo/footer/manage" style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvel item</h1>

        <form class="newTab" method="POST" action="{{ route('added-item') }}" >
            @csrf
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales
                </h2>
                <div class="row g-3">
                    <div class="col-sm-12">
                        <x-label for="item" class="form-label">Nom de l'item</x-label>
                        <x-input type="text" class="form-control" name="item" placeholder="Nom de l'item" required />
                    </div>

                    <div class="col-sm-12">
                        <x-label for="content" class="form-label">Contenu de l'item <i style="font-size: xx-small">(Facultatif)</i></x-label>
                        <x-input type="text" class="form-control" name="content" placeholder="Contenu de l'item " />
                    </div>

                </div>

                <hr class="my-5">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Pour l'adresse
                </h2>
                <div class="row g-3">
                    <div class="col-sm-4">
                        <x-label for="street" class="form-label">N° et rue <i style="font-size: xx-small">(Facultatif)</i></x-label>
                        <x-input type="text" class="form-control" name="street" placeholder="N° et rue" />
                    </div>

                    <div class="col-sm-4">
                        <x-label for="city" class="form-label">Ville <i style="font-size: xx-small">(Facultatif)</i></x-label>
                        <x-input type="text" class="form-control" name="city" placeholder="Ville" />
                    </div>

                    <div class="col-sm-4">
                        <x-label for="country" class="form-label">Pays <i style="font-size: xx-small">(Facultatif)</i></x-label>
                        <x-input type="text" class="form-control" name="country" placeholder="Pays" />
                    </div>

                </div>

                <hr class="my-5">
                <p class="validation"><strong>Pour confirmer le nouvel onglet, cliquez sur "Ajouter".</strong></p>
                <x-button class="ml-3 btn-success">
                    {{ __('Ajouter') }}
                </x-button>
{{--                <a class="add btn btn-success" type="submit">Ajouter</a>--}}
            </div>
        </form>

    </section>

</x-app-layout>
