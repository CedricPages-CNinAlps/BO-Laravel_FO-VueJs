<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un produit') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/product/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Produit {{$editProduct['onglet']}} édition</h1>

        <form class="manage-activity" action="/bo-groupe-mo/product/update/{{$editProduct['id']}}" method="post">
            {{ method_field('PUT') }}
            @csrf

            <div>

                <h2 class="font-semibold text-l text-gray-800 leading-tight">
                    Informations générales
                </h2>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <h5>Nom du produit</h5>
                        <x-input type="text" class="form-control" name="name" placeholder="Nom du produit"
                                 value="{{$editProduct['name']}}" required></x-input>
                    </div>

                    <div class="col-sm-6">
                        <h5>Marque</h5>
                        <x-input type="text" class="form-control" name="brand" placeholder="Marque"
                                 value="{{$editProduct['brand']}}" required></x-input>
                    </div>

                    <div class="col-sm-2">
                        <h5>Visuel image principale</h5>
                        <img class="up rounded-md shadow-md" src="{{$editProduct['src']}}" width="100px">
                    </div>

                    <div class="col-sm-5">
                        <h5>Lien image principale</h5>
                        <x-input type="text" class="form-control" name="src" placeholder="Lien image principale"
                                 value="{{$editProduct['src']}}" required></x-input>
                    </div>

                    <div class="col-sm-5">
                        <h5>Description de l'image principale</h5>
                        <x-input type="text" class="form-control" name="alt"
                                 placeholder="Description de l'image principale"
                                 value="{{$editProduct['alt']}}" required></x-input>
                    </div>

                    <div class="col-sm-12">
                        <h5>Description du produit</h5>
                        <textarea type="textarea" class="form-control" name="description"
                                  placeholder="Description du produit"
                                  required
                                  style="height: 100px; max-width: 1300px">{{$editProduct['description']}}</textarea>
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
                        <h5>Tarif en €HT</h5>
                        <x-input type="number" step=".01" min="0" class="form-control" name="price"
                                 placeholder="Tarif en €HT"
                                 value="{{$editProduct['price']}}"></x-input>
                    </div>

                    <div class="col-sm-6">
                        <h5>Evaluation client /5</h5>
                        <x-input type="number" step=".01" min="0" max="5" class="form-control" name="rating"
                                 placeholder=" /5"
                                 value="{{$editProduct['rating']}}"></x-input>
                    </div>


                    <div class="col-sm-12">
                        <h5>Lien vers PDF fornisseur</h5>
                        <x-input type="text" class="form-control" name="pdf" placeholder="http(s)://......"
                                 value="{{$editProduct['pdf']}}"></x-input>
                    </div>

                    <div class="col-sm-12">
                        <h5>Certifications / Normes / Agréments</h5>
                        <x-input type="text" class="form-control" name="certification"
                                 placeholder="Certifications / Normes / Agréments"
                                 value="{{$editProduct['certification']}}"></x-input>
                    </div>

                    <div class="col-sm-12">
                        <h5>Informations complémentaires</h5>
                        <textarea type="textarea" class="form-control" name="detail"
                                  placeholder="Informations complémentaires"
                                  style="height: 400px; max-width: 1300px">{{$editProduct['detail']}}</textarea>
                    </div>

                </div>

                <hr class="my-5">

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Images complémentaires pour la fiche produit
                </h2>

                <div class="row g-3">

                    @for($i = 1; $i <= 4; $i++)
                        <div class="col-sm-2">
                            <h5>Visuel image n°{{ $i }}</h5>
                            <img class="up rounded-md shadow-md" src="{{$editProduct['src'.$i]}}" width="100px">
                        </div>

                        <div class="col-sm-5">
                            <h5>Image n°{{ $i }}</h5>
                            <x-input type="text" class="form-control" name="src{{ $i }}"
                                     placeholder="Image n°{{ $i }}"
                                     value="{{$editProduct['src'.$i]}}"></x-input>
                        </div>

                        <div class="col-sm-5">
                            <h5>Description image n°{{ $i }}</h5>
                            <x-input type="text" class="form-control" name="alt{{ $i }}"
                                     placeholder="Description image n°{{ $i }}"
                                     value="{{$editProduct['alt'.$i]}}"></x-input>
                        </div>

                    @endfor

                </div>

                <hr class="my-5">

                <p class="validation"><strong>Après tous changements</strong> dans les champs d'informations,<strong>cliquez
                        sur
                        "Mettre à jour"</strong>.</p>
                <x-button class="ml-3 btn-success">
                    {{ __('Mettre à jour') }}
                </x-button>
            </div>
        </form>
        <div class="container text-center">
            <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
            <form class="delete-product" action="/bo-groupe-mo/product/delete/{{$editProduct['id']}}"
                  method="post">
                @method('DELETE')
                @csrf
                <x-button class="ml-3 btn btn-danger" type="submit">{{ __('Supprimer') }}</x-button>
            </form>
        </div>
    </section>
</x-app-layout>
