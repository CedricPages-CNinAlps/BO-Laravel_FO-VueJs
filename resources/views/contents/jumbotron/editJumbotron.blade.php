<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un jumbotron') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('jumbotrons-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Edition jumbotron : {{strip_tags($editJumbotron['title'])}}
                </h1>

            <form class="manage-jumbotron" action="/bo-groupe-mo/jumbotron/update/{{$editJumbotron['id']}}"
                  method="post">
                {{ method_field('PUT') }}
                @csrf

                <div>

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations générales
                    </h2>

                    <div class="row g-3">
                        <div class="col-sm-3">
                            <h5>Pages de rattachement</h5>
                            <select name="header_onglets_id" id="header_onglets_id" class="up rounded-md shadow-md"
                                    required>
                                @foreach($onglets as $onglet)
                                    @if($editJumbotron['header_onglets_id'] === $onglet['id'])
                                        <option selected="{{$editJumbotron['header_onglets_id']}}" value="{{$editJumbotron['header_onglets_id']}}">Act : {{$editJumbotron['header_onglets_id']}} - {{$onglet['onglet']}}</option>
                                    @endif
                                    <option value="{{$onglet['id']}}">{{$onglet['id']}} - {{$onglet['onglet']}}</option>
                                @endforeach
                            </select>

                        </div>

                        <div class="col-sm-9">
                            <h5>Titre</h5>
{{--                            <x-input type="text" class="form-control" name="title" placeholder="Titre"--}}
{{--                                     value="{{$editJumbotron['title']}}" required></x-input>--}}
                            <textarea id="editorTitre" style="height: 300px !important;"
                                      type="textarea" class="form-control" name="title" placeholder="Titre"
                                     value="{{$editJumbotron['title']}}" required>{{$editJumbotron['title']}}</textarea>
                        </div>

{{--                        <div class="col-sm-12">--}}
{{--                            <h5>Contenu</h5>--}}
{{--                            <textarea type="textarea" class="form-control" name="content" placeholder="Contenu"--}}
{{--                                      id="editor2" style="height: 350px"--}}
{{--                                      value="{{$editJumbotron['content']}}">{{$editJumbotron['content']}}</textarea>--}}
{{--                        </div>--}}

                        <div class="col-sm-6">
                            <h5>Lien de l'image</h5>
                            {{--                        <x-input type="text" class="form-control" name="img" placeholder="Lien"--}}
                            {{--                                 value="{{$editJumbotron['img']}}" required></x-input>--}}
                            <x-input id="imgSelect" type="text" class="form-control" name="img"
                                     placeholder="URL image extérieure au site"
                                     list="imageList" value="{{$editJumbotron['img']}}"
                                     required>{{$editJumbotron['img']}}</x-input>
                            <datalist id="imageList" class="up rounded-md shadow-md">
                                @foreach($directories as $directory)
                                    @foreach($images as $image)
                                        @if (str_contains($image['path'], $directory) && ($directory == "jumbotrons" || $directory == "other"))
                                            <option
                                                value="{{$image['path']}}">
                                                {{--                                                {{ ucfirst(str_replace("/storage/assets/","",$image['path']))}}--}}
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
                                     value="{{$editJumbotron['alt']}}" required></x-input>
                        </div>

                        <div class="col-sm-12" style="display: flex; justify-content: space-evenly">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image actuelle</h5>
                                <img src="{{$editJumbotron['img']}}" style="height: auto; width: 600px !important;">
                                @foreach($images as $image)
                                    @if ($image['path'] === $editJumbotron['img'])
                                        <p>{{$image['name']}}</p>
                                    @endif
                                @endforeach
                            </div>
                            <div class="vr" style="height: auto !important;"></div>
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image changée</h5>
                                <img id="imgChoozen" alt="Choisissez votre nouvelle image" src=""
                                     style="height: auto; width: 600px !important;"/>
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
                    <form class="delete-jumbotron" action="/bo-groupe-mo/jumbotron/delete/{{$editJumbotron['id']}}"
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
                       href="{{ route('jumbotrons-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>
</x-app-layout>
