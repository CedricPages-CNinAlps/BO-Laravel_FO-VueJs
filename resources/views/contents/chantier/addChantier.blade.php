<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouveau chantier') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
            <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('chantiers-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouveau chantier</h1>

            <form class="newChantier" method="POST" action="{{ route('added-chantier') }}">
                @csrf
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Informations générales
                    </h2>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <x-label for="agence" class="form-label">Agence distributrice</x-label>
                            <select name="agence" id="agence" class="up rounded-md shadow-md" required>
                                <option value="">Choisir le distributeur .....</option>
                                <option value="Groupe MO">Groupe MO</option>
                                @foreach($agences as $agence)
                                    <option value="{{ $agence['name'] }}">{{ $agence['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="localisation" class="form-label">Localisation</x-label>
                            <x-input type="text" class="form-control" name="localisation" placeholder="Localisation"
                                     required></x-input>
                        </div>

                        <p>Trouver les coordonnées GPS sur <u><a href="https://www.coordonnees-gps.fr/" target="_blank">Coordonnées
                                    GPS
                                    France</a></u></p>

                        <div class="col-sm-6">
                            <x-label for="latitude" class="form-label">Latitude</x-label>
                            <x-input type="text" class="form-control" name="latitude" placeholder="Latitude"
                                     required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="longitude" class="form-label">Longitude</x-label>
                            <x-input type="text" class="form-control" name="longitude" placeholder="Longitude"
                                     required></x-input>
                        </div>

                    </div>

                    <hr class="my-5">

                    <p class="validation"><strong>Pour confirmer le nouveau chantier, cliquez sur "Ajouter".</strong>
                    </p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Ajouter') }}
                    </x-button>
                </div>
            </form>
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
