<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une nouveau article') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('posts-manage') }}"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvel article</h1>
        <div>
            <form class="newArticle" method="post" action="{{ route('added-article') }}">
                @csrf
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    <strong>Etape 1</strong><br>
                    Image et description pour la carte de l'article
                </h2>
                <div class="row g-3">

                    <div class="col-sm-12">
                        <x-label for="name" class="form-label">Titre de l'article</x-label>
                        <x-input type="text" class="form-control attention" name="name" placeholder="Nom de l'article"
                                 required></x-input>
                        <p><i style="color: red"><strong>	&uarr;	&uarr;	&uarr; Attention : le titre défini l'URL d'accès à l'article, celle-ci est définitive une fois l'enregistrement effectué 	&uarr;	&uarr;	&uarr;</strong></i></p>
                    </div>

                    <div class="col-sm-12">
                        <x-label for="abstract" class="form-label">Résumé de l'article</x-label>
                        <textarea type="textarea" id="editor2" class="form-control" name="abstract" placeholder="Résumé de l'article"
                                  style="height: 1000px; max-width: 1300px"></textarea>
                    </div>

{{--                    <div class="col-sm-3">--}}
{{--                        <x-label class="form-label">Utilisation du bloc</x-label>--}}
{{--                        <div style="text-align: left; font-size: 14px">Vous pouvez utiliser dans cette partie des--}}
{{--                            balises de mise en forme HTML, en y entourant le texte voulu. <br><br>--}}
{{--                            <ul>--}}
{{--                                <li><u>Texte en gras :</u> &lt;strong&gt; <strong>Gras</strong> &lt;/strong&gt;</li>--}}
{{--                                <li><u>Texte en italique :</u> &lt;i&gt; <i>Italique</i> &lt;/i&gt;</li>--}}
{{--                                <li><u>Texte en souligné :</u> &lt;u&gt; <u>Souligné</u> &lt;/u&gt;</li>--}}
{{--                                <li><u>Faire une liste :</u>--}}
{{--                                    <blockquote>&lt;ul&gt;--}}
{{--                                        <ul>--}}
{{--                                            <li>&lt;li&gt; Point 1 &lt;/li&gt;</li>--}}
{{--                                            <li>&lt;li&gt; Point ... &lt;/li&gt;</li>--}}
{{--                                        </ul> &lt;/ul&gt;--}}
{{--                                    </blockquote>--}}
{{--                                </li>--}}
{{--                                <li><u>Mettre un lien :</u><br> &lt;a href="https://fr.wikipedia.org/" target="_blank"&gt; <a href="https://fr.wikipedia.org/">Wikipedia</a> &lt;/a&gt;</li>--}}
{{--                            </ul>--}}
{{--                        </div>--}}
{{--                    </div>--}}


                    <div class="col-sm-6">
                        <x-label for="alt" class="form-label">Description de l'image</x-label>
                        <x-input type="text" class="form-control" name="alt"
                                 placeholder="Description balise Alt" required></x-input>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="img" class="form-label">Lien de l'image</x-label>
{{--                        <x-input type="text" class="form-control" name="img" required></x-input>--}}
                        <x-input type="text" class="form-control" name="img" placeholder="URL image extérieure au site"
                                 list="imageList" required></x-input>
                        <datalist id="imageList" class="up rounded-md shadow-md">
                            @foreach($directories as $directory)
                                @foreach($images as $image)
                                    @if (str_contains($image['path'], $directory) && $directory == "post-articles")
                                        <option
                                            value="{{$image['path']}}">
                                            {{--{{ ucfirst(str_replace("/storage/assets/","",$image['path']))}}--}}
                                            Nom : {{$image['name']}}
                                        </option>
                                    @endif
                                @endforeach
                            @endforeach
                        </datalist>
                    </div>

                </div>

                <hr class="my-5">

                <p class="validation"><strong>Pour confirmer le nouveau post, cliquez sur "Ajouter".</strong></p>
                <x-button class="ml-3 btn-success" style="color: white">
                    {{ __('Ajouter') }}
                </x-button>


            </form>
        </div>


    </section>

</x-app-layout>
