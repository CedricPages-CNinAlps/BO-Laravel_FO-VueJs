<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouveau collaborateur') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
            <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('employees-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouveau collaborateur</h1>

            <form class="newEmployee" method="POST" action="{{ route('added-employee') }}">
                @csrf
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Informations générales
                    </h2>
                    <div class="row g-3">

                        <div class="col-sm-12">
                            <x-label for="teams_id" class="form-label">Equipe</x-label>
                            <select name="teams_id" id="teams_id" class="up rounded-md shadow-md">
                                <option value="">Choisir l'équipe de rattachement .....</option>
                                @foreach($teams as $team)
                                    <option value="{{$team['id']}}">{{$team['id']}} - {{$team['name']}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-4">
                            <x-label for="first_name" class="form-label">Prénom</x-label>
                            <x-input type="text" class="form-control" name="first_name" placeholder="Prénom"
                                     required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <x-label for="last_name" class="form-label">Nom</x-label>
                            <x-input type="text" class="form-control" name="last_name" placeholder="Nom"
                                     required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <x-label for="function" class="form-label">Fonction <i style="font-size: xx-small">(Facultatif)</i>
                            </x-label>
                            <x-input type="text" class="form-control" name="function" placeholder="Fonction"
                                     required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="img" class="form-label">Lien du portrait
                            </x-label>
                            {{--                        <x-input type="text" class="form-control" name="img" placeholder="Lien"--}}
                            {{--                                 required></x-input>--}}
                            <x-input id="imgSelect" type="text" class="form-control" name="img"
                                     placeholder="URL image extérieure au site"
                                     list="imageList" required></x-input>
                            <datalist id="imageList" class="up rounded-md shadow-md">
                                @foreach($directories as $directory)
                                    @foreach($images as $image)
                                        @if (str_contains($image['path'], $directory) && $directory == "employees")
                                            <option
                                                value="{{$image['path']}}">
                                                {{--{{ ucfirst(str_replace("/storage/assets/","",$image['path']))}}--}}
                                                Nom : {{$image['name']}}
                                            </option>
                                        @endif
                                    @endforeach
                                @endforeach
                            </datalist>
                            <i style="font-size: xx-small" class="text-left">Si pas de photo, utiliser :
                                <ul>
                                    <li>pour un homme : https://cdn.vuetifyjs.com/images/lists/1.jpg</li>
                                    <li>pour une femme : https://cdn.vuetifyjs.com/images/lists/4.jpg</li>
                                </ul>
                            </i>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="alt" class="form-label">Description du portrait
                            </x-label>
                            <x-input type="text" class="form-control" name="alt" placeholder="Description"
                                     required></x-input>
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

                    <p class="validation"><strong>Pour confirmer la nouvelle équipe, cliquez sur "Ajouter".</strong></p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Ajouter') }}
                    </x-button>
                </div>
            </form>
        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('employees-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>

</x-app-layout>
