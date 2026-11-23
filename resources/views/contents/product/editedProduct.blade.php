<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation de modification de du produit') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <div class="row g-3">
                <div class="col-sm-6">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('products-manage') }}"
                       style="margin-bottom: 40px">Retour à la synthèse</a>
                </div>
                <div class="col-sm-6">
                    <a class="btn comeback btn-success" role="button" type="button"
                       href="/bo-groupe-mo/product/edit/{{$updateProduct['id']}}">Modifier l'édition</a>
                </div>
            </div>

            <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">Produit {{$updateProduct['name']}} mis à
                jour</h1>

            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales
                </h2>
                <div class="row g-3">
                    <div class="col-sm-2">
                        <h3>Position</h3>
                        <p class="up rounded-md shadow-md">
                            @if($updateProduct['priority'] === 1000)
                                Non
                            @else
                                Place <strong>{{$updateProduct['priority']}}</strong>
                            @endif
                        </p>
                    </div>

                    <div class="col-sm-5">
                        <h3>Nom du produit</h3>
                        <p class="up rounded-md shadow-md">{{ $updateProduct['name'] }}</p>
                    </div>

                    <div class="col-sm-5">
                        <h3>Marque</h3>
                        <p class="up rounded-md shadow-md">{{ $updateProduct['brand'] }}</p>
                    </div>

                    <div class="col-sm-6">
                        <h3>Catégories</h3>
                        <p class="up rounded-md shadow-md">{{ $updateProduct['category'] }}</p>
                    </div>

                    <div class="col-sm-6">
                        <h3>Métiers</h3>
                        <p class="up rounded-md shadow-md">{{ $updateProduct['trade'] }}</p>
                    </div>

                    <div class="col-sm-12">
                        <h3>URL de la page produit</h3>
                        <p class="up rounded-md shadow-md">
                            <a href="/nos-produits/{{$updateProduct['urlProduct']}}" target="_blank">/{{$updateProduct['urlProduct']}}</a>
                        </p>
                    </div>

                    <div class="col-sm-12">
                        <h3>Lien image principale</h3>
                        <p class="up rounded-md shadow-md">{{ $updateProduct['src'] }}</p>
                    </div>

                    <div class="col-sm-6">
                        <h3>Description de l'image principale</h3>
                        <p class="up rounded-md shadow-md">{{ $updateProduct['alt'] }}</p>
                    </div>

                    <div class="col-sm-6">
                        <h3>Visuel image principale</h3>
                        <img class="up rounded-md shadow-md" src="{{ $updateProduct['src'] }}">
                    </div>

                    <div class="col-sm-12">
                        <h3>Description du produit</h3>
                        <textarea class="up rounded-md shadow-md" id="preview"
                                  style="height: 300px; max-width: 1300px">{{ $updateProduct['description'] }}</textarea>
                    </div>

                </div>

                <hr class="my-5">

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Données produit complémentaire
                </h2>

                <div class="row g-3">

                    @if($updateProduct['price'] !== null)
                        <div class="col-sm-6">
                            <h3>Tarif en €HT</h3>
                            <p class="up rounded-md shadow-md">{{ $updateProduct['price'] }}</p>
                        </div>
                    @endif

                    @if($updateProduct['rating'] !== null)
                        <div class="col-sm-6">
                            <h3>Evaluation client /5</h3>
                            <p class="up rounded-md shadow-md">{{ $updateProduct['rating'] }} / 5</p>
                        </div>
                    @endif

                    @if($updateProduct['pdf'] !== null)
                        <div class="col-sm-12">
                            <h3>Lien vers PDF fornisseur</h3>
                            <p class="up rounded-md shadow-md">{{ $updateProduct['pdf'] }}</p>
                            <iframe src="{{ $updateProduct['pdf'] }}" width="100%" height="500px"></iframe>
                        </div>
                    @endif

                    @if($updateProduct['certification'] !== null)
                        <div class="col-sm-12">
                            <h3>Certifications / Normes / Agréments</h3>
                            <textarea class="up rounded-md shadow-md" id="preview2"
                                      style="height: 200px; max-width: 1300px">{{ $updateProduct['certification'] }}</textarea>
                        </div>
                    @endif

                    @if($updateProduct['detail'] !== null)
                        <div class="col-sm-12">
                            <h3>Informations complémentaires</h3>
                            <textarea class="up rounded-md shadow-md" id="preview3"
                                      style="height: 300px; max-width: 1300px">{{ $updateProduct['detail'] }}</textarea>
                        </div>
                    @endif
                </div>

                <hr class="my-5">

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Images complémentaires pour la fiche produit
                </h2>
                <div class="row g-3">

                    @for($i = 1; $i <= 4; $i++)
                        @if($updateProduct['src'.$i] !== null)
                            <div class="col-sm-2">
                                <h5>Visuel image n°{{ $i }}</h5>
                                <img class="up rounded-md shadow-md" src="{{ $updateProduct['src'.$i] }}">
                            </div>

                            <div class="col-sm-5">
                                <h3>Lien image n°{{ $i }}</h3>
                                <p class="up rounded-md shadow-md">{{ $updateProduct['src'.$i] }}</p>
                            </div>

                            <div class="col-sm-5">
                                <h3>Description de image n°{{ $i }}</h3>
                                <p class="up rounded-md shadow-md">{{ $updateProduct['alt'.$i] }}</p>
                            </div>
                        @endif
                    @endfor

                </div>

                <hr class="my-5">
                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                    <div class="container text-center">
                        <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong>
                        </p>
                        <form class="delete-product" action="/bo-groupe-mo/product/delete/{{$updateProduct['id']}}"
                              method="post">
                            @method('DELETE')
                            @csrf
                            <x-button class="ml-3 btn btn-danger" type="submit"
                                      style="color: white">{{ __('Supprimer') }}</x-button>
                        </form>
                    </div>
                @endif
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
