<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface de lecture d\'une marque') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        <div class="row g-3">
            <div class="col-sm-12">
                <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('brands-manage') }}"
                   style="margin-bottom: 40px">Retour à la synthèse</a>
            </div>
        </div>

        <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">marque {{$showBrand['name']}} mis à
            jour</h1>

        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Informations générales
            </h2>
            <div class="row g-3">
                <div class="col-sm-3">
                    <h3>Nom du marque</h3>
                    <p class="up rounded-md shadow-md">{{ $showBrand['name'] }}</p>
                </div>

                <div class="col-sm-2">
                    <h3>Position</h3>
                    <p class="up rounded-md shadow-md">
                        @if($showBrand['priority'] === 1000)
                            Non
                        @else
                            <strong>{{$showBrand['priority']}}</strong>
                        @endif</p>
                </div>

                <div class="col-sm-3">
                    <h3>URL de la page marque</h3>
                    <p class="up rounded-md shadow-md"><a href="/nos-marque/{{ $showBrand['urlBrand'] }}" target="_blank">/nos-marque/{{ $showBrand['urlBrand'] }}</a></p>
                </div>

                <div class="col-sm-4">
                    <h3>URL de la page produits sur Démo-Shop</h3>
                    <p class="up rounded-md shadow-md"><a href="{{ $showBrand['linkshop'] }}" target="_blank">{{ $showBrand['linkshop'] }}</a></p>
                </div>

                <div class="col-sm-12">
                    <h3>Lien image principale</h3>
                    <p class="up rounded-md shadow-md">{{ $showBrand['src'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Description de l'image principale</h3>
                    <p class="up rounded-md shadow-md">{{ $showBrand['alt'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Visuel image principale</h3>
                    <img class="up rounded-md shadow-md" src="{{ $showBrand['src'] }}">
                </div>

                <div class="col-sm-12">
                    <h3>Description du marque</h3>
                    <textarea class="up rounded-md shadow-md" id="preview"
                              style="height: 300px; max-width: 1300px">{{ $showBrand['description'] }}</textarea>
                </div>

            </div>

            @if($showBrand['category'] !== null || $showBrand['trade'] !== null)
                <hr class="my-5">

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Données marque complémentaire
                </h2>

                <div class="row g-3">
                    @if($showBrand['category'] !== null)
                        <div class="col-sm-6">
                            <h3>Catégorie</h3>
                            <p class="up rounded-md shadow-md">{{ $showBrand['category'] }}</p>
                        </div>
                    @endif

                    @if($showBrand['trade'] !== null)
                        <div class="col-sm-6">
                            <h3>Métiers</h3>
                            <p class="up rounded-md shadow-md">{{ $showBrand['trade'] }} / 5</p>
                        </div>
                    @endif
                </div>
            @endif

            <hr class="my-5">

            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('brands-manage') }}"
                       style="margin-bottom: 40px">Retour à la synthèse</a>
                </div>
            </div>

        </div>

    </section>

</x-app-layout>
