<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un jumbotron') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/jumbotron/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Jumbotron {{$editJumbotron['title']}} édition</h1>

        <form class="manage-jumbotron" action="/bo-groupe-mo/jumbotron/update/{{$editJumbotron['id']}}" method="post">
            {{ method_field('PUT') }}
            @csrf

            <div>

                <h2 class="font-semibold text-l text-gray-800 leading-tight">
                    Informations générales
                </h2>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <h5>Pages de rattachement</h5>
                        <select name="header_onglets_id" id="header_onglets_id" class="up rounded-md shadow-md">
                            <option value="{{$editJumbotron['header_onglets_id']}}">{{$editJumbotron['header_onglets_id']}}</option>
                            @foreach($onglets as $onglet)
                                <option value="{{$onglet['id']}}">{{$onglet['id']}} - {{$onglet['onglet']}}</option>
                            @endforeach
                        </select>

                    </div>

                    <div class="col-sm-6">
                        <h5>Titre</h5>
                        <x-input type="text" class="form-control" name="title" placeholder="Titre"
                                 value="{{$editJumbotron['title']}}" required></x-input>
                    </div>

                    <div class="col-sm-12">
                        <h5>Contenu</h5>
                        <x-input type="textarea" class="form-control" name="content" placeholder="Contenu"
                                 value="{{$editJumbotron['content']}}" required></x-input>
                    </div>

                    <div class="col-sm-6">
                        <h5>Lien de l'image</h5>
                        <x-input type="text" class="form-control" name="img" placeholder="Lien"
                                 value="{{$editJumbotron['img']}}" required></x-input>
                    </div>

                    <div class="col-sm-6">
                        <h5>Description de l'image</h5>
                        <x-input type="text" class="form-control" name="alt" placeholder="Description"
                                 value="{{$editJumbotron['alt']}}" required></x-input>
                    </div>

                </div>

                <hr class="my-5">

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
            <form class="delete-jumbotron" action="/bo-groupe-mo/jumbotron/delete/{{$editJumbotron['id']}}"
                  method="post">
                @method('DELETE')
                @csrf
                <x-button class="ml-3 btn btn-danger" type="submit">{{ __('Supprimer') }}</x-button>
            </form>
        </div>
    </section>
</x-app-layout>
