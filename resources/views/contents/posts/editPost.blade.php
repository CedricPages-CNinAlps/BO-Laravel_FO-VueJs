<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un article') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('posts-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Article :<br>{{ $editPost->name }}</h1>
        Lien : <a href="{{config('app.url')}}/actualites/{{$editPost->urlSEO}}" target="_blank">{{config('app.url')}}/actualites/{{$editPost->urlSEO}}</a>

            <hr class="my-5">

            <form action="/bo-groupe-mo/posts/update/{{$editPost['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales de l'article
                </h2>

                <div class="row g-3">

                    <div class="form-group">
                        <h5>Editer/corriger le contenu de l'article</h5>
                        <p style="color: red"><i>Attention pour l'ajout de medias vidéo, seul le lien fourni dans
                                l'onglet "Vidéos" est utilisable, import extérieur bloqué</i></p>
                        <div class="row">
                            <div class="col-xs-2 col-sm-2 col-md-2">
                                <h5>Nb de colonne article</h5>
                                <select name="columncount" id="columncount" class="up rounded-md shadow-md" style="width: 250px; margin-bottom: 10px">
                                    {{--                            Valeur par défaut sur Other --}}
                                    @if($editPost->columncount === 1)
                                        <option value="{{ $editPost->columncount }}">Valeur actuelle {{ $editPost->columncount }} colonne</option>
                                    @else
                                        <option value="{{ $editPost->columncount }}">Valeur actuelle {{ $editPost->columncount }} colonnes</option>
                                    @endif
                                    <option value="1">1 colonne</option>
                                    <option value="2">2 colonnes</option>
                                    <option value="3">3 colonnes</option>
                                </select>
                            </div>
                            <div class="col-xs-10 col-sm-10 col-md-10">
                                <h5>Espace entre les colonnes</h5>
                                <x-input type="number" name="columngap" class="form-control" value="{{ $editPost->columngap }}" placeholder="Espace entre colonne ... px, maximum 150px" min="0" max="150">{{ $editPost->columngap }}</x-input>
                            </div>
                        </div>
                        <textarea style="height: 1500px"
                                  data-id="{{ $editPost->id }}"
                                  data-type="{{ get_class($editPost) }}"
                                  data-url="{{ route('attachments.store') }}"
                                  class="form-control"
                                  id="editor"
                                  name="content"
                                  required>{{ $editPost->content }}
                        </textarea>
                    </div>

                    <div class="col-sm-12">
                        <h5>Editer/corriger le résumé de l'article</h5>
                        <textarea type="textarea"
                                  id="editor2"
                                  class="form-control" name="abstract" placeholder="Résumé de l'article"
                                  required value="{{ $editPost->abstract }}" required
                                  style="height: 350px; max-width: 1300px">{{ $editPost->abstract }}</textarea>
                    </div>

                </div>
                <hr class="my-5">

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Image et description pour la carte de l'article
                </h2>

                <div class="row g-3">

                    <div class="col-sm-6">
                        <h5>Editer/corriger la description de l'image</h5>
                        <x-input type="text" class="form-control" name="alt" value="{{ $editPost->alt }}"
                                 required></x-input>

                    </div>

                    <div class="col-sm-6">
                        <h5>Editer/corriger le lien de l'image</h5>
                        {{--                    <x-input type="text" class="form-control" name="img" value="{{ $editPost->img }}" required></x-input>--}}
                        <x-input id="imgSelect" type="text" class="form-control" name="img" placeholder="URL image extérieure au site"
                                 list="imageList" value="{{$editPost->img}}" required>{{$editPost->img}}</x-input>
                        <datalist id="imageList" class="up rounded-md shadow-md">
                            @foreach($directories as $directory)
                                @foreach($images as $image)
                                    @if (str_contains($image['path'], $directory) && $directory == "post-articles")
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

                    <div class="col-sm-12" style="display: flex; justify-content: space-evenly">
                        <div style="display: flex;flex-direction: column;align-items: center">
                            <h5>Image actuelle</h5>
                            <img src="{{$editPost['img']}}" style="height: auto; width: 300px !important;">
                            @foreach($images as $image)
                                @if ($image['path'] === $editPost['img'])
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

                <p class="validation"><strong>Après tous changements</strong> dans les champs d'informations,
                    <strong>cliquez sur "Mettre à jour"</strong>.</p>
                <x-button class="ml-3 btn-success" style="color: white">
                    {{ __('Mettre à jour') }}
                </x-button>
            </form>
            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                <div class="container text-center">
                    <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                    <form class="delete-agence" action="/bo-groupe-mo/posts/delete/{{$editPost['id']}}"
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
                       href="{{ route('posts-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>

</x-app-layout>
