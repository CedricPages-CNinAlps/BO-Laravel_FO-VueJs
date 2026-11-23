<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un pilier') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('pillars-manage') }}"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Pilier {{$editPillar['name']}}
                édition</h1>

            <form class="manage-activity" action="/bo-groupe-mo/pillar/update/{{$editPillar['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <div>

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations générales
                    </h2>

                    <div class="row g-3">
                        <div class="col-sm-12">
                            <h5>Nom du pilier</h5>
                            <x-input type="text" class="form-control" name="name" placeholder="Nom du pilier"
                                     value="{{$editPillar['name']}}" required></x-input>
                        </div>

                        <div class="col-sm-12">
                            <h5>Description</h5>
                            <p style="color: red"><i>Attention pour l'ajout de medias vidéo, seul le lien fourni dans
                                    l'onglet "Vidéos" est utilisable, import extérieur bloqué</i></p>
                            <textarea type="text"
{{--                                      data-id="{{ $editPillar->id }}"--}}
{{--                                      data-type="{{ get_class($editPillar) }}"--}}
{{--                                      data-url="{{ route('attachments.store') }}"--}}
                                      class="form-control"
                                      id="editor"
                                      name="description" placeholder="Description"
                                      value="{{$editPillar['description']}}" required
                                      style="height: 350px">{{$editPillar['description']}}</textarea>
                        </div>

                        <div class="col-sm-6">
                            <h5>Lien de l'image</h5>
                            <x-input id="imgSelect" type="text" class="form-control" name="img"
                                     placeholder="URL image extérieure au site"
                                     list="imageList" value="{{$editPillar['img']}}"
                                     required>{{$editPillar['img']}}</x-input>
                            <datalist id="imageList" class="up rounded-md shadow-md">
                                @foreach($directories as $directory)
                                    @foreach($images as $image)
                                        @if (str_contains($image['path'], $directory) && ($directory == "pillars" || $directory == "other"))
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
                                     value="{{$editPillar['alt']}}" required></x-input>
                        </div>

                        <div class="col-sm-12" style="display: flex; justify-content: space-evenly">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image actuelle</h5>
                                <img src="{{$editPillar['img']}}" style="height: auto; width: 300px !important;">
                                @foreach($images as $image)
                                    @if ($image['path'] === $editPillar['img'])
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
                <form class="delete-Activity" action="/bo-groupe-mo/pillar/delete/{{$editPillar['id']}}"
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
