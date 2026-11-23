<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'un article') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
                Nouvel article : {{ $newPost['name'] }}
            </h1>

            <div class="row g-3">

                <div class="col-sm-12">
                    <h3>Résumé de l'article</h3>
                    <textarea class="up rounded-md shadow-md" id="preview"
                              style="height: 300px; max-width: 1300px">{{ $newPost['abstract'] }}</textarea>
                </div>

                <div class="col-sm-12">
                    <h3>URL de l'article</h3>
                    <p class="up rounded-md shadow-md">
                        <a href="{{config('app.url')}}/actualites/{{$newPost->urlSEO}}" target="_blank">{{config('app.url')}}/actualites/{{ $newPost['urlSEO'] }}</a>
                    </p>
                </div>

            </div>

            <hr class="my-5">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Informations générales de l'article
            </h2>

            <section class="text-center boGroupe">
                <a class="comeback btn btn-success" role="button" type="button"
                   href="/bo-groupe-mo/posts/edit/{{$newPost['id']}}" style="margin-bottom: 40px"> Continuer l'édition
                    de l'article</a>
                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                    <form class="delete-posts" action="/bo-groupe-mo/posts/delete/{{$newPost['id']}}"
                          method="post">
                        @method('DELETE')
                        @csrf
                        <x-button class="btn btn-danger" type="submit"
                                  style="color: white">{{ __('Supprimer') }}</x-button>
                    </form>
                @endif
            </section>

            <hr class="my-5">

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

            <section class="text-center boGroupe">
                <a class="comeback btn btn-primary" role="button" type="button"
                   href="{{ route('posts-manage') }}" style="margin-bottom: 40px"> Retour à la synthèse</a>
            </section>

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
