<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'une agence') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('agence-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Agence {{$editAgence['onglet']}} édition</h1>

            <form class="manage-activity" action="/bo-groupe-mo/agence/update/{{$editAgence['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <div>

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations générales
                    </h2>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <h5>Nom de l'agence</h5>
                            <x-input type="text" class="form-control" name="name" placeholder="Nom de l'agence"
                                     value="{{$editAgence['name']}}" required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Localisation<i>(Nom de la zone de vente)</i></h5>
                            <x-input type="text" class="form-control" name="localisation" placeholder="Localisation"
                                     value="{{$editAgence['localisation']}}" required></x-input>
                        </div>

                        <p>Trouver les coordonnées GPS sur <u><a href="https://www.coordonnees-gps.fr/" target="_blank">Coordonnées
                                    GPS France</a></u></p>

                        <div class="col-sm-6">
                            <h5>Latitude</h5>
                            <x-input type="text" class="form-control" name="latitude" placeholder="Latitude"
                                     value="{{$editAgence['latitude']}}" required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Longitude</h5>
                            <x-input type="text" class="form-control" name="longitude" placeholder="Longitude"
                                     value="{{$editAgence['longitude']}}" required></x-input>
                        </div>

                    </div>

                    <hr class="my-5">

                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Coordonnées de l'agence
                    </h2>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <h5>Téléphone</h5>
                            <x-input type="text" class="form-control" name="phone" placeholder="+33 (0). .. .. .. .."
                                     value="{{$editAgence['phone']}}" required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Email</h5>
                            <x-input type="email" class="form-control" name="mail" placeholder="Email"
                                     value="{{$editAgence['mail']}}" required></x-input>
                        </div>

                        <div class="col-sm-12">
                            <h5>Address</h5>
                            <x-input type="text" class="form-control" name="address" placeholder="Address"
                                     value="{{$editAgence['address']}}" required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <h5>Code postal</h5>
                            <x-input type="number" class="form-control" name="postal_code" placeholder="Code postal"
                                     value="{{$editAgence['postal_code']}}" required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <h5>Ville</h5>
                            <x-input type="text" class="form-control" name="city" placeholder="Ville"
                                     value="{{$editAgence['city']}}" required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <h5>Pays</h5>
                            <x-input type="text" class="form-control" name="country" placeholder="Pays"
                                     value="{{$editAgence['country']}}" required></x-input>
                        </div>

                    </div>

                    <hr class="my-5">

                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Horaires d'ouverture de l'agence
                    </h2>
                    <div class="row g-3">

                        <div class="col-sm-4">
                            <h5>Du lundi au jeudi</h5>
                            <x-input type="text" class="form-control" name="hours_week"
                                     placeholder="08:00-12:00 / 13:30-18:30"
                                     value="{{$editAgence['hours_week']}}" required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <h5>Du vendredi</h5>
                            <x-input type="text" class="form-control" name="hours_end_week"
                                     placeholder="08:00-12:00 / 13:30-18:30"
                                     value="{{$editAgence['hours_end_week']}}" required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <h5>Du samedi</h5>
                            <x-input type="text" class="form-control" name="hours_weekend"
                                     placeholder="08:00-12:00 / Fermé" value="{{$editAgence['hours_weekend']}}"
                                     required></x-input>
                        </div>

                    </div>

                    <hr class="my-5">

                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Logo et description
                    </h2>
                    <div class="row g-3">

                        <div class="col-sm-6">
                            <h5>Description</h5>
                            <x-input type="text" class="form-control" name="alt"
                                     placeholder="Description balise Alt" value="{{$editAgence['alt']}}"
                                     required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Lien du logo</h5>
                            <x-input id="imgSelect" type="text" class="form-control" name="logo"
                                     list="imageList" value="{{$editAgence['logo']}}" required></x-input>
                            <datalist id="imageList" class="up rounded-md shadow-md">
                                @foreach($directories as $directory)
                                    @foreach($images as $image)
                                        @if (str_contains($image['path'], $directory) && ($directory == "agencies" || $directory == "logos"))
                                            <option
                                                value="{{$image['path']}}">
                                                Nom : {{$image['name']}}
                                            </option>
                                        @endif
                                    @endforeach
                                @endforeach
                            </datalist>
                        </div>

                        <div class="col-sm-12" style="display: flex; justify-content: space-evenly">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image actuelle</h5>
                                <img src="{{$editAgence['logo']}}" style="height: auto; width: 300px !important;">
                                @foreach($images as $image)
                                    @if ($image['path'] === $editAgence['logo'])
                                        <p>{{$image['name']}}</p>
                                    @endif
                                @endforeach
                            </div>
                            <div class="vr" style="height: auto !important;"></div>
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image changée</h5>
                                <img id="imgChoozen" alt="Choisissez votre nouvelle image" src=""
                                     style="height: auto; width: 300px !important;"/>
                                <script>
                                    $(document).ready(function () {
                                        $("#imgSelect").change(function () {
                                            var src = $(this).val();
                                            $('#imgChoozen').attr('src', src);
                                        });
                                    });
                                </script>
                            </div>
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
                    <form class="delete-agence" action="/bo-groupe-mo/agence/delete/{{$editAgence['id']}}"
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
