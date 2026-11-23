<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation de modification de d\' une agence') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
            <div class="row g-3">
                <div class="col-sm-6">
                    <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('agence-manage') }}"
                       style="margin-bottom: 40px">Retour à la synthèse</a>
                </div>
                <div class="col-sm-6">
                    <a class="btn comeback btn-success" role="button" type="button"
                       href="/bo-groupe-mo/agence/edit/{{$updateAgence['id']}}">Modifier le nouvel ajout</a>
                </div>
            </div>

            <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">Agence {{$updateAgence['name']}} mis à
                jour</h1>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>

            <div class="row g-3">
                <div class="col-sm-6">
                    <h3>Nom de l'agence</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['name'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Localisation de l'agence</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['localisation'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Latitude</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['latitude'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Longitude</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['longitude'] }}</p>
                </div>
            </div>

            <hr class="my-5">

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Coordonnées de l'agence
            </h2>

            <div class="row g-3">
                <div class="col-sm-6">
                    <h3>Téléphone</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['phone'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Email</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['mail'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>Address</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['address'] }}</p>
                </div>

                <div class="col-sm-4">
                    <h3>Code postal</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['postal_code'] }}</p>
                </div>

                <div class="col-sm-4">
                    <h3>Ville</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['city'] }}</p>
                </div>


                <div class="col-sm-4">
                    <h3>Pays</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['country'] }}</p>
                </div>
            </div>

            <hr class="my-5">

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Horaires d'ouverture de l'agence
            </h2>

            <div class="row g-3">
                <div class="col-sm-4">
                    <h3>Du lundi au jeudi</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['hours_week'] }}</p>
                </div>

                <div class="col-sm-4">
                    <h3>Du vendredi</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['hours_end_week'] }}</p>
                </div>

                <div class="col-sm-4">
                    <h3>Du samedi</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['hours_weekend'] }}</p>
                </div>
            </div>

            <hr class="my-5">

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Horaires d'ouverture de l'agence
            </h2>

            <div class="row g-3">
                <div class="col-sm-6">
                    <h3>Description</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['alt'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Lien du logo</h3>
                    <p class="up rounded-md shadow-md">{{ $updateAgence['logo'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>Visuel</h3>
                    <img class="up rounded-md shadow-md" src="{{ $updateAgence['logo'] }}">
                </div>

            </div>

            <hr class="my-5">
            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                <div class="container text-center">
                    <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                    <form class="delete-agence" action="/bo-groupe-mo/agence/delete/{{$updateAgence['id']}}"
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
                       href="{{ route('agence-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>
</x-app-layout>
