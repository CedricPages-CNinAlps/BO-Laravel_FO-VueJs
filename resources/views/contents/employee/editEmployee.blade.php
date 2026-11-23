<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un collaborateur') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))

            <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('employees-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">
                Collaborateur {{$editEmployee['first_name']}} {{$editEmployee['last_name']}} édition</h1>

            <form class="manage-employee" action="/bo-groupe-mo/employee/update/{{$editEmployee['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <div>

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations générales
                    </h2>

                    <div class="row g-3">
                        <div class="col-sm-12">
                            <h5>Equipe</h5>
                            <select name="teams_id" id="teams_id" class="up rounded-md shadow-md">
                                @foreach($teams as $team)
                                    @if($editEmployee['teams_id'] === $team['id'])
                                        <option selected="{{$editEmployee['teams_id']}}" value="{{$editEmployee['teams_id']}}">Act : {{$editEmployee['teams_id']}} - {{$team['name']}}</option>
                                    @endif
                                    <option value="{{$team['id']}}">{{$team['id']}} - {{$team['name']}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-4">
                            <h5>Prénom</h5>
                            <x-input type="text" class="form-control" name="first_name" placeholder="Prénom"
                                     value="{{$editEmployee['first_name']}}" required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <h5>Nom</h5>
                            <x-input type="text" class="form-control" name="last_name" placeholder="Nom"
                                     value="{{$editEmployee['last_name']}}" required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <h5>Fonction <i style="font-size: xx-small">(Facultatif)</i></h5>
                            <x-input type="text" class="form-control" name="function" placeholder="Fonction"
                                     value="{{$editEmployee['function']}}" required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Lien du portrait</h5>
                            {{--                        <x-input type="text" class="form-control" name="img" placeholder="Lien"--}}
                            {{--                                 value="{{$editEmployee['img']}}" required></x-input>--}}
                            <x-input id="imgSelect" type="text" class="form-control" name="img"
                                     placeholder="URL image extérieure au site"
                                     list="imageList" value="{{$editEmployee['img']}}"
                                     required>{{$editEmployee['img']}}</x-input>
                            <datalist id="imageList" class="up rounded-md shadow-md">
                                @foreach($directories as $directory)
                                    @foreach($images as $image)
                                        @if (str_contains($image['path'], $directory) && $directory == "employees")
                                            <option
                                                value="{{$image['path']}}">
                                                {{--                                            {{ ucfirst(str_replace("/images/import/","",$image['path']))}} ---}}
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
                            <h5>Description du portrait</h5>
                            <x-input type="text" class="form-control" name="alt" placeholder="Description"
                                     value="{{$editEmployee['alt']}}" required></x-input>
                        </div>

                        <div class="col-sm-12" style="display: flex; justify-content: space-evenly">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image actuelle</h5>
                                <img src="{{$editEmployee['img']}}" style="height: auto; width: 300px !important;">
                                @foreach($images as $image)
                                    @if ($image['path'] === $editEmployee['img'])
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
                    <form class="delete-employee" action="/bo-groupe-mo/employee/delete/{{$editEmployee['id']}}"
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
                       href="{{ route('employees-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>
</x-app-layout>
