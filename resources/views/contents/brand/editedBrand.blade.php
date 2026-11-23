<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation de modification d\'une marque') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <div class="row g-3">
                <div class="col-sm-6">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('brands-manage') }}"
                       style="margin-bottom: 40px">Retour à la synthèse</a>
                </div>
                <div class="col-sm-6">
                    <a class="btn comeback btn-success" role="button" type="button"
                       href="/bo-groupe-mo/brand/edit/{{$updateBrand['id']}}">Modifier l'édition</a>
                </div>
            </div>

            <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">Marque {{$updateBrand['name']}} mis à
                jour</h1>

            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales
                </h2>
                <div class="row g-3">
                    <div class="col-sm-3">
                        <h3>Nom du marque</h3>
                        <p class="up rounded-md shadow-md">{{ $updateBrand['name'] }}</p>
                    </div>

                    <div class="col-sm-2">
                        <h3>Position</h3>
                        <p class="up rounded-md shadow-md" style="">
                            @if($updateBrand['priority'] === 1000)
                                Non
                            @else
                                <strong>{{$updateBrand['priority']}}</strong>
                            @endif
                        </p>
                    </div>

                    <div class="col-sm-3">
                        <h3>URL de la page marque</h3>
                        <p class="up rounded-md shadow-md"><a href="/nos-marques/{{ $updateBrand['urlBrand'] }}" target="_blank">/nos-marques/{{ $updateBrand['urlBrand'] }}</a></p>
                    </div>

                    <div class="col-sm-4">
                        <h3>URL de la page produits sur MO-Shop</h3>
                        <p class="up rounded-md shadow-md"><a href="{{ $updateBrand['linkshop'] }}" target="_blank">{{ $updateBrand['linkshop'] }}</a></p>
                    </div>

                    <div class="col-sm-12">
                        <h3>Description de l'image principale</h3>
                        <p class="up rounded-md shadow-md">{{ $updateBrand['alt'] }}</p>
                    </div>

                    <div class="col-sm-6">
                        <h3>Lien image principale</h3>
                        <p class="up rounded-md shadow-md">{{ $updateBrand['src'] }}</p>
                    </div>

                    <div class="col-sm-6" align="center">
                        <h3>Visuel image principale</h3>
                        <img class="up rounded-md shadow-md" src="{{ $updateBrand['src'] }}">
                    </div>

                    <div class="col-sm-12">
                        <h3>Description du marque</h3>
                        <textarea class="up rounded-md shadow-md" id="preview"
                                  style="height: 300px; max-width: 1300px">{{ $updateBrand['description'] }}</textarea>
                    </div>

                </div>

                @if($updateBrand['category'] !== null || $updateBrand['trade'] !== null)
                    <hr class="my-5">

                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Données marque complémentaire
                    </h2>

                    <div class="row g-3">
                        @if($updateBrand['category'] !== null)
                            <div class="col-sm-6">
                                <h3>Catégorie</h3>
                                <p class="up rounded-md shadow-md">{{ $updateBrand['category'] }}</p>
                            </div>
                        @endif

                        @if($updateBrand['trade'] !== null)
                            <div class="col-sm-6">
                                <h3>Métiers</h3>
                                <p class="up rounded-md shadow-md">{{ $updateBrand['trade'] }} / 5</p>
                            </div>
                        @endif
                    </div>
                @endif

                <hr class="my-5">

                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                    <div class="container text-center">
                        <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong>
                        </p>
                        <form class="delete-brand" action="/bo-groupe-mo/brand/delete/{{$updateBrand['id']}}"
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
                       href="{{ route('brands-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>
</x-app-layout>
