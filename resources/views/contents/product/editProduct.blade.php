<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un produit') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/product/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Produit {{$editProduct['onglet']}} édition</h1>

        <form class="manage-activity" action="/bo-groupe-mo/product/update/{{$editProduct['id']}}" method="post">
            {{ method_field('PUT') }}
            @csrf

            <div>

                <h2 class="font-semibold text-l text-gray-800 leading-tight">
                    Informations générales
                </h2>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <h5>Nom du produit</h5>
                        <x-input type="text" class="form-control attention" name="name" placeholder="Nom du produit"
                                 value="{{$editProduct['name']}}" required></x-input>
                        <p><i style="color: red"><strong>	&uarr;	&uarr;	&uarr; Attention : le nom du produit défini l'URL d'accès à celui-ci, &uarr;	&uarr;	&uarr; <br>celle-ci est <u>définitive lors de l'ajout et ne peut-être modifié après</u></strong></i></p>
                    </div>

                    <div class="col-sm-6">
                        <h5>Marque</h5>
                        <x-input type="text" class="form-control" name="brand" placeholder="Marque"
                                 value="{{$editProduct['brand']}}" required></x-input>
                    </div>

                    <div class="col-sm-2">
                        <h5>Visuel image principale</h5>
                        <img class="up rounded-md shadow-md" src="{{$editProduct['src']}}" width="100px">
                    </div>

                    <div class="col-sm-5">
                        <h5>Lien image principale</h5>
{{--                        <x-input type="text" class="form-control" name="src" placeholder="Lien image principale"--}}
{{--                                 value="{{$editProduct['src']}}" required></x-input>--}}
                        <x-input type="text" class="form-control" name="src" placeholder="URL image extérieure au site"
                                 list="imageList" value="{{$editProduct['src']}}" required>{{$editProduct['src']}}</x-input>
                        <datalist id="imageList" class="up rounded-md shadow-md">
                            @foreach($directories as $directory)
                                @foreach($images as $image)
                                    @if (str_contains($image['path'], $directory) && $directory == "products")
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

                    <div class="col-sm-5">
                        <h5>Description de l'image principale</h5>
                        <x-input type="text" class="form-control" name="alt"
                                 placeholder="Description de l'image principale"
                                 value="{{$editProduct['alt']}}" required></x-input>
                    </div>

                    <div class="col-sm-9">
                        <h5>Description du produit</h5>
                        <textarea type="textarea" class="form-control" name="description"
                                  placeholder="Description du produit"
                                  required
                                  style="height: 350px; max-width: 1300px">{{$editProduct['description']}}</textarea>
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
                    Données produit complémentaire
                </h2>

                <div class="row g-3">

                    <div class="col-sm-6">
                        <h5>Tarif en €HT <i style="font-size: xx-small">(Facultatif)</i></h5>
                        <x-input type="number" step=".01" min="0" class="form-control" name="price"
                                 placeholder="Tarif en €HT"
                                 value="{{$editProduct['price']}}"></x-input>
                    </div>

                    <div class="col-sm-6">
                        <h5>Evaluation client /5 <i style="font-size: xx-small">(Facultatif, valeur de base 2,5 / 5)</i></h5>
                        <x-input type="number" step=".5" min="0" max="5" class="form-control" name="rating"
                                 placeholder=" /5"
                                 value="{{$editProduct['rating']}}"></x-input>
                    </div>


                    <div class="col-sm-12">
                        <h5>Lien vers PDF fornisseur <i style="font-size: xx-small">(Facultatif)</i></h5>
                        <x-input type="text" class="form-control" name="pdf" placeholder="http(s)://......"
                                 value="{{$editProduct['pdf']}}"></x-input>
                    </div>

                    <div class="col-sm-12">
                        <h5>Certifications / Normes / Agréments <i style="font-size: xx-small">(Facultatif)</i></h5>
                        <x-input type="text" class="form-control" name="certification"
                                 placeholder="Certifications / Normes / Agréments"
                                 value="{{$editProduct['certification']}}"></x-input>
                    </div>

                    <div class="col-sm-9">
                        <h5>Informations complémentaires <i style="font-size: xx-small">(Facultatif)</i></h5>
                        <textarea type="textarea" class="form-control" name="detail"
                                  placeholder="Informations complémentaires"
                                  style="height: 350px; max-width: 1300px">{{$editProduct['detail']}}</textarea>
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
                        <div class="col-sm-2">
                            <h5>Visuel image n°{{ $i }}</h5>
                            <img class="up rounded-md shadow-md" src="{{$editProduct['src'.$i]}}" width="100px">
                        </div>

                        <div class="col-sm-5">
                            <h5>Image n°{{ $i }} <i style="font-size: xx-small">(Facultatif)</i></h5>
{{--                            <x-input type="text" class="form-control" name="src{{ $i }}"--}}
{{--                                     placeholder="Image n°{{ $i }}"--}}
{{--                                     value="{{$editProduct['src'.$i]}}">{{$editProduct['src'.$i]}}</x-input>--}}
                            <x-input type="text" class="form-control" name="src{{ $i }}" placeholder="URL image extérieure au site"
                                     list="imageList{{ $i }}" value="{{$editProduct['src'.$i]}}">{{$editProduct['src'.$i]}}</x-input>
                            <datalist id="imageList{{ $i }}" class="up rounded-md shadow-md">
                                    @foreach($directories as $directory)
                                        @foreach($images as $image)
                                            @if (str_contains($image['path'], $directory) && $directory == "products")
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

                        <div class="col-sm-12">
                            <h5>Description image n°{{ $i }} <i style="font-size: xx-small">(Facultatif)</i></h5>
                            <x-input type="text" class="form-control" name="alt{{ $i }}"
                                     placeholder="Description image n°{{ $i }}"
                                     value="{{$editProduct['alt'.$i]}}"></x-input>
                        </div>
                    @endfor

                </div>

                <hr class="my-5">

                <p class="validation"><strong>Après tous changements</strong> dans les champs d'informations,<strong>cliquez
                        sur
                        "Mettre à jour"</strong>.</p>
                <x-button class="ml-3 btn-success">
                    {{ __('Mettre à jour') }}
                </x-button>
            </div>
        </form>
        <div class="container text-center">
            <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
            <form class="delete-product" action="/bo-groupe-mo/product/delete/{{$editProduct['id']}}"
                  method="post">
                @method('DELETE')
                @csrf
                <x-button class="ml-3 btn btn-danger" type="submit">{{ __('Supprimer') }}</x-button>
            </form>
        </div>
    </section>
</x-app-layout>
