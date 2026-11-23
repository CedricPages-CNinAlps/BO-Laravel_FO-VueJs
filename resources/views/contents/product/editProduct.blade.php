<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un produit') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('products-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Produit {{$editProduct['onglet']}}
                édition</h1>

            <form class="manage-activity" action="/bo-groupe-mo/product/update/{{$editProduct['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <div>

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations générales
                    </h2>

                    <div class="row g-3">
                        <div class="col-sm-3">
                            <h5>Position d'affichage</h5>
                            <x-input type="text" class="form-control" name="priority" placeholder="Position"
                                     value="{{$editProduct['priority']}}" style="text-align:center;">
                            </x-input>
                            <p><i><strong> &uarr; &uarr; &uarr; Pas de position rien mettre ou 1000 &uarr; &uarr; &uarr;</strong></i></p>
                        </div>

                        <div class="col-sm-5">
                            <h5>Nom du produit</h5>
                            <x-input type="text" class="form-control attention" name="name" placeholder="Nom du produit"
                                     value="{{$editProduct['name']}}" required></x-input>
                            <p><i style="color: red"><strong> &uarr; &uarr; &uarr; Attention : le nom du produit défini
                                        l'URL d'accès à celui-ci, &uarr; &uarr; &uarr; <br>celle-ci est <u>définitive
                                            lors
                                            de l'ajout et ne peut-être modifié après</u></strong></i></p>
                        </div>

                        <div class="col-sm-4">
                            <h5>Marque</h5>
                            <x-input type="text" class="form-control" name="brand" placeholder="Marque"
                                     value="{{$editProduct['brand']}}" required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Catégories <i style="font-size: xx-small">(Facultatif)</i></h5>
                            <x-input type="text" class="form-control" name="category" placeholder="Categories"
                                     value="{{$editProduct['category']}}"></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Métiers <i style="font-size: xx-small">(Facultatif)</i></h5>
                            <x-input type="text" class="form-control" name="trade" placeholder="Métiers"
                                     value="{{$editProduct['trade']}}"></x-input>
                        </div>

                        <p><i style="color: red"><strong> &uarr; &uarr; &uarr; Attention : écrire les catégories et métiers séparés par des virgules sans espace &uarr; &uarr; &uarr;</strong></i></p>


{{--                        <div class="col-sm-2">--}}
{{--                            <h5>Visuel image principale</h5>--}}
{{--                            <img class="up rounded-md shadow-md" src="{{$editProduct['src']}}" width="100px">--}}
{{--                        </div>--}}

                        <div class="col-sm-6">
                            <h5>Lien image principale</h5>
                            {{--                        <x-input type="text" class="form-control" name="src" placeholder="Lien image principale"--}}
                            {{--                                 value="{{$editProduct['src']}}" required></x-input>--}}
                            <x-input id="imgSelect" type="text" class="form-control" name="src"
                                     placeholder="URL image extérieure au site"
                                     list="imageList" value="{{$editProduct['src']}}"
                                     required>{{$editProduct['src']}}</x-input>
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

                        <div class="col-sm-6">
                            <h5>Description de l'image principale</h5>
                            <x-input type="text" class="form-control" name="alt"
                                     placeholder="Description de l'image principale"
                                     value="{{$editProduct['alt']}}" required></x-input>
                        </div>

                        <div class="col-sm-12" style="display: flex; justify-content: space-evenly">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image principale actuelle</h5>
                                <img src="{{$editProduct['src']}}" style="height: auto; width: 300px !important;">
                                @foreach($images as $image)
                                    @if ($image['path'] === $editProduct['src'])
                                        <p>{{$image['name']}}</p>
                                    @endif
                                @endforeach
                            </div>
                            <div class="vr" style="height: auto !important;"></div>
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image principale changée</h5>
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

                        <div class="col-sm-12">
                            <h5>Description du produit</h5>
                            <textarea type="textarea" class="form-control" name="description" id="editor"
                                      placeholder="Description du produit"
                                      required
                                      {{--                                  data-id="{{ $editProduct->id }}"--}}
                                      {{--                                  data-type="{{ get_class($editProduct) }}"--}}
                                      {{--                                  data-url="{{ route('attachments.store') }}"--}}
                                      style="height: 350px; max-width: 1300px">{{$editProduct['description']}}</textarea>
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
                            <h5>Evaluation client /5 <i style="font-size: xx-small">(Facultatif, valeur de base 2,5 /
                                    5)</i>
                            </h5>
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
                            <textarea type="textarea" id="editor2" class="form-control" name="certification"
                                      placeholder="Certification / Normes / Agréments" style="height: 200px; max-width: 1300px">{{$editProduct['certification']}}</textarea>
{{--                            <x-input type="text" class="form-control" name="certification"--}}
{{--                                     placeholder="Certifications / Normes / Agréments"--}}
{{--                                     value="{{$editProduct['certification']}}"></x-input>--}}
                        </div>

                        <div class="col-sm-12">
                            <h5>Informations complémentaires <i style="font-size: xx-small">(Facultatif)</i></h5>
                            <textarea type="textarea" class="form-control" name="detail" id="editor3"
                                      placeholder="Informations complémentaires"
                                      style="height: 350px; max-width: 1300px">{{$editProduct['detail']}}</textarea>
                        </div>

                    </div>

                    <hr class="my-5">

                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Images complémentaires pour la fiche produit
                    </h2>

                    <div class="row g-3">

                        @for($i = 1; $i <= 4; $i++)
{{--                            <div class="col-sm-2">--}}
{{--                                <h5>Visuel image n°{{ $i }}</h5>--}}
{{--                                <img class="up rounded-md shadow-md" src="{{$editProduct['src'.$i]}}" width="100px">--}}
{{--                            </div>--}}

                            <div class="col-sm-6">
                                <h5>Image n°{{ $i }} <i style="font-size: xx-small">(Facultatif)</i></h5>
                                {{--                            <x-input type="text" class="form-control" name="src{{ $i }}"--}}
                                {{--                                     placeholder="Image n°{{ $i }}"--}}
                                {{--                                     value="{{$editProduct['src'.$i]}}">{{$editProduct['src'.$i]}}</x-input>--}}
                                <x-input id="imgSelect{{ $i }}" type="text" class="form-control" name="src{{ $i }}"
                                         placeholder="URL image extérieure au site"
                                         list="imageList{{ $i }}"
                                         value="{{$editProduct['src'.$i]}}">{{$editProduct['src'.$i]}}</x-input>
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

                            <div class="col-sm-6">
                                <h5>Description image n°{{ $i }} <i style="font-size: xx-small">(Facultatif)</i></h5>
                                <x-input type="text" class="form-control" name="alt{{ $i }}"
                                         placeholder="Description image n°{{ $i }}"
                                         value="{{$editProduct['alt'.$i]}}"></x-input>
                            </div>

                            <div class="col-sm-12" style="display: flex; justify-content: space-evenly">
                                <div style="display: flex;flex-direction: column;align-items: center">
                                    <h5>Image n°{{ $i }} actuelle</h5>
                                    <img src="{{$editProduct['src'.$i]}}" style="height: auto; width: 300px !important;">
                                    @foreach($images as $image)
                                        @if ($image['path'] === $editProduct['src'.$i])
                                            <p>{{$image['name']}}</p>
                                        @endif
                                    @endforeach
                                </div>
                                <div class="vr" style="height: auto !important;"></div>
                                <div style="display: flex;flex-direction: column;align-items: center">
                                    <h5>Image n°{{ $i }} changée</h5>
                                    <img id="imgChoozen{{ $i }}" alt="Choisissez votre nouvelle image" src=""
                                         style="height: auto; width: 300px !important;"/>
                                    <script>
                                        $(document).ready(function () {
                                            $('#imgSelect{{ $i }}').change(function () {
                                                var src = $(this).val();
                                                $('#imgChoozen{{ $i }}').attr('src', src);
                                            });
                                        });
                                    </script>
                                </div>
                            </div>
                        @endfor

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
                    <form class="delete-product" action="/bo-groupe-mo/product/delete/{{$editProduct['id']}}"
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
                       href="{{ route('products-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>
</x-app-layout>
