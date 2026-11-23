<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouveau produit') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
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
                        <div class="col-sm-2">
                            <x-label for="priority" class="form-label">Position d'affichage</x-label>
                            <x-input type="text" class="form-control" name="priority" placeholder="Position" style="text-align:center;"></x-input>
                            <p><i><strong> &uarr; &uarr; &uarr; Pas de position rien mettre ou 1000 &uarr; &uarr; &uarr;</strong></i></p>
                        </div>

                        <div class="col-sm-5">
                            <x-label for="name" class="form-label">Nom du produit</x-label>
                            <x-input type="text" class="form-control attention" name="name" placeholder="Nom du produit"
                                     required></x-input>
                            <p><i style="color: red"><strong> &uarr; &uarr; &uarr; Attention : le nom du produit défini
                                        l'URL d'accès à celui-ci, &uarr; &uarr; &uarr; <br>celle-ci est définitive une
                                        fois l'enregistrement effectué</strong></i></p>
                        </div>

                        <div class="col-sm-5">
                            <x-label for="brand" class="form-label">Marque</x-label>
                            <x-input type="text" class="form-control" name="brand" placeholder="Marque"
                                     required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="category" class="form-label">Catégories <i style="font-size: xx-small">(Facultatif)</i></x-label>
                            <x-input type="text" class="form-control" name="category" placeholder="Categories"></x-input>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="trade" class="form-label">Métiers <i style="font-size: xx-small">(Facultatif)</i></x-label>
                            <x-input type="text" class="form-control" name="trade" placeholder="Métiers"></x-input>
                        </div>

                        <p><i style="color: red"><strong> &uarr; &uarr; &uarr; Attention : écrire les catégories et métiers séparés par des virgules sans espace &uarr; &uarr; &uarr;</strong></i></p>

                        <div class="col-sm-3">
                            <x-label for="src" class="form-label">Choix image principale téléchargée</x-label>
                            <x-input id="imgSelectPrincipal" type="text" class="form-control" name="src"
                                     placeholder="URL image extérieure au site"
                                     list="imageList" required></x-input>
                            <datalist id="imageList" class="up rounded-md shadow-md">
                                @foreach($directories as $directory)
                                    @foreach($images as $image)
                                        @if (str_contains($image['path'], $directory) && $directory == "products")
                                            <option
                                                value="{{$image['path']}}">
                                                Nom : {{$image['name']}}
                                            </option>
                                        @endif
                                    @endforeach
                                @endforeach
                            </datalist>
                        </div>

                        <div class="col-sm-9">
                            <x-label for="alt" class="form-label">Description de l'image principale</x-label>
                            <x-input type="text" class="form-control" name="alt"
                                     placeholder="Description de l'image principale" required></x-input>
                        </div>
                        <div class="col-sm-12" style="display: flex; justify-content: center">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image principale chargée</h5>
                                <img id="imgChoozenPrincipal" alt="Choisissez votre nouvelle image" src=""
                                     style="height: auto; width: 300px !important;"/>
                                <script>
                                    $(document).ready(function () {
                                        $("#imgSelectPrincipal").change(function () {
                                            var src = $(this).val();
                                            $('#imgChoozenPrincipal').attr('src', src);
                                        });
                                    });
                                </script>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <x-label for="description" class="form-label">Description du produit</x-label>
                            <textarea type="textarea" id="editor" class="form-control" name="description"
                                      placeholder="Description du produit" required
                                      {{--                                      data-id="{{ $productAdd->id }}"--}}
                                      {{--                                      data-type="{{ get_class($productAdd) }}"--}}
                                      {{--                                      data-url="{{ route('attachments.store') }}"--}}
                                      style="height: 350px; max-width: 1300px">
                        </textarea>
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
                            <x-label for="rating" class="form-label">Evaluation client /5 <i
                                    style="font-size: xx-small">(Facultatif,
                                    valeur de base 2,5 / 5)</i></x-label>
                            <x-input type="number" step=".5" min="0" max="5" value="2.5" class="form-control"
                                     name="rating"
                                     placeholder="Note /5"></x-input>
                        </div>

                        <div class="col-sm-12">
                            <x-label for="pdf" class="form-label">Lien vers PDF fornisseur <i
                                    style="font-size: xx-small">(Facultatif)</i>
                            </x-label>
                            <x-input type="text" class="form-control" name="pdf"
                                     placeholder="http(s)://......"></x-input>
                        </div>

                        <div class="col-sm-12">
                            <x-label for="certification" class="form-label">Certifications / Normes / Agréments <i
                                    style="font-size: xx-small">(Facultatif)</i></x-label>
                            <textarea type="textarea" id="editor2" class="form-control" name="certification"
                                     placeholder="Certification / Normes / Agréments" style="height: 200px; max-width: 1300px"></textarea>
                        </div>

                        <div class="col-sm-12">
                            <x-label for="detail" class="form-label">Informations complémentaires <i
                                    style="font-size: xx-small">(Facultatif)</i></x-label>
                            <textarea type="textarea" id="editor3" class="form-control" name="detail"
                                      placeholder="Informations complémentaires" required
                                      style="height: 350px; max-width: 1300px">
                        </textarea>
                        </div>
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
                                <x-input id="imgSelect{{$i}}" type="text" class="form-control" name="src{{ $i }}"
                                         placeholder="URL image extérieure au site"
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

                            <div class="col-sm-9">
                                <x-label for="alt{{ $i }}" class="form-label">Description image n°{{ $i }} <i
                                        style="font-size: xx-small">(Facultatif)</i></x-label>
                                <x-input type="text" class="form-control" name="alt{{ $i }}"
                                         placeholder="Description image n° {{ $i }}"></x-input>
                            </div>
                                                    <div class="col-sm-12" style="display: flex; justify-content: center">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image {{$i}} chargée</h5>
                                <img id="imgChoozen{{$i}}" alt="Choisissez votre nouvelle image" src=""
                                     style="height: auto; width: 300px !important;"/>
                                <script>
                                    $(document).ready(function () {
                                        $("#imgSelect{{$i}}").change(function () {
                                            var src = $(this).val();
                                            $('#imgChoozen{{$i}}').attr('src', src);
                                        });
                                    });
                                </script>
                            </div>
                        </div>
                        @endfor

                    </div>

                    <hr class="my-5">

                    <p class="validation"><strong>Pour confirmer la nouvelle product, cliquez sur "Ajouter".</strong>
                    </p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Ajouter') }}
                    </x-button>
                </div>
            </form>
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
