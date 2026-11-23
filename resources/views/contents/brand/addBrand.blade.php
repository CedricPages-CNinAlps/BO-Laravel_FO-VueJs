<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouveau marque') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
            <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('brands-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvelle marque</h1>

            <form class="newBrand" method="POST" action="{{ route('added-brand') }}">
                @csrf
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Informations générales
                    </h2>
                    <div class="row g-3">
                        <div class="col-sm-10">
                            <x-label for="name" class="form-label">Nom de la marque</x-label>
                            <x-input type="text" class="form-control attention" name="name" placeholder="Nom de la marque"
                                     required></x-input>
                            <p><i style="color: red"><strong> &uarr; &uarr; &uarr; Attention : le nom de la marque défini
                                        l'URL d'accès à celle-ci, &uarr; &uarr; &uarr; <br>elle est définitive une
                                        fois l'enregistrement effectué</strong></i></p>
                        </div>

                        <div class="col-sm-2">
                            <x-label for="priority" class="form-label">Position d'affichage</x-label>
                            <x-input type="text" class="form-control" name="priority" placeholder="Position"
                                     style="text-align:center;"></x-input>
                            <p><i><strong> &uarr; &uarr; &uarr; Pas de position rien écrire ou 1000 &uarr; &uarr; &uarr;</strong></i></p>
                        </div>

                        <div class="col-sm-12">
                            <x-label for="linkshop" class="form-label">Url page produit sur le MO-Shop :</x-label>
                            <x-input type="text" class="form-control" name="linkshop" placeholder="URL MO-Shop" style="text-align:center;"></x-input>
                            <p><i>S'il n'y a pas de produits disponbile sur le MO-Shop, utiliser l'url suivante : <strong><a target="_blank" href="https://preprod-shop.groupe-mo.fr/fr/content/6-marque-sans-produits-disponible">https://preprod-shop.groupe-mo.fr/fr/content/6-marque-sans-produits-disponible</a></strong></i></p>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="src" class="form-label">Choix image principale téléchargée</x-label>
                            <x-input id="imgSelect" type="text" class="form-control" name="src"
                                     placeholder="URL image extérieure au site"
                                     list="imageList"></x-input>
                            <datalist id="imageList" class="up rounded-md shadow-md">
                                @foreach($directories as $directory)
                                    @foreach($images as $image)
                                        @if (str_contains($image['path'], $directory) && $directory == "brands")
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
                            <x-label for="alt" class="form-label">Description de l'image principale</x-label>
                            <x-input type="text" class="form-control" name="alt"
                                     placeholder="Description de l'image principale" required></x-input>
                        </div>
                        <div class="col-sm-12" style="display: flex; justify-content: center">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image chargée</h5>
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
                            <x-label for="description" class="form-label">Présentation de la marque</x-label>
                            <textarea type="textarea" id="editor" class="form-control" name="description"
                                      placeholder="Description de la marque" required
                                      style="height: 350px; max-width: 1300px"
{{--                                  data-id="{{ $brandAdd->id }}"--}}
                                {{--                                  data-type="{{ get_class($brandAdd) }}"--}}
                                {{--                                  data-url="{{ route('attachments.store') }}"--}}
                            >
                        </textarea>
                        </div>
                    </div>

                    <hr class="my-5">

                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Données marque complémentaire
                    </h2>

                    <div class="row g-3">

                        <div class="col-sm-6">
                            <x-label for="category" class="form-label">Catégories, <u style="font-size: small">séparer par des ',' et sans espace</u><i
                                    style="font-size: xx-small"> (Facultatif)</i></x-label>
                            <x-input type="text" class="form-control" name="category"
                                     placeholder="Catégorie"></x-input>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="trade" class="form-label">Métiers, <u style="font-size: small">séparer par des ',' et sans espace</u><i
                                    style="font-size: xx-small"> (Facultatif)</i></x-label>
                            <x-input type="text" class="form-control" name="trade"
                                     placeholder="Métiers"></x-input>
                        </div>

                    </div>

                    <hr class="my-5">

                    <p class="validation"><strong>Pour confirmer la nouvelle marque, cliquez sur "Ajouter".</strong>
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
                       href="{{ route('brands-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>

</x-app-layout>
