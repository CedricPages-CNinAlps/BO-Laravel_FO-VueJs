<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation de modification de d\' un article') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <div class="row g-3">
                <div class="col-sm-6">
                    <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('posts-manage') }}"
                       style="margin-bottom: 40px">Retour à la synthèse</a>
                </div>
                <div class="col-sm-6">
                    <a class="btn comeback btn-success" role="button" type="button"
                       href="/bo-groupe-mo/posts/edit/{{$updatePost['id']}}">Modifier l'édition</a>
                </div>
            </div>

            <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">Article :<br>{{$updatePost['name']}}</h1>

            <hr class="my-5">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Informations générales de l'article
            </h2>

            <div class="row g-3">

                <div class="col-sm-12">
                    <h3>URL de l'article</h3>
                    <p class="up rounded-md shadow-md">
                        <a href="{{config('app.url')}}/actualites/{{$updatePost->urlSEO}}" target="_blank">{{config('app.url')}}/actualites/{{ $updatePost['urlSEO'] }}</a>
                        </p>
                </div>

                <div class="row">
                    <div class="col-xs-6 col-sm-6 col-md-6">
                        <h5>Nb de colonne article : {{ $updatePost->columncount }}</h5>
                    </div>
                    <div class="col-xs-6 col-sm-6 col-md-6">
                        <h5>Espace entre les colonnes : {{ $updatePost->columngap }} px</h5>
                    </div>
                </div>

                <div class="col-sm-12">
                    <h3>Résumé de l'article</h3>
                    <textarea class="up rounded-md shadow-md" id="preview"
                              style="height: 150px; max-width: 1300px">{{ $updatePost['abstract'] }}</textarea>
                </div>

                <div class="col-sm-12">
                    <h3>Contenu de l'article</h3>
                    <textarea class="up rounded-md shadow-md" id="preview2"
                              style="height: 1500px; max-width: 1300px">{{ $updatePost['content'] }}</textarea>
                </div>

            </div>

            <hr class="my-5">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Image et description pour la carte de l'article
            </h2>

            <div class="row g-3">

                <div class="col-sm-6">
                    <h3>Description</h3>
                    <p class="up rounded-md shadow-md">{{ $updatePost['alt'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Lien du logo</h3>
                    <p class="up rounded-md shadow-md">{{ $updatePost['img'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>Visuel</h3>
                    <img class="up rounded-md shadow-md" src="{{ $updatePost['img'] }}">
                </div>

            </div>

            <hr class="my-5">

            <div class="container text-center">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <a class="comeback btn btn-primary" role="button" type="button"
                           href="{{ route('posts-manage') }}"
                           style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                    </div>
                    <div class="col-sm-6">
                        <a class="btn comeback btn-success" role="button" type="button"
                           href="/bo-groupe-mo/posts/edit/{{$updatePost['id']}}">Modifier l'édition</a>
                    </div>
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <div class="col-sm-12">
                            <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur
                                    "Supprimer".</strong>
                            </p>
                            <form class="delete-posts" action="/bo-groupe-mo/posts/delete/{{$updatePost['id']}}"
                                  method="post">
                                @method('DELETE')
                                @csrf
                                <x-button class="ml-3 btn btn-danger" type="submit"
                                          style="color: white">{{ __('Supprimer') }}</x-button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('posts-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>

</x-app-layout>
