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

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Editer l'article {{ $editPost->name }}</h1>

        <form action="/bo-groupe-mo/posts/update/{{$editPost['id']}}" method="post">
            {{ method_field('PUT') }}
            @csrf

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Image et description pour la carte de l'article
            </h2>

            <div class="row g-3">

                <div class="col-sm-6">
                    <h5>Description de l'image</h5>
                    <x-input type="text" class="form-control" name="alt" value="{{ $editPost->alt }}"></x-input>

                </div>

                <div class="col-sm-6">
                    <h5>Lien de l'image</h5>
                    <x-input type="text" class="form-control" name="img" value="{{ $editPost->img }}"></x-input>
                </div>

            </div>

            <hr class="my-5">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Informations générales de l'article
            </h2>

            <div class="row g-3">
                <div class="col-sm-12">
                    <h5>Titre de l'article</h5>
                    <x-input type="text" class="form-control" name="name" placeholder="Nom de l'article"
                             value="{{ $editPost->name }}" required></x-input>
                </div>

                <div class="col-sm-12">
                    <h5>Résumé de l'article</h5>
                    <x-input type="textarea" class="form-control" name="abstract" placeholder="Résumé de l'article"
                             required value="{{ $editPost->abstract }}"></x-input>
                </div>

                <div class="form-group">
                    <h5>Contenu de l'article</h5>
                    <textarea data-id="{{ $editPost->id }}" data-type="{{ get_class($editPost) }}"
                              data-url="{{ route('attachments.store') }}" name="content" id="editor"
                              class="form-control" style="height: 1500px">{{ $editPost->content }}</textarea>
                </div>
            </div>
            <button class="btn btn-primary">Envoyer</button>
        </form>

    </section>

</x-app-layout>
