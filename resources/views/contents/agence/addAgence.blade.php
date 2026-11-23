<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une nouvelle agence') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('agence-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvelle agence</h1>

            <form class="newAgence" method="POST" action="{{ route('added-agence') }}">
                @csrf
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Informations générales
                    </h2>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <x-label for="name" class="form-label">Nom de l'agence</x-label>
                            <x-input type="text" class="form-control" name="name" placeholder="Nom de l'agence"
                                     required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="localisation" class="form-label">Localisation<i>(Nom de la zone de vente)</i>
                            </x-label>
                            <x-input type="text" class="form-control" name="localisation" placeholder="Localisation"
                                     required></x-input>
                        </div>

                        <p>Trouver les coordonnées GPS sur <u><a href="https://www.coordonnees-gps.fr/" target="_blank">Coordonnées
                                    GPS France</a></u></p>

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

                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Coordonnées de l'agence
                    </h2>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <x-label for="phone" class="form-label">Téléphone</x-label>
                            <div class="input-group has-validation">
                                <span class="input-group-text">№</span>
                                <x-input type="text" class="form-control" name="phone"
                                         placeholder="+33 (0). .. .. .. .."
                                         required></x-input>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="mail" class="form-label">Email</x-label>
                            <div class="input-group has-validation">
                                <span class="input-group-text">@</span>
                                <x-input type="email" class="form-control" name="mail" placeholder="Email"
                                         required></x-input>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <x-label for="address" class="form-label">Address</x-label>
                            <x-input type="text" class="form-control" name="address" placeholder="Address"
                                     required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <x-label for="postal_code" class="form-label">Code postal</x-label>
                            <x-input type="number" class="form-control" name="postal_code" placeholder="Code postal"
                                     required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <x-label for="city" class="form-label">Ville</x-label>
                            <x-input type="text" class="form-control" name="city" placeholder="Ville"
                                     required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <x-label for="country" class="form-label">Pays</x-label>
                            <x-input type="text" class="form-control" name="country" placeholder="Pays"
                                     required></x-input>
                        </div>

                    </div>

                    <hr class="my-5">

                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Horaires d'ouverture de l'agence
                    </h2>
                    <div class="row g-3">

                        <div class="col-sm-4">
                            <x-label for="hours_week" class="form-label">Du lundi au jeudi</x-label>
                            <x-input type="text" class="form-control" name="hours_week"
                                     placeholder="08:00-12:00 / 13:30-18:30" required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <x-label for="hours_end_week" class="form-label">Du vendredi</x-label>
                            <x-input type="text" class="form-control" name="hours_end_week"
                                     placeholder="08:00-12:00 / 13:30-18:30" required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <x-label for="hours_weekend" class="form-label">Du samedi</x-label>
                            <x-input type="text" class="form-control" name="hours_weekend"
                                     placeholder="08:00-12:00 / Fermé" required></x-input>
                        </div>

                    </div>

                    <hr class="my-5">

                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Logo et description
                    </h2>
                    <div class="row g-3">

                        <div class="col-sm-6">
                            <x-label for="alt" class="form-label">Description</x-label>
                            <x-input type="text" class="form-control" name="alt"
                                     placeholder="Description balise Alt" required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="logo" class="form-label">Lien du logo</x-label>

                            <x-input id="imgSelect" type="text" class="form-control" name="logo"
                                     placeholder="URL image extérieure au site"
                                     list="imageList" required></x-input>
                            <datalist id="imageList" class="up rounded-md shadow-md">
                                @foreach($directories as $directory)
                                    @foreach($images as $image)
                                        @if (str_contains($image['path'], $directory) && $directory == "agencies")
                                            <option
                                                value="{{$image['path']}}">
                                                Nom : {{$image['name']}}
                                            </option>
                                        @endif
                                    @endforeach
                                @endforeach
                            </datalist>
                        </div>
                        <div class="col-sm-12" style="display: flex; justify-content: center">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image chargée</h5>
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

                    <p class="validation"><strong>Pour confirmer la nouvelle agence, cliquez sur "Ajouter".</strong></p>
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
                       href="{{ route('agence-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>

</x-app-layout>
