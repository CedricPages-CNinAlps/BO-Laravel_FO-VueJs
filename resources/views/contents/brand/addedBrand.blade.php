<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'une marque') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
                Nouvelle marque : {{ $newBrand['name'] }}
            </h1>

            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales
                </h2>
                <div class="row g-3">
                    <div class="col-sm-3">
                        <h3>Nom du marque</h3>
                        <p class="up rounded-md shadow-md">{{ $newBrand['name'] }}</p>
                    </div>

                    <div class="col-sm-2">
                        <h3>Position</h3>
                        <p class="up rounded-md shadow-md">
                            @if($newBrand['priority'] === 1000)
                                Non
                            @else
                                <strong>{{$newBrand['priority']}}</strong>
                            @endif
                        </p>
                    </div>

                    <div class="col-sm-3">
                        <h3>URL de la page marque</h3>
                        <p class="up rounded-md shadow-md"><a href="/nos-marques/{{ $newBrand['urlBrand'] }}" target="_blank">/nos-marques/{{ $newBrand['urlBrand'] }}</a></p>
                    </div>

                    <div class="col-sm-4">
                        <h3>URL de la page produits sur MO-Shop</h3>
                        <p class="up rounded-md shadow-md"><a href="{{ $newBrand['linkshop'] }}" target="_blank">{{ $newBrand['linkshop'] }}</a></p>
                    </div>

                    <div class="col-sm-12">
                        <h3>Description de l'image principale</h3>
                        <p class="up rounded-md shadow-md">{{ $newBrand['alt'] }}</p>
                    </div>

                    <div class="col-sm-6">
                        <h3>Lien image principale</h3>
                        <p class="up rounded-md shadow-md">{{ $newBrand['src'] }}</p>
                    </div>

                    <div class="col-sm-6" align="center">
                        <h3>Visuel image principale</h3>
                        <img class="up rounded-md shadow-md" src="{{ $newBrand['src'] }}">
                    </div>

                    <div class="col-sm-12">
                        <h3>Description du marque</h3>
                        <textarea class="up rounded-md shadow-md" id="preview"
                                  style="height: 300px; max-width: 1300px">{{ $newBrand['description'] }}</textarea>
                    </div>

                </div>

                @if($newBrand['category'] !== null || $newBrand['trade'] !== null)

                    <hr class="my-5">

                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Données marque complémentaire
                    </h2>

                    <div class="row g-3">

                        @if($newBrand['category'] !== null)

                            <div class="col-sm-6">
                                <h3>Catégorie</h3>
                                <p class="up rounded-md shadow-md">{{ $newBrand['category'] }}</p>
                            </div>
                        @endif

                        @if($newBrand['trade'] !== null)
                            <div class="col-sm-6">
                                <h3>Métiers</h3>
                                <p class="up rounded-md shadow-md">{{ $newBrand['trade'] }} / 5</p>
                            </div>
                        @endif

                    </div>

                @endif

                <hr class="my-5">

                <div class="row g-3">
                    <div class="col-sm-6">
                        <a class="comeback btn btn-primary" role="button" type="button"
                           href="{{ route('brands-manage') }}"
                           style="margin-bottom: 40px">Retour à la synthèse</a>
                    </div>
                    <div class="col-sm-6">
                        <a class="btn comeback btn-success" role="button" type="button" style="color: white"
                           href="/bo-groupe-mo/brand/edit/{{$newBrand['id']}}">Modifier l'édition</a>
                    </div>
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <div class="col-sm-12">
                            <form class="delete-brand" action="/bo-groupe-mo/brand/delete/{{$newBrand['id']}}"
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
                       href="{{ route('brands-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif

    </section>

</x-app-layout>
