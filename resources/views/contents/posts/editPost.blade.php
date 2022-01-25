<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un article') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/posts/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Article :<br>{{ $editPost->name }}</h1>

        <hr class="my-5">

        <form action="/bo-groupe-mo/posts/update/{{$editPost['id']}}" method="post">
            {{ method_field('PUT') }}
            @csrf

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Informations générales de l'article
            </h2>

            <div class="row g-3">
                <div class="col-sm-12">
                    <h5>Editer/corriger le titre de l'article</h5>
                    <x-input type="text" class="form-control attention" name="name" placeholder="Nom de l'article"
                             value="{{ $editPost->name }}" required></x-input>
                    <p><i style="color: red"><strong>	&uarr;	&uarr;	&uarr; Attention : le titre de l'article défini l'URL d'accès à celui-ci, celle-ci est <u>définitive lors de l'ajout et ne peut-être modifié après</u> &uarr;	&uarr;	&uarr; </strong></i></p>
                </div>

                <div class="form-group">
                    <h5>Editer/corriger le contenu de l'article</h5>
                    <p style="color: red"><i>Attention pour l'ajout de medias vidéo, seul le lien fourni dans l'onglet "Vidéos" est utilisable, import extérieur bloqué</i></p>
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

                <div class="col-sm-9">
                    <h5>Editer/corriger le résumé de l'article</h5>
                    <textarea type="textarea"
                              id="editor2"
                              class="form-control" name="abstract" placeholder="Résumé de l'article"
                             required value="{{ $editPost->abstract }}" required style="height: 350px; max-width: 1300px">{{ $editPost->abstract }}</textarea>
                </div>

                <div class="col-sm-3">
                    <x-label class="form-label">Utilisation du bloc</x-label>
                    <div style="text-align: left; font-size: 14px">Vous pouvez utiliser dans cette partie des
                        balises de mise en forme HTML, en y entourant le texte voulu. <br><br>
                        <ul>
                            <li><u>Texte en gras :</u> &lt;strong&gt; <strong>Gras</strong> &lt;/strong&gt;</li>
                            <li><u>Texte en italique :</u> &lt;i&gt; <i>Italique</i> &lt;/i&gt;</li>
                            <li><u>Texte en souligné :</u> &lt;u&gt; <u>Souligné</u> &lt;/u&gt;</li>
                            <li><u>Faire une liste :</u>
                                <blockquote>&lt;ul&gt;
                                    <ul>
                                        <li>&lt;li&gt; Point 1 &lt;/li&gt;</li>
                                        <li>&lt;li&gt; Point ... &lt;/li&gt;</li>
                                    </ul> &lt;/ul&gt;
                                </blockquote>
                            </li>
                            <li><u>Mettre un lien :</u><br> &lt;a href="https://fr.wikipedia.org/"&gt; <a href="https://fr.wikipedia.org/">Wikipedia</a> &lt;/a&gt;</li>
                        </ul>
                    </div>
                </div>

            </div>
            <hr class="my-5">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Image et description pour la carte de l'article
            </h2>

            <div class="row g-3">

                <div class="col-sm-6">
                    <h5>Editer/corriger la description de l'image</h5>
                    <x-input type="text" class="form-control" name="alt" value="{{ $editPost->alt }}" required></x-input>

                </div>

                <div class="col-sm-6">
                    <h5>Editer/corriger le lien de l'image</h5>
{{--                    <x-input type="text" class="form-control" name="img" value="{{ $editPost->img }}" required></x-input>--}}
                    <x-input type="text" class="form-control" name="img" placeholder="URL image extérieure au site"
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

            </div>

            <hr class="my-5">

            <p class="validation"><strong>Après tous changements</strong> dans les champs d'informations,
                <strong>cliquez sur "Mettre à jour"</strong>.</p>
            <x-button class="ml-3 btn-success" style="color: white">
                {{ __('Mettre à jour') }}
            </x-button>
        </form>
        <div class="container text-center">
            <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
            <form class="delete-agence" action="/bo-groupe-mo/posts/delete/{{$editPost['id']}}"
                  method="post">
                @method('DELETE')
                @csrf
                <x-button class="ml-3 btn btn-danger" type="submit" style="color: white">{{ __('Supprimer') }}</x-button>
            </form>
        </div>

{{--        <script src="//cloud.tinymce.com/stable/tinymce.min.js"></script>--}}
{{--        <script src="https://unpkg.com/axios/dist/axios.min.js"></script>--}}
{{--        <script src="/js/editor.js"></script>--}}

    </section>

</x-app-layout>
