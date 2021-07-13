<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'un produit') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
            Nouveau produit : {{ $newProduct['name'] }}
        </h1>

        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Informations générales
            </h2>
            <div class="row g-3">
                <div class="col-sm-6">
                    <h3>Nom du produit</h3>
                    <p  class="up rounded-md shadow-md">{{ $newProduct['name'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Marque</h3>
                    <p  class="up rounded-md shadow-md">{{ $newProduct['brand'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>URL de la page produit</h3>
                    <p  class="up rounded-md shadow-md">/catalogue-produit/{{ $newProduct['urlProduct'] }}</p>
                </div>

                <div class="col-sm-2">
                    <h3>Visuel image principale</h3>
                    <img class="up rounded-md shadow-md" src="{{ $newProduct['src'] }}">
                </div>

                <div class="col-sm-5">
                    <h3>Lien image principale</h3>
                    <p  class="up rounded-md shadow-md">{{ $newProduct['src'] }}</p>
                </div>

                <div class="col-sm-5">
                    <h3>Description de l'image principale</h3>
                    <p  class="up rounded-md shadow-md">{{ $newProduct['alt'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>Visuel image principale</h3>
                    <img class="up rounded-md shadow-md" src="{{ $newProduct['src'] }}">
                </div>

                <div class="col-sm-12">
                    <h3>Description du produit</h3>
                    <p  class="up rounded-md shadow-md">{{ $newProduct['description'] }}</p>
                </div>

            </div>

            <hr class="my-5">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Données facultative du produit
            </h2>

            <hr class="my-5">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Informations divers
            </h2>

            <div class="row g-3">

                <div class="col-sm-6">
                    <h3>Tarif en €HT</h3>
                    <p  class="up rounded-md shadow-md">{{ $newProduct['price'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Evaluation client /5</h3>
                    <p  class="up rounded-md shadow-md">{{ $newProduct['rating'] }} / 5</p>
                </div>

                <div class="col-sm-12">
                    <h3>Lien vers PDF fornisseur</h3>
                    <p  class="up rounded-md shadow-md">{{ $newProduct['pdf'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>Certifications / Normes / Agréments</h3>
                    <p  class="up rounded-md shadow-md">{{ $newProduct['certification'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>Informations complémentaires</h3>
                    <p  class="up rounded-md shadow-md">{{ $newProduct['detail'] }}</p>
                </div>

            </div>

            <hr class="my-5">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Images complémentaires pour la fiche produit
            </h2>
            <div class="row g-3">

                @for($i = 1; $i <= 4; $i++)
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
                @endfor

            </div>

            <hr class="my-5">

            <section class="container text-center">
                <a class="comeback btn btn-primary" role="button" type="button"
                   href="/bo-groupe-mo/product/manage" style="margin-bottom: 40px"> Retour à la synthèse</a>
            </section>

        </div>

    </section>

</x-app-layout>
