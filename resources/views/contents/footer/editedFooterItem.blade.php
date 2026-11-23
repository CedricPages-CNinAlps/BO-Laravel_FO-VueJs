<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation de modification de l\'item') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <div class="row g-3">
                <div class="col-sm-6">
                    <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/footer/manage"
                       style="margin-bottom: 40px">Retour à la synthèse</a>
                </div>
                <div class="col-sm-6">
                    <a class="btn comeback btn-success" role="button" type="button"
                       href="/bo-groupe-mo/footer/edit/{{$updateFooterItem['id']}}">Modifier le nouvel ajout</a>
                </div>
            </div>

            <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">Item {{$updateFooterItem['item']}} mis à
                jour</h1>

            <div>
                <h2 class="font-semibold text-l text-gray-800 leading-tight">
                    Informations générales
                </h2>
                <div class="row g-3">
                    <div class="col-sm-12 font-semibold text-l text-gray-800 leading-tight">
                        <h3>Nom de l'item</h3>
                        <p class="up rounded-md shadow-md">{{$updateFooterItem['item']}}</p>
                    </div>

                    <div class="col-sm-12 font-semibold text-l text-gray-800 leading-tight">
                        <h3>Contenu</h3>
                        <textarea class="up rounded-md shadow-md" id="preview"
                                  style="height: 500px; max-width: 1300px">{{$updateFooterItem['content']}}</textarea>
                    </div>
                </div>

                {{--            <hr class="my-5">--}}

                {{--            <h2 class="font-semibold text-xl text-gray-800 leading-tight">--}}
                {{--                Autres champs--}}
                {{--            </h2>--}}

                {{--            <div class="row g-3">--}}

                {{--                @for($i = 1; $i <= 12; $i++)--}}
                {{--                    <div class="col-sm-3">--}}
                {{--                        <h3>Champs n°{{ $i }}</h3>--}}
                {{--                        <p class="up rounded-md shadow-md">{{ $updateFooterItem['champs_'.$i] }}</p>--}}
                {{--                    </div>--}}
                {{--                @endfor--}}

                {{--            </div>--}}

                <hr class="my-5">

            </div>
            <div class="container text-center">
                <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                <form class="delete-item" action="/bo-groupe-mo/footer/delete/{{$updateFooterItem['id']}}"
                      method="post">
                    @method('DELETE')
                    @csrf
                    <x-button class="ml-3 btn btn-danger" type="submit"
                              style="color: white">{{ __('Supprimer') }}</x-button>
                </form>
            </div>
        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('dashboard') }}"
                       style="margin-bottom: 40px; color: white">Retour au dashboard</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>

</x-app-layout>
