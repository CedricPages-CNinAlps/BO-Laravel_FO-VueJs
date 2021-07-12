<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouveau produit') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="/bo-groupe-mo/product/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouveau produit</h1>

        <form class="newProduct" method="POST" action="{{ route('added-product') }}">
            @csrf
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales
                </h2>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <x-label for="name" class="form-label">Nom du produit</x-label>
                        <x-input type="text" class="form-control" name="name" placeholder="Nom du produit" required/>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="brand" class="form-label">Marque</x-label>
                        <x-input type="text" class="form-control" name="brand" placeholder="Marque"
                                 required/>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="src" class="form-label">Lien image principale</x-label>
                        <x-input type="text" class="form-control" name="src" placeholder="Lien image principale" required/>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="alt" class="form-label">Description de l'image principale</x-label>
                        <x-input type="text" class="form-control" name="alt" placeholder="Description de l'image principale" required/>
                    </div>

                    <div class="col-sm-12">
                        <x-label for="description" class="form-label">Description du produit</x-label>
                        <textarea type="textarea" class="form-control" name="description" placeholder="Description du produit" required
                                  style="height: 100px; max-width: 1300px">
                        </textarea>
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
                        <x-label for="price" class="form-label">Tarif en €HT</x-label>
                        <x-input type="number" step=".01" min="0" class="form-control" name="price" placeholder="Tarif en €HT" />
                    </div>

                    <div class="col-sm-6">
                        <x-label for="rating" class="form-label">Evaluation client /5</x-label>
                        <x-input type="number" step=".01" min="0" max="5" value="2.5" class="form-control" name="rating" placeholder="Note /5" />
                    </div>

                    <div class="col-sm-12">
                        <x-label for="pdf" class="form-label">Lien vers PDF fornisseur</x-label>
                        <x-input type="text" class="form-control" name="pdf" placeholder="http(s)://......" />
                    </div>

                    <div class="col-sm-12">
                        <x-label for="certification" class="form-label">Certifications / Normes / Agréments</x-label>
                        <x-input type="text" class="form-control" name="certification" placeholder="Certification / Normes / Agréments" />
                    </div>

                    <div class="col-sm-12">
                        <x-label for="detail" class="form-label">Informations complémentaires</x-label>
                        <textarea type="textarea" class="form-control" name="detail" placeholder="Informations complémentaires" required
                                  style="height: 400px; max-width: 1300px">
                        </textarea>
                    </div>

                </div>

                <hr class="my-5">

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Images complémentaires pour la fiche produit
                </h2>

                <div class="row g-3">

                    @for($i = 1; $i <= 4; $i++)
                        <div class="col-sm-6">
                            <x-label for="src{{ $i }}" class="form-label">Image n°{{ $i }}</x-label>
                            <x-input type="text" class="form-control" name="src{{ $i }}" placeholder="Image n° {{ $i }}" />
                        </div>

                        <div class="col-sm-6">
                            <x-label for="alt{{ $i }}" class="form-label">Description image n°{{ $i }}</x-label>
                            <x-input type="text" class="form-control" name="alt{{ $i }}" placeholder="Description image n° {{ $i }}" />
                        </div>
                    @endfor

                </div>

                <hr class="my-5">

                <p class="validation"><strong>Pour confirmer la nouvelle product, cliquez sur "Ajouter".</strong></p>
                <x-button class="ml-3 btn-success">
                    {{ __('Ajouter') }}
                </x-button>
            </div>
        </form>

    </section>

</x-app-layout>
