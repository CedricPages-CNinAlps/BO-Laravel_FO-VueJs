<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'une marque') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('brands-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Marque {{$editBrand['name']}}
                édition</h1>

            <form class="manage-activity" action="/bo-groupe-mo/brand/update/{{$editBrand['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <div>

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations générales
                    </h2>

                    <div class="row g-3">
                        <div class="col-sm-10">
                            <h5>Nom du marque</h5>
                            <x-input type="text" class="form-control attention" name="name" placeholder="Nom du marque"
                                     value="{{$editBrand['name']}}" required></x-input>
                            <p><i style="color: red"><strong> &uarr; &uarr; &uarr; Attention : le nom du marque a défini
                                        l'URL d'accès à celle-ci, &uarr; &uarr; &uarr; <br>lors de l'enregistrement
                                        celle-ci est <u>définitive
                                            lors de l'ajout et ne peut-être modifié après.</u></strong></i></p>
                        </div>

                        <div class="col-sm-2">
                            <h5>Position d'affichage</h5>
                            <x-input type="text" class="form-control" name="priority" placeholder="Position"
                                     value="{{$editBrand['priority']}}" style="text-align:center;"></x-input>
                            <p><i><strong> &uarr; &uarr; &uarr; Pas de position rien mettre ou 1000 &uarr; &uarr; &uarr;</strong></i></p>
                        </div>

                        <div class="col-sm-12">
                            <h5>Url page produit sur le MO-Shop :</h5>
                            <x-input type="text" class="form-control" name="linkshop" placeholder="URL MO-Shop"
                                     value="{{$editBrand['linkshop']}}" style="text-align:center;"></x-input>
                            <p><i>S'il n'y a pas de produits disponbile sur le MO-Shop, utiliser l'url suivante : <strong><a target="_blank" href="https://preprod-shop.groupe-mo.fr/fr/content/6-marque-sans-produits-disponible">https://preprod-shop.groupe-mo.fr/fr/content/6-marque-sans-produits-disponible</a></strong></i></p>
                        </div>

{{--                        <div class="col-sm-2">--}}
{{--                            <h5>Visuel image principale</h5>--}}
{{--                            <img class="up rounded-md shadow-md" src="{{$editBrand['src']}}" width="100px">--}}
{{--                        </div>--}}

                        <div class="col-sm-6">
                            <h5>Lien image principale</h5>
                            <x-input id="imgSelect" type="text" class="form-control" name="src"
                                     placeholder="URL image extérieure au site"
                                     list="imageList" value="{{$editBrand['src']}}">{{$editBrand['src']}}</x-input>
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
                            <h5>Description de l'image principale</h5>
                            <x-input type="text" class="form-control" name="alt"
                                     placeholder="Description de l'image principale"
                                     value="{{$editBrand['alt']}}" required></x-input>
                        </div>

                        <div class="col-sm-12" style="display: flex; justify-content: space-evenly">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image actuelle</h5>
                                <img src="{{$editBrand['src']}}" style="height: auto; width: 300px !important;">
                                @foreach($images as $image)
                                    @if ($image['path'] === $editBrand['src'])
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

                        <div class="col-sm-12">
                            <h5>Description du marque</h5>
                            <textarea type="textarea" class="form-control" name="description" id="editor"
                                      placeholder="Description du marque"
                                      required
                                      {{--                                      data-id="{{ $editBrand->id }}"--}}
                                      {{--                                      data-type="{{ get_class($editBrand) }}"--}}
                                      {{--                                      data-url="{{ route('attachments.store') }}"--}}
                                      style="height: 350px; max-width: 1300px">{{$editBrand['description']}}</textarea>
                        </div>

                    </div>

                    <hr class="my-5">

                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Données marque complémentaire
                    </h2>

                    <div class="row g-3">

                        <div class="col-sm-6">
                            <h5>Catégories, <u style="font-size: small">séparer par des ',' et sans espace</u><i
                                    style="font-size: xx-small"> (Facultatif)</i></h5>
                            <x-input type="test" class="form-control" name="category"
                                     placeholder="Catégorie"
                                     value="{{$editBrand['category']}}"></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Mériers, <u style="font-size: small">séparer par des ',' et sans espace</u><i
                                    style="font-size: xx-small"> (Facultatif)</i>
                            </h5>
                            <x-input type="text" class="form-control" name="trade"
                                     placeholder="Mériers"
                                     value="{{$editBrand['trade']}}"></x-input>
                        </div>

                        <hr class="my-5">

                        <div class="container text-center">
                            <p class="validation"><strong>Après tous changements</strong> dans les champs
                                d'informations,<strong>cliquez
                                    sur
                                    "Mettre à jour"</strong>.</p>
                            <x-button class="ml-3 btn-success" style="color: white">
                                {{ __('Mettre à jour') }}
                            </x-button>
                        </div>
                    </div>
                </div>
            </form>
            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                <div class="container text-center">
                    <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                    <form class="delete-brand" action="/bo-groupe-mo/brand/delete/{{$editBrand['id']}}"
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
                       href="{{ route('brands-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>
</x-app-layout>
