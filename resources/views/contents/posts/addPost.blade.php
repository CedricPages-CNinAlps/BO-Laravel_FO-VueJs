<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une nouveau posts') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="/bo-groupe-mo/posts/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouveau posts</h1>

        <form class="newPost" method="POST" action="{{ route('added-post') }}">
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
                        <x-input type="text" class="form-control" name="name" placeholder="Nom de l'article" required></x-input>
                    </div>

                    <div class="col-sm-12">
                        <x-label for="abstract" class="form-label">Résumé de l'article</x-label>
                        <x-input type="textarea" class="form-control" name="abstract" placeholder="Résumé de l'article"
                                 required></x-input>
                    </div>

                    <div class="col-sm-12">
                        <x-label for="content" class="form-label">Contenu</x-label>
                        <x-input type="textarea" data-url="{{ route('attachments.store') }}" class="form-control" id="editor" name="content"
                                 placeholder="Localisation" required></x-input>
                    </div>

                </div>

                <hr class="my-5">

                <p class="validation"><strong>Pour confirmer le nouveau post, cliquez sur "Ajouter".</strong></p>
                <x-button class="ml-3 btn-success">
                    {{ __('Ajouter') }}
                </x-button>

            </div>
        </form>

        <script src="//cloud.tinymce.com/stable/tinymce.min.js"></script>
        <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
        <script src="/js/editor.js"></script>

    </section>

</x-app-layout>
