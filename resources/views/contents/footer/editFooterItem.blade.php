<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations de l\'item') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/footer/manage"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Item {{$editFooterItem['item']}} édition</h1>

            <form class="manage-activity" action="/bo-groupe-mo/footer/update/{{$editFooterItem['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <div>

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations générales
                    </h2>

                    <div class="row g-3">
                        <div class="col-sm-12">
                            <h3>Nom de l'item</h3>
                            <x-input type="text" class="form-control" name="item" placeholder="Nom de l'item"
                                     value="{{$editFooterItem['item']}}" required></x-input>
                        </div>

                        <div class="col-sm-12">
                            <h3>Contenu de l'item <i style="font-size: xx-small">(Facultatif)</i></h3>
                            <x-input type="text" id="editorFooter" class="form-control" name="content"
                                     placeholder="Contenu de l'item"
                                     value="{{$editFooterItem['content']}}"
                                     style="height: 500px; max-width: 1300px"></x-input>
                        </div>

                    </div>

                    {{--                <hr class="my-4">--}}

                    {{--                <h2 class="font-semibold text-l text-gray-800 leading-tight">--}}
                    {{--                    Pour l'adresse--}}
                    {{--                </h2>--}}

                    {{--                <div class="row g-3">--}}

                    {{--                    @for($i = 1; $i <= 12; $i++)--}}
                    {{--                    <div class="col-sm-3">--}}
                    {{--                        <h3>Champs {{ $i }} <i style="font-size: xx-small">(Facultatif)</i></h3>--}}
                    {{--                        <x-input type="text" class="form-control" name="champs_{{ $i }}" placeholder="Champs n° {{ $i }}" value="{{$editFooterItem['champs_'.$i]}}"></x-input>--}}
                    {{--                    </div>--}}
                    {{--                    @endfor--}}

                    {{--                </div>--}}

                    <hr class="my-4">

                    <p class="validation"><strong>Après tous changements</strong> dans les champs
                        d'informations,<strong>cliquez
                            sur
                            "Mettre à jour"</strong>.</p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Mettre à jour') }}
                    </x-button>
                </div>
            </form>
            <div class="container text-center">
                <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                <form class="delete-item" action="/bo-groupe-mo/footer/delete/{{$editFooterItem['id']}}"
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
