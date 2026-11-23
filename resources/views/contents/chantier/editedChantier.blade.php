<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation de modification d\' un chantier') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
            <div class="row g-3">
                <div class="col-sm-6">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('chantiers-manage') }}"
                       style="margin-bottom: 40px">Retour à la synthèse</a>
                </div>
                <div class="col-sm-6">
                    <a class="btn comeback btn-success" role="button" type="button"
                       href="/bo-groupe-mo/chantier/edit/{{$updateChantier['id']}}">Modifier le nouvel ajout</a>
                </div>
            </div>

            <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">Chantier
                de {{$updateChantier['localisation']}} mis à
                jour</h1>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>

            <div class="row g-3">
                <div class="col-sm-6">
                    <h3>Agence distributrice</h3>
                    <p class="up rounded-md shadow-md">{{ $updateChantier['agence'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Ville du chantier</h3>
                    <p class="up rounded-md shadow-md">{{ $updateChantier['localisation'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Latitude</h3>
                    <p class="up rounded-md shadow-md">{{ $updateChantier['latitude'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Longitude</h3>
                    <p class="up rounded-md shadow-md">{{ $updateChantier['longitude'] }}</p>
                </div>

            </div>

            <hr class="my-5">
            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                <div class="container text-center">
                    <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                    <form class="delete-chantier" action="/bo-groupe-mo/chantier/delete/{{$updateChantier['id']}}"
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
                       href="{{ route('chantiers-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>
</x-app-layout>
