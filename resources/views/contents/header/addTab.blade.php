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
            {{ __('Ajouter un nouvel onglet au Header') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

            <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/header/manage" style="margin-bottom: 40px">Retour à la synthèse</a>

        <form class="newTab" method="POST" action="{{ route('added-tab') }}" >
            @csrf
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales
                </h2>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <x-label for="onglet" class="form-label">Nom de l'onglet</x-label>
                        <x-input type="text" class="form-control" name="onglet" placeholder="Nom de l'onglet" required />
                    </div>

                    <div class="col-sm-6">
                        <x-label for="route" class="form-label">Structure de l'url <i>(Hors nom de domaine)</i></x-label>
                        <x-input type="text" class="form-control" name="route" placeholder="Structure de l'url" required />
                    </div>

                </div>

                <hr class="my-4">
                <p class="validation"><strong>Pour confirmer le nouvel onglet, cliquez sur "Ajouter".</strong></p>
                <x-button class="ml-3 btn-success">
                    {{ __('Ajouter') }}
                </x-button>
{{--                <a class="add btn btn-success" type="submit">Ajouter</a>--}}
            </div>
        </form>

    </section>

</x-app-layout>
