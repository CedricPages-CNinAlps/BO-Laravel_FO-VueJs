<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'un item au Footer') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
                Nouvel item : {{ $newFooterItem['item'] }}
            </h1>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>

            <div class="row g-3">
                <div class="col-sm-12">
                    <h3>Nom de l'item</h3>
                    <p class="up rounded-md shadow-md">{{ $newFooterItem['item'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>Contenu de l'item</h3>
                    <textarea class="up rounded-md shadow-md" id="preview"
                              style="height: 500px; max-width: 1300px">{{ $newFooterItem['content'] }}</textarea>
                </div>

                {{--            <hr class="my-5">--}}

                {{--            <h2 class="font-semibold text-xl text-gray-800 leading-tight">--}}
                {{--                Autres champs--}}
                {{--            </h2>--}}

                {{--            @for($i = 1; $i <= 12; $i++)--}}
                {{--            <div class="col-sm-3">--}}
                {{--                <h3>Champs n°{{ $i }}</h3>--}}
                {{--                <p class="up rounded-md shadow-md">{{ $newFooterItem['champs_'.$i] }}</p>--}}
                {{--            </div>--}}
                {{--            @endfor--}}

                <hr class="my-5">

                <div class="row g-3">
                    <div class="col-sm-6">
                        <a class="comeback btn btn-primary" role="button" type="button"
                           href="/bo-groupe-mo/footer/manage"
                           style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                    </div>
                    <div class="col-sm-6">
                        <a class="btn comeback btn-success" role="button" type="button"
                           href="/bo-groupe-mo/footer/edit/{{$newFooterItem['id']}}" style="color: white">Modifier le
                            nouvel ajout</a>
                    </div>
                    <div class="col-sm-12">
                        <form class="delete-footer" action="/bo-groupe-mo/footer/delete/{{$newFooterItem['id']}}"
                              method="post">
                            @method('DELETE')
                            @csrf
                            <x-button class="btn btn-danger" type="submit"
                                      style="color: white">{{ __('Supprimer') }}</x-button>
                        </form>
                    </div>
                </div>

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
