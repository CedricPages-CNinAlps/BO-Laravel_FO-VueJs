<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'un article') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
            Nouvel article : {{ $newPost['name'] }}
        </h1>

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Image et description pour la carte de l'article
        </h2>

        <div class="row g-3">

            <div class="col-sm-6">
                <h3>Description</h3>
                <p class="up rounded-md shadow-md">{{ $newPost['alt'] }}</p>
            </div>

            <div class="col-sm-6">
                <h3>Lien du logo</h3>
                <p class="up rounded-md shadow-md">{{ $newPost['img'] }}</p>
            </div>

            <div class="col-sm-12">
                <h3>Visuel</h3>
                <img class="up rounded-md shadow-md" src="{{ $newPost['img'] }}">
            </div>

        </div>

        <hr class="my-5">

        <h2 class="font-semibold text-l text-gray-800 leading-tight">
            Informations générales de l'article
        </h2>

        <div class="row g-3">

            <div class="col-sm-12">
                <h3>Résumé de l'article</h3>
                <p class="up rounded-md shadow-md">{{ $newPost['abstract'] }}</p>
            </div>

            <div class="col-sm-12">
                <h3>Contenu de l'article</h3>
                <p style="color: red"><i>Attention contenu non-modifiable dans cette interface, toutes les modifications faites ici ne seront pas sauvegardées.</i></p>
                <textarea class="up rounded-md shadow-md" id="editor" style="height: 1500px">{{ $newPost['content'] }}</textarea>
            </div>

        </div>

        <hr class="my-5">

        <section class="container text-center">
            <a class="comeback btn btn-primary" role="button" type="button"
               href="/bo-groupe-mo/posts/manage" style="margin-bottom: 40px"> Retour à la synthèse</a>
        </section>

    </section>

</x-app-layout>
