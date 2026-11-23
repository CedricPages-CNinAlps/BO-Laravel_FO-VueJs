<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'un produit') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
                Nouveau produit : {{ $newProduct['name'] }}
            </h1>

            <div class="row g-3">
                <div class="col-sm-4">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('products-manage') }}"
                       style="margin-bottom: 40px">Retour à la synthèse</a>
                </div>
                <div class="col-sm-4">
                    <a class="btn comeback btn-success" role="button" type="button" style="color: white"
                       href="/bo-groupe-mo/product/edit/{{$newProduct['id']}}">Modifier l'édition</a>
                </div>
                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                    <div class="col-sm-4">
                        <form class="delete-product" action="/bo-groupe-mo/product/delete/{{$newProduct['id']}}"
                              method="post">
                            @method('DELETE')
                            @csrf
                            <x-button class="btn btn-danger" type="submit"
                                      style="color: white">{{ __('Supprimer') }}</x-button>
                        </form>
                    </div>
                @endif
            </div>

            <hr class="my-5">

            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales
                </h2>
                <div class="row g-3">
                    <div class="col-sm-2">
                        <h3>Position</h3>
                        <p class="up rounded-md shadow-md">
                            @if($newProduct['priority'] === 1000)
                                Non
                            @else
                                Place <strong>{{$newProduct['priority']}}</strong>
                            @endif
                        </p>
                    </div>

                    <div class="col-sm-5">
                        <h3>Nom du produit</h3>
                        <p class="up rounded-md shadow-md">{{ $newProduct['name'] }}</p>
                    </div>

                    <div class="col-sm-5">
                        <h3>Marque</h3>
                        <p class="up rounded-md shadow-md">{{ $newProduct['brand'] }}</p>
                    </div>

                    <div class="col-sm-6">
                        <h3>Catégories</h3>
                        <p class="up rounded-md shadow-md">{{ $newProduct['category'] }}</p>
                    </div>

                    <div class="col-sm-6">
                        <h3>Métiers</h3>
                        <p class="up rounded-md shadow-md">{{ $newProduct['trade'] }}</p>
                    </div>

                    <div class="col-sm-12">
                        <h3>URL de la page produit</h3>
                        <p class="up rounded-md shadow-md">
                            <a href="/nos-produits/{{$newProduct['urlProduct']}}"
                               target="_blank">/{{$newProduct['urlProduct']}}</a>
                        </p>
                    </div>

                    <div class="col-sm-12">
                        <h3>Lien image principale</h3>
                        <p class="up rounded-md shadow-md">{{ $newProduct['src'] }}</p>
                    </div>

                    <div class="col-sm-6">
                        <h3>Description de l'image principale</h3>
                        <p class="up rounded-md shadow-md">{{ $newProduct['alt'] }}</p>
                    </div>

                    <div class="col-sm-6">
                        <h3>Visuel image principale</h3>
                        <img class="up rounded-md shadow-md" src="{{ $newProduct['src'] }}">
                    </div>

                    <div class="col-sm-12">
                        <h3>Description du produit</h3>
                        <textarea class="up rounded-md shadow-md" id="preview"
                                  style="height: 300px; max-width: 1300px">{{ $newProduct['description'] }}</textarea>
                    </div>

                </div>

                <hr class="my-5">

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Données produit complémentaire
                </h2>

                <div class="row g-3">

                    @if($newProduct['price'] !== null)

                        <div class="col-sm-6">
                            <h3>Tarif en €HT</h3>
                            <p class="up rounded-md shadow-md">{{ $newProduct['price'] }}</p>
                        </div>
                    @endif

                    @if($newProduct['rating'] !== null)
                        <div class="col-sm-6">
                            <h3>Evaluation client /5</h3>
                            <p class="up rounded-md shadow-md">{{ $newProduct['rating'] }} / 5</p>
                        </div>
                    @endif

                    @if($newProduct['pdf'] !== null)
                        <div class="col-sm-12">
                            <h3>Lien vers PDF fornisseur</h3>
                            <p class="up rounded-md shadow-md">{{ $newProduct['pdf'] }}</p>
                            <iframe src="{{ $newProduct['pdf'] }}" width="100%" height="500px"></iframe>
                        </div>
                    @endif

                    @if($newProduct['certification'] !== null)
                        <div class="col-sm-12">
                            <h3>Certifications / Normes / Agréments</h3>
                            <textarea class="up rounded-md shadow-md" id="preview2"
                                      style="height: 200px; max-width: 1300px">{{ $newProduct['certification'] }}</textarea>
                        </div>
                    @endif

                    @if($newProduct['detail'] !== null)
                        <div class="col-sm-12">
                            <h3>Informations complémentaires</h3>
                            <textarea class="up rounded-md shadow-md" id="preview3"
                                      style="height: 300px; max-width: 1300px">{{ $newProduct['detail'] }}</textarea>
                        </div>
                    @endif
                </div>

                <hr class="my-5">

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Images complémentaires pour la fiche produit
                </h2>
                <div class="row g-3">

                    @for($i = 1; $i <= 4; $i++)
                        @if($newProduct['src'.$i] !== null)
                            <div class="col-sm-2">
                                <h3>Visuel image n°{{ $i }}</h3>
                                <img class="up rounded-md shadow-md" src="{{ $newProduct['src'.$i] }}">
                            </div>

                            <div class="col-sm-5">
                                <h3>Lien image n°{{ $i }}</h3>
                                <p class="up rounded-md shadow-md">{{ $newProduct['src'.$i] }}</p>
                            </div>

                            <div class="col-sm-5">
                                <h3>Description de image n°{{ $i }}</h3>
                                <p class="up rounded-md shadow-md">{{ $newProduct['alt'.$i] }}</p>
                            </div>
                        @endif
                    @endfor

                </div>

                <hr class="my-5">

                <div class="row g-3">
                    <div class="col-sm-6">
                        <a class="comeback btn btn-primary" role="button" type="button"
                           href="{{ route('products-manage') }}"
                           style="margin-bottom: 40px">Retour à la synthèse</a>
                    </div>
                    <div class="col-sm-6">
                        <a class="btn comeback btn-success" role="button" type="button" style="color: white"
                           href="/bo-groupe-mo/product/edit/{{$newProduct['id']}}">Modifier l'édition</a>
                    </div>
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <div class="col-sm-12">
                            <form class="delete-product" action="/bo-groupe-mo/product/delete/{{$newProduct['id']}}"
                                  method="post">
                                @method('DELETE')
                                @csrf
                                <x-button class="btn btn-danger" type="submit"
                                          style="color: white">{{ __('Supprimer') }}</x-button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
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
