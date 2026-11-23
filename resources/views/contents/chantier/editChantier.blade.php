<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un chantier') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
            <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('chantiers-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Chantier {{$editChantier['localisation']}}
                édition</h1>

            <form class="manage-chantier" action="/bo-groupe-mo/chantier/update/{{$editChantier['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <div>

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations générales
                    </h2>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <h5>Agence distributrice</h5>
                            <select name="agence" id="agence" class="up rounded-md shadow-md">
                                <option value="{{$editChantier['agence']}}">{{$editChantier['agence']}}</option>
                                <option value="Groupe MO">Groupe MO</option>
                                @foreach($agences as $agence)
                                    <option value="{{ $agence['name'] }}">{{ $agence['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-6">
                            <h5>Ville du chantier</h5>
                            <x-input type="text" class="form-control" name="localisation" placeholder="Localisation"
                                     value="{{$editChantier['localisation']}}" required></x-input>
                        </div>

                        <p>Trouver les coordonnées GPS sur <u><a href="https://www.coordonnees-gps.fr/">Coordonnées GPS
                                    France</a></u></p>

                        <div class="col-sm-6">
                            <h5>Latitude</h5>
                            <x-input type="text" class="form-control" name="latitude" placeholder="Latitude"
                                     value="{{$editChantier['latitude']}}" required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Longitude</h5>
                            <x-input type="text" class="form-control" name="longitude" placeholder="Longitude"
                                     value="{{$editChantier['longitude']}}" required></x-input>
                        </div>

                    </div>

                    <hr class="my-5">

                    <p class="validation"><strong>Après tous changements</strong> dans les champs
                        d'informations,<strong>cliquez
                            sur
                            "Mettre à jour"</strong>.</p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Mettre à jour') }}
                    </x-button>
                </div>
            </form>
            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                <div class="container text-center">
                    <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                    <form class="delete-chantier" action="/bo-groupe-mo/chantier/delete/{{$editChantier['id']}}"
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
