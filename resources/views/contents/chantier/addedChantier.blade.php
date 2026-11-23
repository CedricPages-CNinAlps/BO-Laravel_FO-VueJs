<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'une ville de chantier') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
            <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
                Nouveau chantier : {{ $newChantier['name'] }}
            </h1>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>

            <div class="row g-3">
                <div class="col-sm-6">
                    <h3>Agence distributrice</h3>
                    <p class="up rounded-md shadow-md">{{ $newChantier['agence'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Ville du chantier</h3>
                    <p class="up rounded-md shadow-md">{{ $newChantier['localisation'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Latitude</h3>
                    <p class="up rounded-md shadow-md">{{ $newChantier['latitude'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Longitude</h3>
                    <p class="up rounded-md shadow-md">{{ $newChantier['longitude'] }}</p>
                </div>

            </div>

            <hr class="my-5">

            <div class="row g-3">
                <div class="col-sm-6">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('chantiers-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>
                <div class="col-sm-6">
                    <a class="btn comeback btn-success" role="button" type="button"
                       href="/bo-groupe-mo/chantier/edit/{{$newChantier['id']}}" style="color: white">Modifier le nouvel
                        ajout</a>
                </div>
                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                    <div class="col-sm-12">
                        <form class="delete-chantier" action="/bo-groupe-mo/chantier/delete/{{$newChantier['id']}}"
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
                       href="{{ route('chantiers-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>

</x-app-layout>
