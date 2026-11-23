<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une nouvelle activité') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('activity-manage') }}"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvelle activité</h1>

{{--        <form class="newActivity" method="POST" action="{{ route('added-activity', [$activityAdd]) }}">--}}
        <form class="newActivity" method="POST" action="{{ route('added-activity') }}">
            @csrf
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales
                </h2>
                <div class="row g-3">
                    <div class="col-sm-12">
                        <x-label for="name" class="form-label">Nom de l'activité</x-label>
                        <x-input type="text" class="form-control" name="name" placeholder="Nom de l'activité"></x-input>
                    </div>

                    <div class="col-sm-12">
                        <x-label for="description" class="form-label">Description</x-label>
                        <p style="color: red"><i>Attention pour l'ajout de medias vidéo, seul le lien fourni dans l'onglet "Vidéos" est utilisable, import extérieur bloqué</i></p>
                        <textarea type="textarea" id="editor" class="form-control" name="description" placeholder="Description"
                                  style="height: 400px; max-width: 1300px"
{{--                                  data-id="{{ $activityAdd->id }}"--}}
{{--                                  data-type="{{ get_class($activityAdd) }}"--}}
{{--                                  data-url="{{ route('attachments.store') }}"--}}
                        ></textarea>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="img" class="form-label">Lien de l'image</x-label>
                        <x-input id="imgSelect" type="text" class="form-control" name="img"
                                 placeholder="URL image extérieure au site"
                                 list="imageList" required></x-input>
                        <datalist id="imageList" class="up rounded-md shadow-md">
                            @foreach($directories as $directory)
                                @foreach($images as $image)
                                    @if (str_contains($image['path'], $directory) && ($directory == "activities" || $directory == "other"))
                                        <option
                                            value="{{$image['path']}}">
                                            Nom : {{$image['name']}}
                                        </option>
                                    @endif
                                @endforeach
                            @endforeach
                        </datalist>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="alt" class="form-label">Description de l'image</x-label>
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

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations complémentaires
                </h2>
                <div class="row g-3">
                    <div class="col-sm-12">
                        <x-label for="homeName" class="form-label">Nom de l'activité pour la homepage</x-label>
                        <x-input type="text" class="form-control" name="homeName" placeholder="Nom de l'activité"></x-input>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="homeImg" class="form-label">Lien de l'image pour la homepage</x-label>
                        <x-input id="imgSelect1" type="text" class="form-control" name="homeImg"
                                 placeholder="URL image extérieure au site"
                                 list="imageList"></x-input>
                        <datalist id="imageList" class="up rounded-md shadow-md">
                            @foreach($directories as $directory)
                                @foreach($images as $image)
                                    @if (str_contains($image['path'], $directory) && ($directory == "activities" || $directory == "other"))
                                        <option
                                            value="{{$image['path']}}">
                                            Nom : {{$image['name']}}
                                        </option>
                                    @endif
                                @endforeach
                            @endforeach
                        </datalist>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="homeAlt" class="form-label">Description de l'image pour la homepage</x-label>
                        <x-input type="text" class="form-control" name="homeAlt" placeholder="Description"
                                 ></x-input>
                    </div>
                        <div class="col-sm-12" style="display: flex; justify-content: center">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image chargée</h5>
                                <img id="imgChoozen1" alt="Choisissez votre nouvelle image" src=""
                                     style="height: auto; width: 300px !important;"/>
                                <script>
                                    $(document).ready(function () {
                                        $("#imgSelect1").change(function () {
                                            var src = $(this).val();
                                            $('#imgChoozen1').attr('src', src);
                                        });
                                    });
                                </script>
                            </div>
                        </div>
                </div>

                <hr class="my-5">

                <p class="validation"><strong>Pour confirmer la nouvelle activité, cliquez sur "Ajouter".</strong></p>
                <x-button class="ml-3 btn-success" style="color: white">
                    {{ __('Ajouter') }}
                </x-button>

            </div>
        </form>

        @else
            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif

    </section>

</x-app-layout>
