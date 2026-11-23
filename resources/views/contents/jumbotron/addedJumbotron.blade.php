<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'un jumbotron') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
                Nouveau : {{ $newJumbotron['title'] }}
            </h1>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>

            <div class="row g-6">
                <div class="col-sm-3">
                    <h3>Page de rattachement</h3>
                    <p class="up rounded-md shadow-md">{{ $newJumbotron['header_onglets_id'] }}</p>
                </div>

                <div class="col-sm-9">
                    <h3>Titre</h3>
                    <p class="up rounded-md shadow-md">{{ $newJumbotron['title'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>Lien de l'image</h3>
                    <p class="up rounded-md shadow-md">{{ $newJumbotron['img'] }}</p>
                </div>


                <div class="col-sm-6">
                    <h3>Description de l'image</h3>
                    <p class="up rounded-md shadow-md">{{ $newJumbotron['alt'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Visuel</h3>
                    <img class="up rounded-md shadow-md" src="{{ $newJumbotron['img'] }}">
                </div>

{{--                <div class="col-sm-12">--}}
{{--                    <h3>Contenu</h3>--}}
{{--                    <textarea class="up rounded-md shadow-md" id="preview"--}}
{{--                              style="height: 300px; max-width: 1300px">{{ $newJumbotron['content'] }}</textarea>--}}
{{--                </div>--}}


            </div>

            <hr class="my-5">

            <div class="row g-3">
                <div class="col-sm-6">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('jumbotrons-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>
                <div class="col-sm-6">
                    <a class="btn comeback btn-success" role="button" type="button"
                       href="/bo-groupe-mo/jumbotron/edit/{{$newJumbotron['id']}}" style="color: white">Modifier le
                        nouvel ajout</a>
                </div>
                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                    <div class="col-sm-12">
                        <form class="delete-jumbotron" action="/bo-groupe-mo/jumbotron/delete/{{$newJumbotron['id']}}"
                              method="post">
                            @method('DELETE')
                            @csrf
                            <x-button class="btn btn-danger" type="submit"
                                      style="color: white">{{ __('Supprimer') }}</x-button>
                        </form>
                    </div>
                @endif
            </div>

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
