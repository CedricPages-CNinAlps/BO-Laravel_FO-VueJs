<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
{{--            {{ __('Editer les informations d\'une activité') }}--}}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('activity-manage') }}"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Activité {{$editActivity['name']}}
                édition</h1>

            <form class="manage-activity" action="/bo-groupe-mo/activity/update/{{$editActivity['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <div>

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations générales
                    </h2>

                    <div class="row g-3">
                        <div class="col-sm-12">
                            <h5>Nom de l'activité</h5>
                            <x-input type="text" class="form-control" name="name" placeholder="Nom de l'activité"
                                     value="{{$editActivity['name']}}" required></x-input>
                        </div>

                        <div class="col-sm-12">
                            <h5>Description</h5>
                            <p style="color: red"><i>Attention pour l'ajout de medias vidéo, seul le lien fourni dans
                                    l'onglet "Vidéos" est utilisable, import extérieur bloqué</i></p>
                            <textarea type="text"
{{--                                      data-id="{{ $editActivity->id }}"--}}
{{--                                      data-type="{{ get_class($editActivity) }}"--}}
{{--                                      data-url="{{ route('attachments.store') }}"--}}
                                      class="form-control"
                                      id="editor"
                                      name="description" placeholder="Description"
                                      value="{{$editActivity['description']}}" required
                                      style="height: 350px">{{$editActivity['description']}}</textarea>
                        </div>

                        <div class="col-sm-6">
                            <h5>Lien de l'image</h5>
                            {{--                        <x-input type="text" class="form-control" name="img" placeholder="Lien"--}}
                            {{--                                 value="{{$editJumbotron['img']}}" required></x-input>--}}
                            <x-input id="imgSelect" type="text" class="form-control" name="img"
                                     placeholder="URL image extérieure au site"
                                     list="imageList" value="{{$editActivity['img']}}"
                                     required>{{$editActivity['img']}}</x-input>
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
                            <h5>Description de l'image</h5>
                            <x-input type="text" class="form-control" name="alt" placeholder="Description"
                                     value="{{$editActivity['alt']}}" required></x-input>
                        </div>

                        <div class="col-sm-12" style="display: flex; justify-content: space-evenly">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image actuelle</h5>
                                <img src="{{$editActivity['img']}}" style="height: auto; width: 300px !important;">
                                @foreach($images as $image)
                                    @if ($image['path'] === $editActivity['img'])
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

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations complémentaires
                    </h2>

                    <div class="row g-3">
                        <div class="col-sm-12">
                            <h5>Nom de l'activité pour la home page</h5>
                            <x-input type="text" class="form-control" name="homeName" placeholder="Nom de l'activité"
                                     value="{{$editActivity['homeName']}}"></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Lien de l'image pour la home page</h5>
                            <x-input id="imgSelect2" type="text" class="form-control" name="homeImg"
                                     placeholder="URL image extérieure au site"
                                     list="imageList" value="{{$editActivity['homeImg']}}">
                                {{$editActivity['homeImg']}}</x-input>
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
                            <h5>Description de l'image pour la home page</h5>
                            <x-input type="text" class="form-control" name="homeAlt" placeholder="Description"
                                     value="{{$editActivity['homeAlt']}}"></x-input>
                        </div>

                        <div class="col-sm-12" style="display: flex; justify-content: space-evenly">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image actuelle</h5>
                                <img src="{{$editActivity['homeImg']}}" style="height: auto; width: 300px !important;">
                                @foreach($images as $image)
                                    @if ($image['path'] === $editActivity['homeImg'])
                                        <p>{{$image['name']}}</p>
                                    @endif
                                @endforeach
                            </div>
                            <div class="vr" style="height: auto !important;"></div>
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image changée</h5>
                                <img id="imgChoozen2" alt="Choisissez votre nouvelle image" src=""
                                     style="height: auto; width: 300px !important;"/>
                                <script>
                                    $(document).ready(function () {
                                        $("#imgSelect2").change(function () {
                                            var src = $(this).val();
                                            $('#imgChoozen2').attr('src', src);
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
                <form class="delete-Activity" action="/bo-groupe-mo/activity/delete/{{$editActivity['id']}}"
                      method="post">
                    @method('DELETE')
                    @csrf
                    <x-button class="ml-3 btn btn-danger" type="submit"
                              style="color: white">{{ __('Supprimer') }}</x-button>
                </form>
            </div>
            @endif

        @else
            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>
</x-app-layout>
