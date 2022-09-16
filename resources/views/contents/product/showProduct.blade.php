<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface de lecture d\'un produit') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        <div class="row g-3">
            <div class="col-sm-12">
                <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('products-manage') }}"
                   style="margin-bottom: 40px">Retour à la synthèse</a>
            </div>
        </div>

        <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">Produit {{$showProduct['name']}} mis à
            jour</h1>

        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Informations générales
            </h2>
            <div class="row g-3">
                <div class="col-sm-2">
                    <h3>Position</h3>
                    <p class="up rounded-md shadow-md">
                        @if($showProduct['priority'] === 1000)
                            Non
                        @else
                            Place <strong>{{$showProduct['priority']}}</strong>
                        @endif</p>
                </div>

                <div class="col-sm-5">
                    <h3>Nom du produit</h3>
                    <p class="up rounded-md shadow-md">{{ $showProduct['name'] }}</p>
                </div>

                <div class="col-sm-5">
                    <h3>Marque</h3>
                    <p class="up rounded-md shadow-md">{{ $showProduct['brand'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Catégories</h3>
                    <p class="up rounded-md shadow-md">{{ $showProduct['category'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Métiers</h3>
                    <p class="up rounded-md shadow-md">{{ $showProduct['trade'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>URL de la page produit</h3>
                    <p class="up rounded-md shadow-md">
                        <a href="/nos-produits/{{$showProduct['urlProduct']}}" target="_blank">/{{$showProduct['urlProduct']}}</a></p>
                </div>

                <div class="col-sm-12">
                    <h3>Lien image principale</h3>
                    <p class="up rounded-md shadow-md">{{ $showProduct['src'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Description de l'image principale</h3>
                    <p class="up rounded-md shadow-md">{{ $showProduct['alt'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Visuel image principale</h3>
                    <img class="up rounded-md shadow-md" src="{{ $showProduct['src'] }}">
                </div>

                <div class="col-sm-12">
                    <h3>Description du produit</h3>
                    <textarea class="up rounded-md shadow-md" id="preview"
                              style="height: 300px; max-width: 1300px">{{ $showProduct['description'] }}</textarea>
                </div>

            </div>

            <hr class="my-5">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Données produit complémentaire
            </h2>

            <div class="row g-3">

                @if($showProduct['price'] !== null)
                    <div class="col-sm-6">
                        <h3>Tarif en €HT</h3>
                        <p class="up rounded-md shadow-md">{{ $showProduct['price'] }}</p>
                    </div>
                @endif

                @if($showProduct['rating'] !== null)
                    <div class="col-sm-6">
                        <h3>Evaluation client /5</h3>
                        <p class="up rounded-md shadow-md">{{ $showProduct['rating'] }} / 5</p>
                    </div>
                @endif

                @if($showProduct['pdf'] !== null)
                    <div class="col-sm-12">
                        <h3>Lien vers PDF fornisseur</h3>
                        <p class="up rounded-md shadow-md">{{ $showProduct['pdf'] }}</p>
                        <iframe src="{{ $showProduct['pdf'] }}" width="100%" height="500px"></iframe>
                    </div>
                @endif

                @if($showProduct['certification'] !== null)
                    <div class="col-sm-12">
                        <h3>Certifications / Normes / Agréments</h3>
                        <textarea class="up rounded-md shadow-md" id="preview2"
                                  style="height: 200px; max-width: 1300px">{{ $showProduct['certification'] }}</textarea>
                    </div>
                @endif

                @if($showProduct['detail'] !== null)
                    <div class="col-sm-12">
                        <h3>Informations complémentaires</h3>
                        <textarea class="up rounded-md shadow-md" id="preview3"
                                  style="height: 300px; max-width: 1300px">{{ $showProduct['detail'] }}</textarea>
                    </div>
                @endif

            </div>

            <hr class="my-5">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Images complémentaires pour la fiche produit
            </h2>
            <div class="row g-3">

                @for($i = 1; $i <= 4; $i++)
                    @if($showProduct['src'.$i] !== null)
                        <div class="col-sm-2">
                            <h5>Visuel image n°{{ $i }}</h5>
                            <img class="up rounded-md shadow-md" src="{{ $showProduct['src'.$i] }}">
                        </div>

                        <div class="col-sm-5">
                            <h3>Lien image n°{{ $i }}</h3>
                            <p class="up rounded-md shadow-md">{{ $showProduct['src'.$i] }}</p>
                        </div>

                        <div class="col-sm-5">
                            <h3>Description de image n°{{ $i }}</h3>
                            <p class="up rounded-md shadow-md">{{ $showProduct['alt'.$i] }}</p>
                        </div>
                    @endif
                @endfor

            </div>

            <hr class="my-5">

            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('products-manage') }}"
                       style="margin-bottom: 40px">Retour à la synthèse</a>
                </div>
            </div>

        </div>

    </section>

</x-app-layout>
