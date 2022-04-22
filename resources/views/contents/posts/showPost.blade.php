<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface de lecture d\'un article') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center" style="padding-right: 100px; padding-left: 100px">

        <div class="row g-3">
            <div class="col-sm-12">
                <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('posts-manage') }}"
                   style="margin-bottom: 40px">Retour à la synthèse</a>
            </div>
        </div>

        <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">Article :<br>{{$showPost['name']}}</h1>

        <hr class="my-5">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Informations générales de l'article
        </h2>

        <div class="row g-3">

            <div class="col-sm-12">
                <h3>URL de l'article</h3>
                <p class="up rounded-md shadow-md">{{env('APP_URL')}}/actualites/{{ $showPost['urlSEO'] }}</p>
            </div>

            <div class="col-sm-12">
                <h3>Résumé de l'article</h3>
                <textarea class="up rounded-md shadow-md" id="preview" style="height: 150px; max-width: 1300px">{{ $showPost['abstract'] }}</textarea>
            </div>

            <div class="col-sm-12">
                <h3>Contenu de l'article</h3>
                <textarea class="up rounded-md shadow-md"  id="preview2" style="height: 1500px; max-width: 1300px">{{ $showPost['content'] }}</textarea>
            </div>

        </div>

        <hr class="my-5">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Image et description pour la carte de l'article
        </h2>

        <div class="row g-3">

            <div class="col-sm-6">
                <h3>Description</h3>
                <p class="up rounded-md shadow-md">{{ $showPost['alt'] }}</p>
            </div>

            <div class="col-sm-6">
                <h3>Lien du logo</h3>
                <p class="up rounded-md shadow-md">{{ $showPost['img'] }}</p>
            </div>

            <div class="col-sm-12">
                <h3>Visuel</h3>
                <img class="up rounded-md shadow-md" src="{{ $showPost['img'] }}">
            </div>

        </div>

        <hr class="my-5">

    </section>

    <div class="container text-center">
        <div class="row g-3">
            <div class="col-sm-12">
                <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('posts-manage') }}"
                   style="margin-bottom: 40px">Retour à la synthèse</a>
            </div>
        </div>
    </div>

</x-app-layout>
