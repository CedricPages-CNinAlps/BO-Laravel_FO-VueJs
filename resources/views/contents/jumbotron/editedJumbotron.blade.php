<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation de modification d\' un jumbotron') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <div class="row g-3">
                <div class="col-sm-6">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('jumbotrons-manage') }}"
                       style="margin-bottom: 40px">Retour à la synthèse</a>
                </div>
                <div class="col-sm-6">
                    <a class="btn comeback btn-success" role="button" type="button"
                       href="/bo-groupe-mo/jumbotron/edit/{{$updateJumbotron['id']}}">Modifier le nouvel ajout</a>
                </div>
            </div>

            <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">Jumbotron "{{strip_tags($updateJumbotron['title'])}}" mis à
                jour</h1>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>

            <div class="row g-3">
                <div class="col-sm-3">
                    <h3>Page de rattachement</h3>
                    <p class="up rounded-md shadow-md">{{ $updateJumbotron['header_onglets_id'] }}</p>
                </div>

                <div class="col-sm-9">
                    <h3>Titre</h3>
{{--                    <p class="up rounded-md shadow-md">{{ $updateJumbotron['title'] }}</p>--}}
                    <textarea class="up rounded-md shadow-md" id="preview2"
                              style="height: 80px; max-width: 1300px">{{ $updateJumbotron['title'] }}</textarea>
                </div>

                <div class="col-sm-12">
                    <h3>Contenu</h3>
                    <textarea class="up rounded-md shadow-md" id="preview"
                              style="height: 300px; max-width: 1300px">{{ $updateJumbotron['content'] }}</textarea>
                </div>

                <div class="col-sm-12">
                    <h3>Lien de l'image</h3>
                    <p class="up rounded-md shadow-md">{{ $updateJumbotron['img'] }}</p>
                </div>


                <div class="col-sm-6">
                    <h3>Description de l'image</h3>
                    <p class="up rounded-md shadow-md">{{ $updateJumbotron['alt'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Visuel</h3>
                    <img class="up rounded-md shadow-md" src="{{ $updateJumbotron['img'] }}">
                </div>

            </div>

            <hr class="my-5">
            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                <div class="container text-center">
                    <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                    <form class="delete-jumbotron" action="/bo-groupe-mo/jumbotron/delete/{{$updateJumbotron['id']}}"
                          method="post">
                        @method('DELETE')
                        @csrf
                        <x-button class="ml-3 btn btn-danger" type="submit"
                                  style="color: white">{{ __('Supprimer') }}</x-button>
                    </form>
                </div>
            @endif

        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('jumbotrons-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>
</x-app-layout>
