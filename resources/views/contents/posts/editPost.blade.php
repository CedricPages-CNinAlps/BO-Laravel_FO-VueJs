<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un article') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/posts/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Agence {{$editPost['onglet']}} édition</h1>

        <form class="manage-activity" action="/bo-groupe-mo/agence/update/{{$editPost['id']}}" method="post">
            {{ method_field('PUT') }}
            @csrf

            <div>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Image et description pour la carte de l'article
                </h2>
                <div class="row g-3">

                    <div class="col-sm-6">
                        <x-label for="alt" class="form-label">Description de l'image</x-label>
                        <x-input type="text" class="form-control" name="alt"
                                 placeholder="Description balise Alt"></x-input>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="img" class="form-label">Lien de l'image</x-label>
                        <x-input type="text" class="form-control" name="img"></x-input>
                    </div>

                </div>

                <hr class="my-5">

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales de l'article
                </h2>

                <div class="row g-3">
                    <div class="col-sm-12">
                        <x-label for="name" class="form-label">Titre de l'article</x-label>
                        <x-input type="text" class="form-control" name="name" placeholder="Nom de l'article"
                                 required></x-input>
                    </div>

                    <div class="col-sm-12">
                        <x-label for="abstract" class="form-label">Résumé de l'article</x-label>
                        <x-input type="textarea" class="form-control" name="abstract" placeholder="Résumé de l'article"
                                 required></x-input>
                    </div>

                    <div class="col-sm-12">
                        <x-label for="content" class="form-label">Contenu</x-label>
{{--                        <textarea data-id="{{ $postAdd->id }}"--}}
{{--                                  data-type="{{ get_class($postAdd) }}"--}}
{{--                                  data-url="{{ route('attachments.store') }}"--}}
{{--                                  class="form-control"--}}
{{--                                  id="editor"--}}
{{--                                  name="content"--}}
{{--                                  required>{{ $postAdd->content }}</textarea>--}}
                    </div>

                </div>

                <hr class="my-5">

                <p class="validation"><strong>Après tous changements</strong> dans les champs d'informations,
                    <strong>cliquez sur "Mettre à jour"</strong>.</p>
                <x-button class="ml-3 btn-success">
                    {{ __('Mettre à jour') }}
                </x-button>
            </div>
        </form>
        <div class="container text-center">
            <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
            <form class="delete-agence" action="/bo-groupe-mo/agence/delete/{{$editPost['id']}}"
                  method="post">
                @method('DELETE')
                @csrf
                <x-button class="ml-3 btn btn-danger" type="submit">{{ __('Supprimer') }}</x-button>
            </form>
        </div>
    </section>
</x-app-layout>
