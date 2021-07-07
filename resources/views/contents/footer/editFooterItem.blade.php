<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations de l\'item') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/footer/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Item {{$editFooterItem['item']}} édition</h1>

        <form class="manage-activity" action="/bo-groupe-mo/footer/update/{{$editFooterItem['id']}}" method="post">
            {{ method_field('PUT') }}
            @csrf

            <div>

                <h2 class="font-semibold text-l text-gray-800 leading-tight">
                    Informations générales
                </h2>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <h3>Nom de l'item</h3>
                        <x-input type="text" class="form-control" name="item" placeholder="Nom de l'item"
                                 value="{{$editFooterItem['item']}}" required></x-input>
                    </div>

                    <div class="col-sm-6">
                        <h3>Contenu de l'item <i style="font-size: xx-small">(Facultatif)</i></h3>
                        <x-input type="text" class="form-control" name="content" placeholder="Contenu de l'item"
                                 value="{{$editFooterItem['content']}}"></x-input>
                    </div>

                </div>

                <hr class="my-4">

                <h2 class="font-semibold text-l text-gray-800 leading-tight">
                    Pour l'adresse
                </h2>

                <div class="row g-3">
                    <div class="col-sm-4">
                        <h3>N° et rue <i style="font-size: xx-small">(Facultatif)</i></h3>
                        <x-input type="text" class="form-control" name="street" placeholder="N° et rue"
                                 value="{{$editFooterItem['street']}}"></x-input>
                    </div>

                    <div class="col-sm-4">
                        <h3>Ville <i style="font-size: xx-small">(Facultatif)</i></h3>
                        <x-input type="text" class="form-control" name="city" placeholder="Ville"
                                 value="{{$editFooterItem['city']}}"></x-input>
                    </div>

                    <div class="col-sm-4">
                        <h3>Pays <i style="font-size: xx-small">(Facultatif)</i></h3>
                        <x-input type="text" class="form-control" name="country" placeholder="Pays"
                                 value="{{$editFooterItem['country']}}"></x-input>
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
            <form class="delete-item" action="/bo-groupe-mo/footer/delete/{{$editFooterItem['id']}}"
                  method="post">
                @method('DELETE')
                @csrf
                <x-button class="ml-3 btn btn-danger" type="submit">{{ __('Supprimer') }}</x-button>
            </form>
        </div>
    </section>
</x-app-layout>
