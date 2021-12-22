<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouveau produit') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('products-manage') }}"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouveau produit</h1>

        <form class="newProduct" method="POST" action="{{ route('added-product') }}">
            @csrf
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales
                </h2>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <x-label for="name" class="form-label">Nom du produit</x-label>
                        <x-input type="text" class="form-control attention" name="name" placeholder="Nom du produit"
                                 required></x-input>
                        <p><i style="color: red"><strong>	&uarr;	&uarr;	&uarr; Attention : le nom du produit défini l'URL d'accès à celui-ci, &uarr;	&uarr;	&uarr; <br>celle-ci est définitive une fois l'enregistrement effectué</strong></i></p>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="brand" class="form-label">Marque</x-label>
                        <x-input type="text" class="form-control" name="brand" placeholder="Marque"
                                 required></x-input>
                    </div>

                    <div class="col-sm-3">
                        <x-label for="src" class="form-label">Choix image principale téléchargée</x-label>
                        <x-input type="text" class="form-control" name="src" placeholder="URL image extérieure au site"
                                 list="imageList" required></x-input>
                        <datalist id="imageList" class="up rounded-md shadow-md">
                            @foreach($directories as $directory)
                                @foreach($images as $image)
                                    @if (str_contains($image['path'], $directory) && $directory == "products")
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

                    {{--                    SYSTEME INPUT CLASSIQUE--}}
                    {{--                    <div class="col-sm-9">--}}
                    {{--                        <x-label for="src" class="form-label">Choix image principale via lien</x-label>--}}
                    {{--                        <x-input type="text" class="form-control" name="src"--}}
                    {{--                                 placeholder="URL image extérieure au site" value=""></x-input>--}}
                    {{--                    </div>--}}

                    <div class="col-sm-9">
                        <x-label for="alt" class="form-label">Description de l'image principale</x-label>
                        <x-input type="text" class="form-control" name="alt"
                                 placeholder="Description de l'image principale" required></x-input>
                    </div>

                    <div class="col-sm-9">
                        <x-label for="description" class="form-label">Description du produit</x-label>
                        <textarea type="textarea" class="form-control" name="description"
                                  placeholder="Description du produit" required
                                  style="height: 350px; max-width: 1300px">
                        </textarea>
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
                                <li><u>Mettre un lien :</u><br> &lt;a href="https://fr.wikipedia.org/"&gt; <a
                                        href="https://fr.wikipedia.org/">Wikipedia</a> &lt;/a&gt;
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>

                <hr class="my-5">

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Données produit complémentaire
                </h2>

                <div class="row g-3">

                    <div class="col-sm-6">
                        <x-label for="price" class="form-label">Tarif en €HT <i
                                style="font-size: xx-small">(Facultatif)</i></x-label>
                        <x-input type="number" step=".01" min="0" class="form-control" name="price"
                                 placeholder="Tarif en €HT"></x-input>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="rating" class="form-label">Evaluation client /5 <i style="font-size: xx-small">(Facultatif,
                                valeur de base 2,5 / 5)</i></x-label>
                        <x-input type="number" step=".5" min="0" max="5" value="2.5" class="form-control" name="rating"
                                 placeholder="Note /5"></x-input>
                    </div>

                    <div class="col-sm-12">
                        <x-label for="pdf" class="form-label">Lien vers PDF fornisseur <i style="font-size: xx-small">(Facultatif)</i>
                        </x-label>
                        <x-input type="text" class="form-control" name="pdf" placeholder="http(s)://......"></x-input>
                    </div>

                    <div class="col-sm-12">
                        <x-label for="certification" class="form-label">Certifications / Normes / Agréments <i
                                style="font-size: xx-small">(Facultatif)</i></x-label>
                        <x-input type="text" class="form-control" name="certification"
                                 placeholder="Certification / Normes / Agréments"></x-input>
                    </div>

                    <div class="col-sm-9">
                        <x-label for="detail" class="form-label">Informations complémentaires <i
                                style="font-size: xx-small">(Facultatif)</i></x-label>
                        <textarea type="textarea" class="form-control" name="detail"
                                  placeholder="Informations complémentaires" required
                                  style="height: 350px; max-width: 1300px">
                        </textarea>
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
                                <li><u>Mettre un lien :</u><br> &lt;a href="https://fr.wikipedia.org/"&gt; <a
                                        href="https://fr.wikipedia.org/">Wikipedia</a> &lt;/a&gt;
                                </li>
                            </ul>
                        </div>
                    </div>

{{--                    <div class="col-sm-12">--}}
{{--                        <ul style="text-align: left; font-size: 14px">--}}
{{--                            <li><u>Afficher une image :</u><br>--}}
{{--                                &lt;div class="image"&gt;--}}
{{--                                &lt;img width="500" height="500" src="<i><u><strong>...LIEN DE L'IMAGE...</strong></u></i>"--}}
{{--                                alt="<i><u><strong>...DESCRIPTION DE L'IMAGE...</strong></u></i>" &gt;--}}
{{--                                &lt;/div&gt;--}}
{{--                            </li>--}}
{{--                            <li><u>Afficher une vidéo Youtube :</u><br>--}}
{{--                                <img height="10" src="/assets/other/id-video-youtube.png">--}}
{{--                                &lt;div class="video"&gt;--}}
{{--                                &lt;iframe width="560" height="315" src="https://www.youtube.com/embed/<i><u><strong>...ID DANS LIEN DE LA VIDEO...</strong></u></i>"--}}
{{--                                title="YouTube video player" frameborder="0" allow="accelerometer; autoplay;--}}
{{--                                clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen&gt;&lt;/iframe&gt;--}}
{{--                                &lt;/div&gt;--}}
{{--                            </li>--}}
{{--                        </ul>--}}
{{--                    </div>--}}
                </div>

                <hr class="my-5">

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Images complémentaires pour la fiche produit
                </h2>

                <div class="row g-3">

                    @for($i = 1; $i <= 4; $i++)
                        <div class="col-sm-3">
                            <x-label for="src{{ $i }}" class="form-label">Image n°{{ $i }} téléchargée<i
                                    style="font-size: xx-small">(Facultatif)</i></x-label>
                            <x-input type="text" class="form-control" name="src{{ $i }}" placeholder="URL image extérieure au site"
                                     list="imageList{{ $i }}"></x-input>
                            <datalist id="imageList{{ $i }}" class="up rounded-md shadow-md">
                                @foreach($directories as $directory)
                                    @foreach($images as $image)
                                        @if (str_contains($image['path'], $directory) && $directory == "products")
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

{{--                        <div class="col-sm-9">--}}
{{--                            <x-label for="src{{ $i }}" class="form-label">Image n°{{ $i }} via lien<i--}}
{{--                                    style="font-size: xx-small">(Facultatif)</i></x-label>--}}
{{--                            <x-input type="text" class="form-control" name="src{{ $i }}"--}}
{{--                                     placeholder="Image n° {{ $i }}"></x-input>--}}
{{--                        </div>--}}

                        <div class="col-sm-9">
                            <x-label for="alt{{ $i }}" class="form-label">Description image n°{{ $i }} <i
                                    style="font-size: xx-small">(Facultatif)</i></x-label>
                            <x-input type="text" class="form-control" name="alt{{ $i }}"
                                     placeholder="Description image n° {{ $i }}"></x-input>
                        </div>
                    @endfor

                </div>

                <hr class="my-5">

                <p class="validation"><strong>Pour confirmer la nouvelle product, cliquez sur "Ajouter".</strong></p>
                <x-button class="ml-3 btn-success"  style="color: white">
                    {{ __('Ajouter') }}
                </x-button>
            </div>
        </form>

    </section>

</x-app-layout>
