<style>

    .comeback {
        margin: 20px;
        color: white !important;
        text-transform: uppercase;
        font-weight: bold !important;
    }

    .caution {
        color: red;
        margin-top: 30px;
        margin-bottom: 10px;
    }

    .validation {
        color: green;
        margin-bottom: 10px;
    }

</style>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations de l\'onglet') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/header/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <form class="manage-activity" action="/bo-groupe-mo/header/update/{{$editTab['id']}}" method="post">
            {{ method_field('PUT') }}
            @csrf

            <div>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales
                </h2>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <h5>Nom de l'onglet</h5>
                        <x-input type="text" class="form-control" name="onglet" placeholder="Nom de l'onglet"
                                 value="{{$editTab['onglet']}}" required></x-input>
                    </div>

                    <div class="col-sm-6">
                        <h5>Structure de l'url <i>(Hors nom de domaine)</i></h5>
                        <x-input type="text" class="form-control" name="route" placeholder="Structure de l'url"
                                 value="{{$editTab['route']}}" required></x-input>
                    </div>

                </div>

                <hr class="my-4">

                <p class="validation"><strong>Après tous changements</strong> dans les champs d'informations,<strong>cliquez
                        sur
                        "Mettre à jour"</strong>.</p>
                <x-button class="ml-3 btn-success">
                    {{ __('Mettre à jour') }}
                </x-button>
            </div>
        </form>
        <div class="container text-center">
            <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
            <form class="delete-onglet" action="/bo-groupe-mo/header/delete/{{$editTab['id']}}"
                  method="post">
                @method('DELETE')
                @csrf
                <x-button class="ml-3 btn btn-danger" type="submit">{{ __('Supprimer') }}</x-button>
            </form>
        </div>
    </section>
</x-app-layout>
