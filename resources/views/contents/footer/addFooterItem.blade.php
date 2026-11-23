<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouvel item au Footer') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary ml-3" role="button" type="button" href="/bo-groupe-mo/footer/manage"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvel item</h1>

            <form class="newTab" method="POST" action="{{ route('added-item') }}">
                @csrf
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Informations générales
                    </h2>
                    <div class="row g-3">
                        <div class="col-sm-12">
                            <x-label for="item" class="form-label">Nom de l'item</x-label>
                            <x-input type="text" class="form-control" name="item" placeholder="Nom de l'item" required/>
                        </div>

                        <div class="col-sm-12">
                            <x-label for="content" class="form-label">Contenu de l'item <i style="font-size: xx-small">(Facultatif)</i>
                            </x-label>
                            <x-input type="text" id="editorFooter" class="form-control" name="content"
                                     placeholder="Contenu texte de l'item" style="height: 500px; max-width: 1300px"/>
                        </div>

                    </div>

                    {{--                <hr class="my-5">--}}
                    {{--                <h2 class="font-semibold text-xl text-gray-800 leading-tight">--}}
                    {{--                    Autres champs--}}
                    {{--                </h2>--}}
                    {{--                <div class="row g-3">--}}

                    {{--                    @for($i = 1; $i <= 12; $i++)--}}
                    {{--                    <div class="col-sm-3">--}}
                    {{--                        <x-label for="champs_{{ $i }}" class="form-label">Champs n°{{ $i }} <i style="font-size: xx-small">(Facultatif)</i></x-label>--}}
                    {{--                        <x-input type="text" class="form-control" name="champs_{{ $i }}" placeholder="Champs n° {{ $i }}" />--}}
                    {{--                    </div>--}}
                    {{--                    @endfor--}}

                    {{--                </div>--}}

                    <hr class="my-5">
                    <p class="validation"><strong>Pour confirmer le nouvel onglet, cliquez sur "Ajouter".</strong></p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Ajouter') }}
                    </x-button>
                    {{--                <a class="add btn btn-success" type="submit">Ajouter</a>--}}
                </div>
            </form>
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
