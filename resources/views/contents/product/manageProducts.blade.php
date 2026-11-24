<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{--            {{ __('Interface récapitulative des données produits') }}--}}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">

        <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
            supprimer des informations.</p>

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
            <a class="btn btn-success add" role="button" type="button" href="{{ route('add-product') }}">Nouveau
                produit</a>
        @endif

        <div class="table-manage">

            {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
            {{ Form::close() }}

            {{ Form::select('queryVisibility', $optionVisibility, (isset($query['queryVisibility']) ? $query['queryVisibility'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Visibilité sur le site ___' ]) }}
            {{ Form::text('queryName', (isset($query) && isset($query['queryName']) ? $query['queryName'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Nom produit' ]) }}
            {{ Form::text('queryMarque', (isset($query) && isset($query['queryMarque']) ? $query['queryMarque'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Marque produit' ]) }}
            {{ Form::text('queryDesciption', (isset($query) && isset($query['queryDesciption']) ? $query['queryDesciption'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Descriptions produit' ]) }}

            {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

            <a href="{{ route('products-manage') }}" class="btn btn-outline-secondary btn-sm">
                <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
            </a>

            @if($countProducts !== $countProductsVisible)
                <h4 class="py-3">Nombre total de produits : {{ $countProducts }}, dont {{ $countProductsVisible }} en ligne
                    sur le site.</h4>
            @else
                <h4 class="py-3">Nombre total de produits : {{ $countProducts }}</h4>
            @endif

            <div class="py-3" style="display: flex; flex-direction: row;justify-content: center;align-items: center">
                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                    <p style="margin-top: 18px">Slider produits, prise en compte des produits avec une position maximum
                        :&nbsp</p>
                    <form class="manage-limit-product" action="/bo-groupe-mo/product/product-update/1"
                          method="post">
                        {{ method_field('PUT') }}
                        @csrf
                        <div class="row" style="align-items: center">
                            <div class="col-sm-8">
                                <select name="limitvalue" id="limitvalue" class="up rounded-md shadow-md"
                                        style="width: 180px !important;">
                                    @foreach($limitProduct as $limit)
                                        @if($limit['name'] === 'products')
                                            <option value="{{$limit['limitvalue']}}">
                                                @if($limit['limitvalue'] !== null)
                                                    Actuel {{$limit['limitvalue']}}
                                                @else
                                                    Aucune données
                                                @endif
                                            </option>
                                        @endif
                                    @endforeach
                                    <option value="">Aucune données</option>
                                    @foreach($allProducts as $maxPriority)
                                        @if ($maxPriority['priority'] !== 1000)
                                            <option
                                                value="{{$maxPriority['priority']}}">{{$maxPriority['priority']}}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <button class="btn btn-lg" type="submit"
                                        style="display: flex;flex-direction: column;align-items: center;">
                                    @svg('images/pictos/editWith.svg', '')<i
                                        style="font-size: x-small; color: darkgray">Validation</i>
                                </button>
                            </div>
                        </div>
                    </form>
                @else
                    @foreach($limitProduct as $limit)
                        @if($limit['name'] === 'products')
                            @switch($limit['limitvalue'])
                                @case(null)
                                    <p>Section slider produits : "Les produits du moment" ne s'affiche plus sur la page
                                        d'accueil.</p>
                                    @break
                                @case($limit['limitvalue'] > 1)
                                    <p>Section slider produits : affichage des {{$limit['limitvalue']}} premières
                                        positions produits par ordre de priorité.</p>
                                    @break
                                @case(1)
                                    <p>Section slider produits : affichage un seul produit sur la page d'accueil.</p>
                                    @break
                            @endswitch
                        @endif
                    @endforeach
                @endif
            </div>

            <table class="table  table-light table-striped table-bordered table-hover table-sm  align-middle">
                <tr class="align-middle table-secondary text-center">
                    <th>ID</th>
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <th>EDITER</th>
                    @else
                        <th>VOIR</th>
                    @endif
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <th>SUPPRIMER</th>
                    @endif
                    <th>En ligne</th>
                    <th>Position</th>
                    <th>NOM</th>
                    <th>Marque</th>
                    <th>Catégorie</th>
                    <th>Métiers</th>
                    <th>Url produit</th>
                    <th>Description</th>
                    <th>Informations complémentaires</th>
                    <th>Image principale</th>
                    <th>Description image principale</th>
                    <th>Lien fiche technique</th>
                    <th>Retour client</th>
                    <th>Tarif</th>
                    <th>Normes / Certifications / Agréments</th>

                    @for($i = 1; $i <= 4; $i++)
                        <th>Image {{ $i }}</th>
                        <th>Description image {{ $i }}</th>
                    @endfor
                </tr>

                @foreach ($products as $product)
                    <tr class="align-top">
                        <td class="text-center" style="width: 60px">{{$product['id']}}</td>
                        <td style="width: 60px">
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <a class="btn edit-header" role="button" type="button"
                                   href="/bo-groupe-mo/product/edit/{{$product['id']}}">
                                    @svg('images/pictos/edit.svg', '')
                                </a>
                            @else
                                <a class="btn show-archive" role="button" type="button"
                                   href="/bo-groupe-mo/product/show/{{$product['id']}}">
                                    @svg('images/pictos/eye.svg', '')
                                </a>
                            @endif
                        </td>
                        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                            <td style="width: 60px">
                                <form class="delete-product" action="/bo-groupe-mo/product/delete/{{$product['id']}}"
                                      method="post">
                                    @method('DELETE')
                                    @csrf
                                    <button class="btn btn-lg" type="submit">
                                        @svg('images/pictos/delete.svg', '')
                                    </button>
                                </form>
                            </td>
                        @endif
                        <td>
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <form class="manage-product"
                                      action="/bo-groupe-mo/product/manage-update/{{$product['id']}}"
                                      method="post"
                                      id="visibilityCheck"
                                >
                                    {{ method_field('PUT') }}
                                    @csrf
                                    @if($product['visibility'] === 'on')
                                        <input type="hidden" name="visibility" value="null">
                                        <button class="btn btn-lg" type="submit">
                                            @svg('images/pictos/editWith.svg', '')
                                        </button>
                                    @else
                                        <input type="hidden" name="visibility" value="on">
                                        <button class="btn btn-lg" type="submit">
                                            @svg('images/pictos/unpublied.svg', '')
                                        </button>
                                    @endif
                                </form>
                            @else
                                @if($product['visibility'] === 'on')
                                    <p>
                                        @svg('images/pictos/editWith.svg', '')
                                    </p>
                                @else
                                    <p>
                                        @svg('images/pictos/unpublied.svg', '')
                                    </p>
                                @endif
                            @endif
                        </td>
                        <td>
                            @if($product['priority'] === 1000)
                                Non
                            @else
                                Place<br><strong>{{$product['priority']}}</strong>
                            @endif
                        </td>
                        <td>{{$product['name']}}</td>
                        <td>{{$product['brand']}}</td>
                        <td>{{$product['category']}}</td>
                        <td>{{$product['trade']}}</td>
                        <td>
                            <a href="/nos-produits/{{$product['urlProduct']}}"
                               target="_blank">/{{$product['urlProduct']}}</a>
                            {{--                            {{$product['urlProduct']}}--}}
                        </td>
                        <td>
                            {{ Str::limit(strip_tags($product['description']), 150) }}
                            @if (strlen(strip_tags($product['description'])) > 150)
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <br><a href="/bo-groupe-mo/product/edit/{{$product['id']}}"
                                           class="btn btn-link btn-sm">Voir
                                        plus</a>
                                @else
                                    <br><a href="/bo-groupe-mo/product/show/{{$product['id']}}"
                                           class="btn btn-link btn-sm">Voir plus</a>
                                @endif
                            @endif
                        </td>
                        <td>
                            {{ Str::limit(strip_tags($product['detail']), 150) }}
                            @if (strlen(strip_tags($product['detail'])) > 150)
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <br><a href="/bo-groupe-mo/product/edit/{{$product['id']}}"
                                           class="btn btn-link btn-sm">Voir
                                        plus</a>
                                @else
                                    <br><a href="/bo-groupe-mo/product/show/{{$product['id']}}"
                                           class="btn btn-link btn-sm">Voir plus</a>
                                @endif
                            @endif
                        </td>
                        <td align="center">{{$product['src']}}
                            <img src="{{$product['src']}}" width="100px">
                        </td>
                        <td>{{$product['alt']}}</td>
                        <td>{{$product['pdf']}}</td>
                        <td>{{$product['rating']}} / 5</td>
                        <td>{{$product['price']}} €HT</td>
                        <td>{{$product['certification']}}</td>

                        @for($i = 1; $i <= 4; $i++)
                            <td align="center">{{$product['src'.$i]}}
                                <img src="{{$product['src'.$i]}}" width="100px">
                            </td>
                            <td>{{$product['alt'.$i]}}</td>
                        @endfor
                    </tr>
                @endforeach

            </table>

            @if(!empty($query))
                {!!$products->appends($query)->links()!!}
            @else
                {!! $products->links() !!}
            @endif

        </div>

    </section>

</x-app-layout>
